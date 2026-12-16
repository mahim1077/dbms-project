<?php
// Page 13: Create booking
// Query concept: INSERT ... SELECT (database calculates the total) + seat UPDATE, in a transaction
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/functions.php';
require_login();

$scheduleId = (int)($_REQUEST['schedule_id'] ?? 0);
$stmt = $pdo->prepare(
    "SELECT s.*, p.title, p.base_price, p.image_url, d.name AS destination,
            g.full_name AS guide_name, (s.seats_total - s.seats_booked) AS seats_left
     FROM tour_schedules s
     JOIN tour_packages p ON p.package_id = s.package_id
     JOIN destinations d ON d.destination_id = p.destination_id
     LEFT JOIN guides g ON g.guide_id = s.guide_id
     WHERE s.schedule_id = ?"
);
$stmt->execute([$scheduleId]);
$schedule = $stmt->fetch();
if (!$schedule) { http_response_code(404); die('Tour schedule not found.'); }

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $people = max(1, (int)($_POST['num_people'] ?? 1));
    try {
        $pdo->beginTransaction();
        // Lock the schedule row so two users cannot overbook the last seats.
        $lock = $pdo->prepare(
            "SELECT seats_total, seats_booked FROM tour_schedules WHERE schedule_id = ? FOR UPDATE"
        );
        $lock->execute([$scheduleId]);
        $row = $lock->fetch();
        if (!$row || ($row['seats_total'] - $row['seats_booked']) < $people) {
            throw new RuntimeException('Not enough seats left for ' . $people . ' people.');
        }
        $stmt = $pdo->prepare(
            "INSERT INTO bookings (user_id, schedule_id, num_people, total_amount)
             SELECT ?, s.schedule_id, ?, p.base_price * ?
             FROM tour_schedules s
             JOIN tour_packages p ON p.package_id = s.package_id
             WHERE s.schedule_id = ?"
        );
        $stmt->execute([(int)current_user()['user_id'], $people, $people, $scheduleId]);
        $bookingId = (int)$pdo->lastInsertId();

        $stmt = $pdo->prepare(
            "UPDATE tour_schedules SET seats_booked = seats_booked + ? WHERE schedule_id = ?"
        );
        $stmt->execute([$people, $scheduleId]);
        $pdo->commit();

        flash('Booking created. Now add the travellers.');
        redirect('travelers.php?booking_id=' . $bookingId);
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        $error = $e->getMessage();
    }
}
$pageTitle = 'Book Tour';
require_once __DIR__ . '/includes/header.php';
?>
<div class="max-w-3xl mx-auto">
  <ul class="steps w-full mb-10">
    <li class="step step-primary">Booking</li><li class="step">Travellers</li>
    <li class="step">Hotel</li><li class="step">Flight</li><li class="step">Coupon</li><li class="step">Payment</li>
  </ul>
  <div class="card bg-white shadow overflow-hidden md:card-side">
    <figure class="md:w-72 h-52 md:h-auto"><img src="<?= e($schedule['image_url']) ?>" class="w-full h-full object-cover" alt=""></figure>
    <div class="card-body">
      <span class="badge badge-outline w-fit"><?= e($schedule['destination']) ?></span>
      <h1 class="card-title text-2xl"><?= e($schedule['title']) ?></h1>
      <p class="text-slate-500">
        <?= e(date('d M Y', strtotime($schedule['start_date']))) ?> → <?= e(date('d M Y', strtotime($schedule['end_date']))) ?><br>
        Guide: <?= e($schedule['guide_name'] ?? 'TBA') ?> · <?= (int)$schedule['seats_left'] ?> seats left
      </p>
      <p class="text-3xl font-extrabold text-emerald-700"><?= money($schedule['base_price']) ?>
        <span class="text-sm text-slate-400 font-normal">per person</span></p>
      <?php if ($error): ?><div class="alert alert-error"><span><?= e($error) ?></span></div><?php endif; ?>
      <form method="post" class="flex items-end gap-3 mt-2">
        <?= csrf_field() ?>
        <input type="hidden" name="schedule_id" value="<?= $scheduleId ?>">
        <label class="form-control">
          <span class="label-text font-semibold mb-1">How many people?</span>
          <input type="number" name="num_people" min="1" max="<?= (int)$schedule['seats_left'] ?>" value="2"
                 class="input input-bordered w-36" required>
        </label>
        <button class="btn btn-primary rounded-full px-8">Confirm booking</button>
      </form>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
