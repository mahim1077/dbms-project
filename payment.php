<?php
// Page 18: Payment
// Query concept: transaction — INSERT payment + UPDATE booking status
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/functions.php';
require_login();

$bookingId = (int)($_REQUEST['booking_id'] ?? 0);
$stmt = $pdo->prepare(
    "SELECT b.*, p.title,
            (SELECT COALESCE(SUM(total_price),0) FROM hotel_bookings  WHERE booking_id = b.booking_id) AS hotel_cost,
            (SELECT COALESCE(SUM(total_price),0) FROM flight_bookings WHERE booking_id = b.booking_id) AS flight_cost
     FROM bookings b
     JOIN tour_schedules s ON s.schedule_id = b.schedule_id
     JOIN tour_packages p ON p.package_id = s.package_id
     WHERE b.booking_id = ? AND b.user_id = ?"
);
$stmt->execute([$bookingId, (int)current_user()['user_id']]);
$booking = $stmt->fetch();
if (!$booking) { http_response_code(404); die('Booking not found.'); }
$due = (float)$booking['total_amount'] + (float)$booking['hotel_cost'] + (float)$booking['flight_cost'];

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    if ($booking['status'] !== 'pending') {
        $error = 'This booking is already ' . $booking['status'] . '.';
    } else {
        $method = in_array($_POST['payment_method'] ?? '', ['card', 'bkash', 'nagad', 'bank', 'cash'], true)
            ? $_POST['payment_method'] : 'card';
        $transactionId = 'TXN' . strtoupper(bin2hex(random_bytes(6)));
        try {
            $pdo->beginTransaction();
            $stmt = $pdo->prepare(
                "INSERT INTO payments (booking_id, amount, payment_method, transaction_id, status)
                 VALUES (?, ?, ?, ?, 'success')"
            );
            $stmt->execute([$bookingId, $due, $method, $transactionId]);
            $stmt = $pdo->prepare(
                "UPDATE bookings SET status = 'confirmed' WHERE booking_id = ? AND status = 'pending'"
            );
            $stmt->execute([$bookingId]);
            $pdo->commit();
            flash('Payment successful (' . $transactionId . '). Your booking is confirmed!');
            redirect('invoice.php?booking_id=' . $bookingId);
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            $error = 'Payment failed: ' . $e->getMessage();
        }
    }
}
$pageTitle = 'Payment';
require_once __DIR__ . '/includes/header.php';
?>
<div class="max-w-xl mx-auto">
  <ul class="steps w-full mb-10">
    <li class="step step-primary">Booking</li><li class="step step-primary">Travellers</li>
    <li class="step step-primary">Hotel</li><li class="step step-primary">Flight</li>
    <li class="step step-primary">Coupon</li><li class="step step-primary">Payment</li>
  </ul>
  <div class="card bg-white shadow p-8">
    <h1 class="text-3xl font-extrabold mb-6">Payment</h1>
    <div class="space-y-2 text-sm mb-6">
      <div class="flex justify-between"><span><?= e($booking['title']) ?> (<?= (int)$booking['num_people'] ?> people)</span><span><?= money($booking['total_amount']) ?></span></div>
      <div class="flex justify-between"><span>Hotel add-on</span><span><?= money($booking['hotel_cost']) ?></span></div>
      <div class="flex justify-between"><span>Flight add-on</span><span><?= money($booking['flight_cost']) ?></span></div>
      <div class="divider my-1"></div>
      <div class="flex justify-between text-lg font-extrabold"><span>Total due</span><span class="text-emerald-700"><?= money($due) ?></span></div>
      <p class="pt-2">Status: <?= status_badge($booking['status']) ?></p>
    </div>
    <?php if ($error): ?><div class="alert alert-error mb-5"><span><?= e($error) ?></span></div><?php endif; ?>
    <?php if ($booking['status'] === 'pending'): ?>
    <form method="post" class="space-y-4">
      <?= csrf_field() ?>
      <input type="hidden" name="booking_id" value="<?= $bookingId ?>">
      <label class="form-control"><span class="label-text font-semibold mb-1">Payment method</span>
        <select name="payment_method" class="select select-bordered w-full">
          <option value="bkash">bKash</option>
          <option value="nagad">Nagad</option>
          <option value="card">Card</option>
          <option value="bank">Bank transfer</option>
          <option value="cash">Cash at office</option>
        </select></label>
      <button class="btn btn-primary btn-lg rounded-full w-full">Pay <?= money($due) ?></button>
      <p class="text-xs text-center text-slate-400">Demo payment — no real money moves. The payment row is saved in MySQL.</p>
    </form>
    <?php else: ?>
      <a href="invoice.php?booking_id=<?= $bookingId ?>" class="btn btn-primary rounded-full w-full">View invoice</a>
    <?php endif; ?>
  </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
