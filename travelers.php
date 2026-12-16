<?php
// Page 14: Add travellers to a booking
// Query concept: multi-row INSERT (one statement, many VALUES)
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

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $names = $_POST['full_name'] ?? [];
    $rows = [];
    $params = [];
    foreach ($names as $i => $name) {
        $name = trim($name);
        if ($name === '') continue;
        $rows[] = '(?, ?, ?, ?, ?, ?)';
        array_push($params, $bookingId, $name,
            (int)($_POST['age'][$i] ?? 0) ?: null,
            $_POST['gender'][$i] ?? 'other',
            trim($_POST['passport_no'][$i] ?? '') ?: null,
            trim($_POST['nationality'][$i] ?? 'Bangladeshi'));
    }
    if ($rows) {
        $sql = "INSERT INTO booking_travelers
                (booking_id, full_name, age, gender, passport_no, nationality)
                VALUES " . implode(', ', $rows);
        $pdo->prepare($sql)->execute($params);
    }
    flash('Travellers saved. You can add a hotel next (optional).');
    redirect('hotel-booking.php?booking_id=' . $bookingId);
}

$stmt = $pdo->prepare("SELECT * FROM booking_travelers WHERE booking_id = ?");
$stmt->execute([$bookingId]);
$existing = $stmt->fetchAll();
$slots = max(1, (int)$booking['num_people'] - count($existing));

$pageTitle = 'Add Travellers';
require_once __DIR__ . '/includes/header.php';
?>
<div class="max-w-4xl mx-auto">
  <ul class="steps w-full mb-10">
    <li class="step step-primary">Booking</li><li class="step step-primary">Travellers</li>
    <li class="step">Hotel</li><li class="step">Flight</li><li class="step">Coupon</li><li class="step">Payment</li>
  </ul>
  <h1 class="text-3xl font-extrabold mb-2">Travellers for <?= e($booking['title']) ?></h1>
  <p class="text-slate-500 mb-8">Booking #<?= $bookingId ?> · <?= (int)$booking['num_people'] ?> people · total <?= money($booking['total_amount']) ?></p>

  <?php if ($existing): ?>
  <div class="card bg-white shadow p-5 mb-6">
    <p class="font-bold mb-3">Already added</p>
    <ul class="space-y-1 text-sm">
      <?php foreach ($existing as $t): ?>
        <li>• <?= e($t['full_name']) ?> (<?= e($t['age']) ?>, <?= e($t['nationality']) ?>)</li>
      <?php endforeach; ?>
    </ul>
  </div>
  <?php endif; ?>

  <form method="post" class="card bg-white shadow p-6 space-y-6">
    <?= csrf_field() ?>
    <input type="hidden" name="booking_id" value="<?= $bookingId ?>">
    <?php for ($i = 0; $i < $slots; $i++): ?>
    <fieldset class="border rounded-2xl p-5">
      <legend class="font-bold px-2">Traveller <?= count($existing) + $i + 1 ?></legend>
      <div class="grid md:grid-cols-3 gap-4">
        <label class="form-control md:col-span-2"><span class="label-text font-semibold mb-1">Full name</span>
          <input name="full_name[]" class="input input-bordered w-full" <?= $i === 0 ? 'required' : '' ?>></label>
        <label class="form-control"><span class="label-text font-semibold mb-1">Age</span>
          <input type="number" name="age[]" min="0" max="120" class="input input-bordered w-full"></label>
        <label class="form-control"><span class="label-text font-semibold mb-1">Gender</span>
          <select name="gender[]" class="select select-bordered w-full">
            <option value="male">Male</option><option value="female">Female</option><option value="other">Other</option>
          </select></label>
        <label class="form-control"><span class="label-text font-semibold mb-1">Passport no (optional)</span>
          <input name="passport_no[]" class="input input-bordered w-full"></label>
        <label class="form-control"><span class="label-text font-semibold mb-1">Nationality</span>
          <input name="nationality[]" value="Bangladeshi" class="input input-bordered w-full"></label>
      </div>
    </fieldset>
    <?php endfor; ?>
    <div class="flex justify-between">
      <a href="hotel-booking.php?booking_id=<?= $bookingId ?>" class="btn btn-ghost">Skip</a>
      <button class="btn btn-primary rounded-full px-8">Save travellers</button>
    </div>
  </form>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
