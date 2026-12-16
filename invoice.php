<?php
// Page 20: Booking details / invoice
// Query concept: JOIN + LEFT JOIN + scalar subqueries for counts and add-on costs
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/functions.php';
require_login();

$bookingId = (int)($_GET['booking_id'] ?? 0);
$stmt = $pdo->prepare(
    "SELECT b.*, p.title, d.name AS destination, s.start_date, s.end_date,
            g.full_name AS guide_name, c.code AS coupon_code,
            pay.amount AS paid_amount, pay.payment_method, pay.transaction_id, pay.payment_date,
            (SELECT COUNT(*) FROM booking_travelers t WHERE t.booking_id = b.booking_id) AS traveler_count,
            (SELECT COALESCE(SUM(total_price),0) FROM hotel_bookings  WHERE booking_id = b.booking_id) AS hotel_cost,
            (SELECT COALESCE(SUM(total_price),0) FROM flight_bookings WHERE booking_id = b.booking_id) AS flight_cost
     FROM bookings b
     JOIN tour_schedules s ON s.schedule_id = b.schedule_id
     JOIN tour_packages  p ON p.package_id  = s.package_id
     JOIN destinations   d ON d.destination_id = p.destination_id
     LEFT JOIN guides  g ON g.guide_id = s.guide_id
     LEFT JOIN coupons c ON c.coupon_id = b.coupon_id
     LEFT JOIN payments pay ON pay.booking_id = b.booking_id AND pay.status = 'success'
     WHERE b.booking_id = ? AND b.user_id = ?"
);
$stmt->execute([$bookingId, (int)current_user()['user_id']]);
$inv = $stmt->fetch();
if (!$inv) { http_response_code(404); die('Invoice not found.'); }

$stmt = $pdo->prepare("SELECT * FROM booking_travelers WHERE booking_id = ?");
$stmt->execute([$bookingId]);
$travellers = $stmt->fetchAll();
$grandTotal = (float)$inv['total_amount'] + (float)$inv['hotel_cost'] + (float)$inv['flight_cost'];

$pageTitle = 'Invoice #' . $bookingId;
require_once __DIR__ . '/includes/header.php';
?>
<div class="max-w-3xl mx-auto card bg-white shadow-xl p-8 md:p-12">
  <div class="flex justify-between items-start mb-8">
    <div>
      <p class="text-2xl font-extrabold text-emerald-700">Wander<span class="text-cyan-600">BD</span></p>
      <p class="text-sm text-slate-500">Travel Agency · Dhaka, Bangladesh</p>
    </div>
    <div class="text-right">
      <p class="text-xl font-extrabold">Invoice #<?= $bookingId ?></p>
      <p class="text-sm text-slate-500"><?= e(date('d M Y', strtotime($inv['booking_date']))) ?></p>
      <?= status_badge($inv['status']) ?>
    </div>
  </div>

  <div class="grid md:grid-cols-2 gap-6 mb-8 text-sm">
    <div class="bg-slate-50 rounded-2xl p-5">
      <p class="font-bold mb-2">Tour</p>
      <p class="text-base font-semibold"><?= e($inv['title']) ?></p>
      <p class="text-slate-500"><?= e($inv['destination']) ?><br>
        <?= e(date('d M Y', strtotime($inv['start_date']))) ?> → <?= e(date('d M Y', strtotime($inv['end_date']))) ?><br>
        Guide: <?= e($inv['guide_name'] ?? 'TBA') ?> · <?= (int)$inv['num_people'] ?> people</p>
    </div>
    <div class="bg-slate-50 rounded-2xl p-5">
      <p class="font-bold mb-2">Travellers (<?= (int)$inv['traveler_count'] ?>)</p>
      <?php foreach ($travellers as $t): ?>
        <p class="text-slate-600">• <?= e($t['full_name']) ?><?= $t['passport_no'] ? ' · ' . e($t['passport_no']) : '' ?></p>
      <?php endforeach; ?>
      <?php if (!$travellers): ?><p class="text-slate-400">No traveller details added.</p><?php endif; ?>
    </div>
  </div>

  <table class="table mb-6">
    <tbody>
      <tr><td>Tour package<?= $inv['coupon_code'] ? ' (coupon ' . e($inv['coupon_code']) . ' applied)' : '' ?></td>
          <td class="text-right font-semibold"><?= money($inv['total_amount']) ?></td></tr>
      <tr><td>Hotel add-on</td><td class="text-right font-semibold"><?= money($inv['hotel_cost']) ?></td></tr>
      <tr><td>Flight add-on</td><td class="text-right font-semibold"><?= money($inv['flight_cost']) ?></td></tr>
      <tr class="text-lg font-extrabold"><td>Grand total</td>
          <td class="text-right text-emerald-700"><?= money($grandTotal) ?></td></tr>
    </tbody>
  </table>

  <?php if ($inv['paid_amount']): ?>
    <div class="alert alert-success">
      <span>Paid <?= money($inv['paid_amount']) ?> via <?= e(ucfirst($inv['payment_method'])) ?> ·
        Transaction <?= e($inv['transaction_id']) ?> · <?= e(date('d M Y, h:i A', strtotime($inv['payment_date']))) ?></span>
    </div>
  <?php elseif ($inv['status'] === 'pending'): ?>
    <a href="payment.php?booking_id=<?= $bookingId ?>" class="btn btn-primary rounded-full w-full">Pay now</a>
  <?php endif; ?>

  <div class="flex gap-3 mt-8 print:hidden">
    <button onclick="window.print()" class="btn btn-outline rounded-full flex-1">Print invoice</button>
    <a href="my-bookings.php" class="btn btn-ghost rounded-full flex-1">Back to my bookings</a>
  </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
