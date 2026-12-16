<?php
// Page 16: Flight add-on booking
// Query concept: transaction — INSERT ... SELECT + UPDATE seats_available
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
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $flightId   = (int)($_POST['flight_id'] ?? 0);
    $seatClass  = in_array($_POST['seat_class'] ?? '', ['economy', 'business'], true) ? $_POST['seat_class'] : 'economy';
    $passengers = max(1, (int)($_POST['passengers'] ?? 1));
    try {
        $pdo->beginTransaction();
        $stmt = $pdo->prepare(
            "INSERT INTO flight_bookings (booking_id, flight_id, seat_class, passengers, total_price)
             SELECT ?, f.flight_id, ?, ?, f.price * ?
             FROM flights f
             WHERE f.flight_id = ? AND f.seats_available >= ?"
        );
        $stmt->execute([$bookingId, $seatClass, $passengers, $passengers, $flightId, $passengers]);
        if ($stmt->rowCount() === 0) {
            throw new RuntimeException('That flight does not have enough seats left.');
        }
        $stmt = $pdo->prepare(
            "UPDATE flights SET seats_available = seats_available - ? WHERE flight_id = ?"
        );
        $stmt->execute([$passengers, $flightId]);
        $pdo->commit();
        flash('Flight added to your booking.');
        redirect('coupon.php?booking_id=' . $bookingId);
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        $error = $e->getCode() === '23000'
            ? 'This flight is already added to your booking.'
            : $e->getMessage();
    }
}

$flights = $pdo->query(
    "SELECT * FROM flights WHERE departure_time >= NOW() AND seats_available > 0 ORDER BY departure_time ASC"
)->fetchAll();

$pageTitle = 'Add Flight';
require_once __DIR__ . '/includes/header.php';
?>
<div class="max-w-4xl mx-auto">
  <ul class="steps w-full mb-10">
    <li class="step step-primary">Booking</li><li class="step step-primary">Travellers</li>
    <li class="step step-primary">Hotel</li><li class="step step-primary">Flight</li><li class="step">Coupon</li><li class="step">Payment</li>
  </ul>
  <h1 class="text-3xl font-extrabold mb-2">Add a flight (optional)</h1>
  <p class="text-slate-500 mb-8"><?= e($booking['title']) ?> · Booking #<?= $bookingId ?></p>
  <?php if ($error): ?><div class="alert alert-error mb-6"><span><?= e($error) ?></span></div><?php endif; ?>

  <form method="post" class="card bg-white shadow p-6 space-y-5">
    <?= csrf_field() ?>
    <input type="hidden" name="booking_id" value="<?= $bookingId ?>">
    <div class="space-y-3">
      <?php foreach ($flights as $f): ?>
      <label class="flex items-center gap-4 border rounded-2xl p-4 cursor-pointer hover:border-emerald-500">
        <input type="radio" name="flight_id" value="<?= (int)$f['flight_id'] ?>" class="radio radio-primary" required>
        <span class="flex-1">
          <span class="font-bold"><?= e($f['airline']) ?> <?= e($f['flight_no']) ?></span><br>
          <span class="text-sm text-slate-500"><?= e($f['from_city']) ?> → <?= e($f['to_city']) ?> ·
            <?= e(date('d M Y, h:i A', strtotime($f['departure_time']))) ?> · <?= (int)$f['seats_available'] ?> seats left</span>
        </span>
        <span class="font-extrabold text-emerald-700"><?= money($f['price']) ?></span>
      </label>
      <?php endforeach; ?>
      <?php if (!$flights): ?><p class="text-slate-500">No upcoming flights available.</p><?php endif; ?>
    </div>
    <div class="grid md:grid-cols-2 gap-4">
      <label class="form-control"><span class="label-text font-semibold mb-1">Seat class</span>
        <select name="seat_class" class="select select-bordered w-full">
          <option value="economy">Economy</option><option value="business">Business</option>
        </select></label>
      <label class="form-control"><span class="label-text font-semibold mb-1">Passengers</span>
        <input type="number" name="passengers" min="1" value="<?= (int)$booking['num_people'] ?>" class="input input-bordered w-full"></label>
    </div>
    <div class="flex justify-between">
      <a href="coupon.php?booking_id=<?= $bookingId ?>" class="btn btn-ghost">Skip flight</a>
      <button class="btn btn-primary rounded-full px-8">Add flight</button>
    </div>
  </form>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
