<?php
// Page 15: Hotel add-on booking
// Query concept: INSERT ... SELECT with DATEDIFF() price calculation
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/functions.php';
require_login();

$bookingId = (int)($_REQUEST['booking_id'] ?? 0);
$stmt = $pdo->prepare(
    "SELECT b.*, p.title, p.destination_id, s.start_date, s.end_date
     FROM bookings b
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
    $roomId   = (int)($_POST['room_id'] ?? 0);
    $checkIn  = $_POST['check_in'] ?? '';
    $checkOut = $_POST['check_out'] ?? '';
    $rooms    = max(1, (int)($_POST['rooms_booked'] ?? 1));
    if ($roomId <= 0 || $checkIn === '' || $checkOut <= $checkIn) {
        $error = 'Choose a room and a check-out date after check-in.';
    } else {
        $stmt = $pdo->prepare(
            "INSERT INTO hotel_bookings (booking_id, room_id, check_in, check_out, rooms_booked, total_price)
             SELECT ?, r.room_id, ?, ?, ?, r.price_per_night * DATEDIFF(?, ?) * ?
             FROM rooms r WHERE r.room_id = ?"
        );
        $stmt->execute([$bookingId, $checkIn, $checkOut, $rooms, $checkOut, $checkIn, $rooms, $roomId]);
        flash('Hotel added to your booking.');
        redirect('flight-booking.php?booking_id=' . $bookingId);
    }
}

$stmt = $pdo->prepare(
    "SELECT r.*, h.name AS hotel_name, h.star_rating
     FROM rooms r JOIN hotels h ON h.hotel_id = r.hotel_id
     WHERE h.destination_id = ?
     ORDER BY h.star_rating DESC, r.price_per_night ASC"
);
$stmt->execute([(int)$booking['destination_id']]);
$rooms = $stmt->fetchAll();

$pageTitle = 'Add Hotel';
require_once __DIR__ . '/includes/header.php';
?>
<div class="max-w-4xl mx-auto">
  <ul class="steps w-full mb-10">
    <li class="step step-primary">Booking</li><li class="step step-primary">Travellers</li>
    <li class="step step-primary">Hotel</li><li class="step">Flight</li><li class="step">Coupon</li><li class="step">Payment</li>
  </ul>
  <h1 class="text-3xl font-extrabold mb-2">Add a hotel (optional)</h1>
  <p class="text-slate-500 mb-8"><?= e($booking['title']) ?> · Booking #<?= $bookingId ?>. Price = nightly rate × nights × rooms, calculated by MySQL.</p>
  <?php if ($error): ?><div class="alert alert-error mb-6"><span><?= e($error) ?></span></div><?php endif; ?>

  <form method="post" class="card bg-white shadow p-6 space-y-5">
    <?= csrf_field() ?>
    <input type="hidden" name="booking_id" value="<?= $bookingId ?>">
    <div class="space-y-3">
      <?php foreach ($rooms as $r): ?>
      <label class="flex items-center gap-4 border rounded-2xl p-4 cursor-pointer hover:border-emerald-500">
        <input type="radio" name="room_id" value="<?= (int)$r['room_id'] ?>" class="radio radio-primary" required>
        <span class="flex-1">
          <span class="font-bold"><?= e($r['hotel_name']) ?></span>
          <span class="text-amber-500 text-sm">★ <?= e($r['star_rating']) ?></span><br>
          <span class="text-sm text-slate-500"><?= e($r['room_type']) ?> room · sleeps <?= (int)$r['capacity'] ?></span>
        </span>
        <span class="font-extrabold text-emerald-700"><?= money($r['price_per_night']) ?><span class="text-xs text-slate-400 font-normal">/night</span></span>
      </label>
      <?php endforeach; ?>
      <?php if (!$rooms): ?><p class="text-slate-500">No partner hotel at this destination yet.</p><?php endif; ?>
    </div>
    <div class="grid md:grid-cols-3 gap-4">
      <label class="form-control"><span class="label-text font-semibold mb-1">Check-in</span>
        <input type="date" name="check_in" value="<?= e($booking['start_date']) ?>" class="input input-bordered w-full" required></label>
      <label class="form-control"><span class="label-text font-semibold mb-1">Check-out</span>
        <input type="date" name="check_out" value="<?= e($booking['end_date']) ?>" class="input input-bordered w-full" required></label>
      <label class="form-control"><span class="label-text font-semibold mb-1">Rooms</span>
        <input type="number" name="rooms_booked" min="1" value="1" class="input input-bordered w-full"></label>
    </div>
    <div class="flex justify-between">
      <a href="flight-booking.php?booking_id=<?= $bookingId ?>" class="btn btn-ghost">Skip hotel</a>
      <button class="btn btn-primary rounded-full px-8">Add hotel</button>
    </div>
  </form>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
