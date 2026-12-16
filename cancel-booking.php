<?php
// Page 21: Cancel booking
// Query concept: transaction — UPDATE status + UPDATE ... JOIN to restore seats
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/functions.php';
require_login();

$bookingId = (int)($_REQUEST['booking_id'] ?? 0);
$stmt = $pdo->prepare(
    "SELECT b.*, p.title, s.start_date FROM bookings b
     JOIN tour_schedules s ON s.schedule_id = b.schedule_id
     JOIN tour_packages p ON p.package_id = s.package_id
     WHERE b.booking_id = ? AND b.user_id = ?"
);
$stmt->execute([$bookingId, (int)current_user()['user_id']]);
$booking = $stmt->fetch();
if (!$booking) { http_response_code(404); die('Booking not found.'); }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    if (!in_array($booking['status'], ['pending', 'confirmed'], true)) {
        flash('This booking cannot be cancelled (status: ' . $booking['status'] . ').');
        redirect('my-bookings.php');
    }
    $pdo->beginTransaction();
    $stmt = $pdo->prepare(
        "UPDATE bookings SET status = 'cancelled'
         WHERE booking_id = ? AND user_id = ? AND status IN ('pending','confirmed')"
    );
    $stmt->execute([$bookingId, (int)current_user()['user_id']]);

    // Give the tour seats back
    $stmt = $pdo->prepare(
        "UPDATE tour_schedules s
         JOIN bookings b ON b.schedule_id = s.schedule_id
         SET s.seats_booked = s.seats_booked - b.num_people
         WHERE b.booking_id = ?"
    );
    $stmt->execute([$bookingId]);

    // Give flight seats back, if a flight was added
    $stmt = $pdo->prepare(
        "UPDATE flights f
         JOIN flight_bookings fb ON fb.flight_id = f.flight_id
         SET f.seats_available = f.seats_available + fb.passengers
         WHERE fb.booking_id = ?"
    );
    $stmt->execute([$bookingId]);
    $pdo->commit();

    flash('Booking #' . $bookingId . ' cancelled. Seats have been released.');
    redirect('my-bookings.php');
}
$pageTitle = 'Cancel Booking';
require_once __DIR__ . '/includes/header.php';
?>
<div class="max-w-xl mx-auto card bg-white shadow-xl p-8 mt-6 text-center">
  <h1 class="text-3xl font-extrabold mb-3">Cancel this booking?</h1>
  <p class="text-slate-500 mb-2"><?= e($booking['title']) ?> · <?= e(date('d M Y', strtotime($booking['start_date']))) ?></p>
  <p class="mb-8">Booking #<?= $bookingId ?> · <?= (int)$booking['num_people'] ?> people ·
    <?= money($booking['total_amount']) ?> · <?= status_badge($booking['status']) ?></p>
  <p class="text-sm text-slate-400 mb-8">The tour seats (and flight seats, if added) will be released for other travellers.</p>
  <form method="post" class="flex gap-3 justify-center">
    <?= csrf_field() ?>
    <input type="hidden" name="booking_id" value="<?= $bookingId ?>">
    <a href="my-bookings.php" class="btn btn-outline rounded-full px-8">Keep booking</a>
    <button class="btn btn-error rounded-full px-8">Yes, cancel it</button>
  </form>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
