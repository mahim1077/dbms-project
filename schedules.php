<?php
// Page 9: Upcoming tours — departures with seats left
// Query concept: JOIN + calculated column (seats_left) + CURDATE()
require_once __DIR__ . '/config/db.php';
$pageTitle = 'Upcoming Tours';
require_once __DIR__ . '/includes/header.php';

$people = max(1, (int)($_GET['people'] ?? 1));
$stmt = $pdo->prepare(
    "SELECT s.schedule_id, s.start_date, s.end_date,
            (s.seats_total - s.seats_booked) AS seats_left,
            p.package_id, p.title, p.base_price, p.image_url,
            d.name AS destination, g.full_name AS guide_name
     FROM tour_schedules s
     JOIN tour_packages p ON p.package_id = s.package_id
     JOIN destinations d ON d.destination_id = p.destination_id
     LEFT JOIN guides g ON g.guide_id = s.guide_id
     WHERE s.start_date >= CURDATE() AND s.status = 'open'
       AND (s.seats_total - s.seats_booked) >= ?
     ORDER BY s.start_date ASC"
);
$stmt->execute([$people]);
$schedules = $stmt->fetchAll();
?>
<h1 class="text-4xl font-extrabold mb-2">Upcoming Tours</h1>
<p class="text-slate-500 mb-8">Fixed departure dates with a guide assigned. Seats are limited.</p>

<form method="get" class="flex items-end gap-3 mb-8">
  <label class="form-control">
    <span class="label-text font-semibold mb-1">Travellers</span>
    <input type="number" name="people" min="1" value="<?= $people ?>" class="input input-bordered w-32 bg-white">
  </label>
  <button class="btn btn-primary">Check availability</button>
</form>

<div class="space-y-4">
<?php foreach ($schedules as $s): ?>
  <article class="card bg-white shadow hover:shadow-lg transition md:card-side overflow-hidden">
    <figure class="md:w-64 h-44 md:h-auto"><img src="<?= e($s['image_url']) ?>" alt="<?= e($s['title']) ?>" class="w-full h-full object-cover"></figure>
    <div class="card-body">
      <div class="flex flex-wrap gap-2">
        <span class="badge badge-outline"><?= e($s['destination']) ?></span>
        <span class="badge <?= (int)$s['seats_left'] <= 5 ? 'badge-error' : 'badge-success' ?>"><?= (int)$s['seats_left'] ?> seats left</span>
      </div>
      <h2 class="card-title"><?= e($s['title']) ?></h2>
      <p class="text-sm text-slate-500">
        <?= e(date('d M Y', strtotime($s['start_date']))) ?> → <?= e(date('d M Y', strtotime($s['end_date']))) ?>
        · Guide: <?= e($s['guide_name'] ?? 'To be announced') ?>
      </p>
      <div class="card-actions justify-between items-center mt-2">
        <span class="text-2xl font-extrabold text-emerald-700"><?= money($s['base_price']) ?>
          <span class="text-xs text-slate-400 font-normal">per person</span></span>
        <div class="flex gap-2">
          <a href="package.php?id=<?= (int)$s['package_id'] ?>" class="btn btn-outline btn-sm rounded-full px-5">Details</a>
          <a href="book.php?schedule_id=<?= (int)$s['schedule_id'] ?>" class="btn btn-primary btn-sm rounded-full px-5">Book now</a>
        </div>
      </div>
    </div>
  </article>
<?php endforeach; ?>
<?php if (!$schedules): ?><div class="alert alert-info">No upcoming tour has that many seats left.</div><?php endif; ?>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
