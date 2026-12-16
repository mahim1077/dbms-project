<?php
// Page 17: Apply coupon
// Query concept: validity check with CURDATE() BETWEEN + usage limit, then UPDATE discount
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/functions.php';
require_login();

$bookingId = (int)($_REQUEST['booking_id'] ?? 0);
$stmt = $pdo->prepare(
    "SELECT b.*, p.title FROM bookings b
     JOIN tour_schedules s ON s.schedule_id = b.schedule_id
     JOIN tour_packages p ON p.package_id = s.package_id
     WHERE b.booking_id = ? AND b.user_id = ?"
);
$stmt->execute([$bookingId, (int)current_user()['user_id']]);
$booking = $stmt->fetch();
if (!$booking) { http_response_code(404); die('Booking not found.'); }

$error = '';
$success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    if ($booking['coupon_id']) {
        $error = 'A coupon is already applied to this booking.';
    } else {
        $code = strtoupper(trim($_POST['code'] ?? ''));
        $stmt = $pdo->prepare(
            "SELECT coupon_id, discount_percent FROM coupons
             WHERE code = ? AND is_active = TRUE
               AND CURDATE() BETWEEN valid_from AND valid_to
               AND used_count < max_uses"
        );
        $stmt->execute([$code]);
        $coupon = $stmt->fetch();
        if (!$coupon) {
            $error = 'Coupon "' . $code . '" is invalid or expired.';
        } else {
            $pdo->beginTransaction();
            $stmt = $pdo->prepare(
                "UPDATE bookings
                 SET coupon_id = ?, total_amount = total_amount * (1 - ? / 100)
                 WHERE booking_id = ? AND coupon_id IS NULL"
            );
            $stmt->execute([(int)$coupon['coupon_id'], $coupon['discount_percent'], $bookingId]);
            $stmt = $pdo->prepare("UPDATE coupons SET used_count = used_count + 1 WHERE coupon_id = ?");
            $stmt->execute([(int)$coupon['coupon_id']]);
            $pdo->commit();
            flash('Coupon applied: ' . $coupon['discount_percent'] . '% discount on the tour price.');
            redirect('payment.php?booking_id=' . $bookingId);
        }
    }
}
$pageTitle = 'Apply Coupon';
require_once __DIR__ . '/includes/header.php';
?>
<div class="max-w-xl mx-auto">
  <ul class="steps w-full mb-10">
    <li class="step step-primary">Booking</li><li class="step step-primary">Travellers</li>
    <li class="step step-primary">Hotel</li><li class="step step-primary">Flight</li>
    <li class="step step-primary">Coupon</li><li class="step">Payment</li>
  </ul>
  <div class="card bg-white shadow p-8">
    <h1 class="text-3xl font-extrabold mb-2">Have a coupon?</h1>
    <p class="text-slate-500 mb-6"><?= e($booking['title']) ?> · Booking #<?= $bookingId ?> ·
      tour total <span class="font-bold text-emerald-700"><?= money($booking['total_amount']) ?></span></p>
    <?php if ($error): ?><div class="alert alert-error mb-5"><span><?= e($error) ?></span></div><?php endif; ?>
    <form method="post" class="flex gap-3">
      <?= csrf_field() ?>
      <input type="hidden" name="booking_id" value="<?= $bookingId ?>">
      <input name="code" placeholder="e.g. WELCOME10" class="input input-bordered w-full uppercase" required>
      <button class="btn btn-primary rounded-full px-7">Apply</button>
    </form>
    <p class="text-sm text-slate-400 mt-4">Try <span class="font-mono font-bold">WELCOME10</span> for 10% off.</p>
    <div class="divider">or</div>
    <a href="payment.php?booking_id=<?= $bookingId ?>" class="btn btn-outline rounded-full w-full">Continue to payment</a>
  </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
