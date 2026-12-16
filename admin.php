<?php
// Page 25: Admin dashboard
// Query concept: aggregate statistics with scalar subqueries (+ recent bookings, inquiries)
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/functions.php';
require_admin();

// Main query of this page: dashboard statistics in one statement
$stats = $pdo->query(
    "SELECT
       (SELECT COUNT(*) FROM bookings) AS total_bookings,
       (SELECT COUNT(*) FROM bookings WHERE status = 'pending') AS pending_bookings,
       (SELECT COUNT(*) FROM bookings WHERE status = 'confirmed') AS confirmed_bookings,
       (SELECT COALESCE(SUM(amount),0) FROM payments WHERE status = 'success') AS total_revenue,
       (SELECT COUNT(*) FROM users WHERE role = 'customer') AS total_customers,
       (SELECT COUNT(*) FROM tour_packages WHERE status = 'active') AS active_packages,
       (SELECT COUNT(*) FROM inquiries WHERE status = 'new') AS new_inquiries,
       (SELECT ROUND(AVG(rating),1) FROM reviews) AS avg_rating"
)->fetch();

$recentBookings = $pdo->query(
    "SELECT b.booking_id, b.booking_date, b.num_people, b.total_amount, b.status,
            u.full_name AS customer, p.title
     FROM bookings b
     JOIN users u ON u.user_id = b.user_id
     JOIN tour_schedules s ON s.schedule_id = b.schedule_id
     JOIN tour_packages p ON p.package_id = s.package_id
     ORDER BY b.booking_date DESC
     LIMIT 8"
)->fetchAll();

$topPackages = $pdo->query(
    "SELECT p.title, COUNT(b.booking_id) AS booking_count,
            COALESCE(SUM(b.total_amount),0) AS revenue
     FROM tour_packages p
     LEFT JOIN tour_schedules s ON s.package_id = p.package_id
     LEFT JOIN bookings b ON b.schedule_id = s.schedule_id AND b.status != 'cancelled'
     GROUP BY p.package_id
     ORDER BY booking_count DESC, revenue DESC
     LIMIT 5"
)->fetchAll();

$inquiries = $pdo->query(
    "SELECT * FROM inquiries ORDER BY created_at DESC LIMIT 5"
)->fetchAll();

$pageTitle = 'Admin Dashboard';
require_once __DIR__ . '/includes/header.php';
$cards = [
    ['Total bookings', $stats['total_bookings'], 'text-slate-800'],
    ['Pending', $stats['pending_bookings'], 'text-amber-600'],
    ['Confirmed', $stats['confirmed_bookings'], 'text-emerald-700'],
    ['Total revenue', money($stats['total_revenue']), 'text-emerald-700'],
    ['Customers', $stats['total_customers'], 'text-slate-800'],
    ['Active packages', $stats['active_packages'], 'text-slate-800'],
    ['New inquiries', $stats['new_inquiries'], 'text-amber-600'],
    ['Avg. rating', '★ ' . ($stats['avg_rating'] ?? '—'), 'text-amber-500'],
];
?>
<h1 class="text-4xl font-extrabold mb-2">Admin Dashboard</h1>
<p class="text-slate-500 mb-8">Live statistics from MySQL — one aggregate query with subqueries.</p>

<div class="grid gap-5 grid-cols-2 lg:grid-cols-4 mb-10">
  <?php foreach ($cards as [$label, $value, $color]): ?>
  <div class="card bg-white shadow p-6">
    <p class="text-sm font-semibold text-slate-400 uppercase tracking-wide"><?= e($label) ?></p>
    <p class="text-3xl font-extrabold mt-2 <?= $color ?>"><?= e($value) ?></p>
  </div>
  <?php endforeach; ?>
</div>

<div class="grid lg:grid-cols-3 gap-6">
  <div class="lg:col-span-2 card bg-white shadow p-6 overflow-x-auto">
    <h2 class="text-xl font-extrabold mb-4">Recent bookings</h2>
    <table class="table">
      <thead><tr><th>#</th><th>Customer</th><th>Package</th><th>People</th><th>Total</th><th>Status</th></tr></thead>
      <tbody>
      <?php foreach ($recentBookings as $b): ?>
        <tr class="hover">
          <td><?= (int)$b['booking_id'] ?></td>
          <td class="font-semibold"><?= e($b['customer']) ?></td>
          <td><?= e($b['title']) ?></td>
          <td><?= (int)$b['num_people'] ?></td>
          <td><?= money($b['total_amount']) ?></td>
          <td><?= status_badge($b['status']) ?></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>

  <div class="space-y-6">
    <div class="card bg-white shadow p-6">
      <h2 class="text-xl font-extrabold mb-4">Top packages</h2>
      <ul class="space-y-3 text-sm">
        <?php foreach ($topPackages as $p): ?>
        <li class="flex justify-between gap-3">
          <span class="font-medium"><?= e($p['title']) ?></span>
          <span class="text-slate-500 whitespace-nowrap"><?= (int)$p['booking_count'] ?> bookings · <?= money($p['revenue']) ?></span>
        </li>
        <?php endforeach; ?>
      </ul>
    </div>
    <div class="card bg-white shadow p-6">
      <h2 class="text-xl font-extrabold mb-4">Latest inquiries</h2>
      <ul class="space-y-4 text-sm">
        <?php foreach ($inquiries as $i): ?>
        <li>
          <div class="flex justify-between gap-2">
            <span class="font-bold"><?= e($i['subject']) ?></span><?= status_badge($i['status']) ?>
          </div>
          <p class="text-slate-500"><?= e($i['name']) ?> · <?= e($i['email']) ?></p>
          <p class="text-slate-600 line-clamp-2"><?= e($i['message']) ?></p>
        </li>
        <?php endforeach; ?>
        <?php if (!$inquiries): ?><li class="text-slate-400">No inquiries yet.</li><?php endif; ?>
      </ul>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
