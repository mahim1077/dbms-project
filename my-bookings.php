<?php
// Page 19: My bookings
// Query concept: 4-table JOIN filtered by the logged-in user
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/functions.php';
require_login();

$stmt = $pdo->prepare(
    "SELECT b.booking_id, b.booking_date, b.num_people, b.total_amount, b.status,
            p.title, p.image_url, d.name AS destination, s.start_date, s.end_date
     FROM bookings b
     JOIN tour_schedules s ON s.schedule_id = b.schedule_id
     JOIN tour_packages  p ON p.package_id  = s.package_id
     JOIN destinations   d ON d.destination_id = p.destination_id
     WHERE b.user_id = ?
     ORDER BY b.booking_date DESC"
);
$stmt->execute([(int)current_user()['user_id']]);
$bookings = $stmt->fetchAll();

$pageTitle = 'My Bookings';
require_once __DIR__ . '/includes/header.php';
?>
<h1 class="text-4xl font-extrabold mb-2">My Bookings</h1>
<p class="text-slate-500 mb-8"><?= count($bookings) ?> booking(s) under your account.</p>

<?php if (!$bookings): ?>
  <div class="card bg-white shadow p-12 text-center">
    <p class="text-lg font-semibold mb-4">You have not booked any tour yet.</p>
    <a href="schedules.php" class="btn btn-primary rounded-full px-8 mx-auto">Browse upcoming tours</a>
  </div>
<?php endif; ?>

<div class="space-y-4">
<?php foreach ($bookings as $b): ?>
  <article class="card bg-white shadow hover:shadow-lg transition md:card-side overflow-hidden">
    <figure class="md:w-56 h-40 md:h-auto"><img src="<?= e($b['image_url']) ?>" class="w-full h-full object-cover" alt=""></figure>
    <div class="card-body">
      <div class="flex flex-wrap items-center gap-2">
        <span class="badge badge-outline"><?= e($b['destination']) ?></span>
        <?= status_badge($b['status']) ?>
        <span class="text-xs text-slate-400">Booking #<?= (int)$b['booking_id'] ?> · <?= e(date('d M Y', strtotime($b['booking_date']))) ?></span>
      </div>
      <h2 class="card-title"><?= e($b['title']) ?></h2>
      <p class="text-sm text-slate-500">
        <?= e(date('d M Y', strtotime($b['start_date']))) ?> → <?= e(date('d M Y', strtotime($b['end_date']))) ?>
        · <?= (int)$b['num_people'] ?> people · tour total <?= money($b['total_amount']) ?>
      </p>
      <div class="card-actions mt-2">
        <a href="invoice.php?booking_id=<?= (int)$b['booking_id'] ?>" class="btn btn-outline btn-sm rounded-full px-5">Invoice</a>
        <?php if ($b['status'] === 'pending'): ?>
          <a href="payment.php?booking_id=<?= (int)$b['booking_id'] ?>" class="btn btn-primary btn-sm rounded-full px-5">Pay now</a>
        <?php endif; ?>
        <?php if (in_array($b['status'], ['pending', 'confirmed'], true)): ?>
          <a href="cancel-booking.php?booking_id=<?= (int)$b['booking_id'] ?>" class="btn btn-error btn-outline btn-sm rounded-full px-5">Cancel</a>
        <?php endif; ?>
      </div>
    </div>
  </article>
<?php endforeach; ?>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
