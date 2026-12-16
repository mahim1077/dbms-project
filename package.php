<?php
// Page 5: Package details — day-by-day itinerary (+ schedules & reviews)
// Query concept: JOIN + ORDER BY day_number
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/functions.php';

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare(
    "SELECT p.*, d.name AS destination, c.name AS category
     FROM tour_packages p
     JOIN destinations d ON d.destination_id = p.destination_id
     JOIN categories  c ON c.category_id  = p.category_id
     WHERE p.package_id = ?"
);
$stmt->execute([$id]);
$package = $stmt->fetch();
if (!$package) { http_response_code(404); die('Package not found.'); }

// Main query of this page: the itinerary
$stmt = $pdo->prepare(
    "SELECT p.title, i.day_number, i.title AS day_title, i.description
     FROM itineraries i
     JOIN tour_packages p ON p.package_id = i.package_id
     WHERE i.package_id = ?
     ORDER BY i.day_number ASC"
);
$stmt->execute([$id]);
$itinerary = $stmt->fetchAll();

$stmt = $pdo->prepare(
    "SELECT s.*, g.full_name AS guide_name, (s.seats_total - s.seats_booked) AS seats_left
     FROM tour_schedules s
     LEFT JOIN guides g ON g.guide_id = s.guide_id
     WHERE s.package_id = ? AND s.start_date >= CURDATE() AND s.status = 'open'
     ORDER BY s.start_date ASC"
);
$stmt->execute([$id]);
$schedules = $stmt->fetchAll();

$stmt = $pdo->prepare(
    "SELECT r.rating, r.comment, r.created_at, u.full_name
     FROM reviews r JOIN users u ON u.user_id = r.user_id
     WHERE r.package_id = ? ORDER BY r.created_at DESC"
);
$stmt->execute([$id]);
$reviews = $stmt->fetchAll();

$pageTitle = $package['title'];
require_once __DIR__ . '/includes/header.php';
?>
<div class="grid lg:grid-cols-3 gap-8">
  <div class="lg:col-span-2">
    <img src="<?= e($package['image_url']) ?>" alt="<?= e($package['title']) ?>" class="rounded-3xl shadow w-full h-80 object-cover mb-6">
    <div class="flex gap-2 mb-3">
      <span class="badge badge-outline"><?= e($package['destination']) ?></span>
      <span class="badge badge-secondary"><?= e($package['category']) ?></span>
      <span class="badge badge-ghost"><?= (int)$package['duration_days'] ?> days · max <?= (int)$package['max_people'] ?> people</span>
    </div>
    <h1 class="text-4xl font-extrabold mb-4"><?= e($package['title']) ?></h1>
    <p class="text-slate-600 leading-relaxed mb-10"><?= e($package['description']) ?></p>

    <h2 class="text-2xl font-extrabold mb-5">Day-by-day itinerary</h2>
    <ul class="steps steps-vertical w-full mb-12">
      <?php foreach ($itinerary as $day): ?>
      <li class="step step-primary">
        <div class="text-left ml-4 pb-6">
          <p class="font-bold">Day <?= (int)$day['day_number'] ?> — <?= e($day['day_title']) ?></p>
          <p class="text-sm text-slate-500 mt-1"><?= e($day['description']) ?></p>
        </div>
      </li>
      <?php endforeach; ?>
    </ul>

    <div class="flex items-center justify-between mb-5">
      <h2 class="text-2xl font-extrabold">Reviews</h2>
      <a href="review.php?package_id=<?= $id ?>" class="btn btn-outline btn-sm rounded-full">Write a review</a>
    </div>
    <?php if (!$reviews): ?><p class="text-slate-500">No reviews yet.</p><?php endif; ?>
    <div class="space-y-4">
      <?php foreach ($reviews as $r): ?>
      <div class="card bg-white shadow-sm p-5">
        <div class="flex justify-between">
          <span class="font-bold"><?= e($r['full_name']) ?></span>
          <span class="text-amber-500 font-semibold"><?= str_repeat('★', (int)$r['rating']) ?><span class="text-slate-300"><?= str_repeat('★', 5 - (int)$r['rating']) ?></span></span>
        </div>
        <p class="text-slate-600 mt-2"><?= e($r['comment']) ?></p>
        <p class="text-xs text-slate-400 mt-2"><?= e(date('d M Y', strtotime($r['created_at']))) ?></p>
      </div>
      <?php endforeach; ?>
    </div>
  </div>

  <aside class="card bg-white shadow h-fit p-6 lg:sticky lg:top-24">
    <p class="text-sm text-slate-500">Price per person</p>
    <p class="text-4xl font-extrabold text-emerald-700 mb-6"><?= money($package['base_price']) ?></p>
    <h3 class="font-bold mb-3">Upcoming departures</h3>
    <?php if (!$schedules): ?><p class="text-sm text-slate-500">No open departures right now.</p><?php endif; ?>
    <div class="space-y-3">
      <?php foreach ($schedules as $s): ?>
      <div class="border rounded-2xl p-4">
        <p class="font-semibold"><?= e(date('d M Y', strtotime($s['start_date']))) ?> → <?= e(date('d M Y', strtotime($s['end_date']))) ?></p>
        <p class="text-sm text-slate-500">Guide: <?= e($s['guide_name'] ?? 'TBA') ?> · <?= (int)$s['seats_left'] ?> seats left</p>
        <a href="book.php?schedule_id=<?= (int)$s['schedule_id'] ?>" class="btn btn-primary btn-sm rounded-full w-full mt-3">Book this tour</a>
      </div>
      <?php endforeach; ?>
    </div>
    <?php if (current_user()): ?>
    <form method="post" action="wishlist.php" class="mt-5">
      <?= csrf_field() ?>
      <input type="hidden" name="action" value="add">
      <input type="hidden" name="package_id" value="<?= $id ?>">
      <button class="btn btn-outline btn-sm rounded-full w-full">♡ Add to wishlist</button>
    </form>
    <?php endif; ?>
  </aside>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
