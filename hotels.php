<?php
// Page 6: Hotels — by destination, with cheapest room price
// Query concept: JOIN + GROUP BY + MIN/COUNT aggregate
require_once __DIR__ . '/config/db.php';
$pageTitle = 'Hotels';
require_once __DIR__ . '/includes/header.php';

$destinationId = (int)($_GET['destination'] ?? 0);
$minStar = (float)($_GET['star'] ?? 0);
$destinations = $pdo->query("SELECT destination_id, name FROM destinations ORDER BY name")->fetchAll();

$sql = "SELECT h.*, d.name AS destination,
               MIN(r.price_per_night) AS min_price, COUNT(r.room_id) AS room_types
        FROM hotels h
        JOIN destinations d ON d.destination_id = h.destination_id
        JOIN rooms r ON r.hotel_id = h.hotel_id
        WHERE h.star_rating >= ?";
$params = [$minStar];
if ($destinationId > 0) {
    $sql .= " AND h.destination_id = ?";
    $params[] = $destinationId;
}
$sql .= " GROUP BY h.hotel_id ORDER BY h.star_rating DESC, min_price ASC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$hotels = $stmt->fetchAll();
?>
<h1 class="text-4xl font-extrabold mb-2">Hotels</h1>
<p class="text-slate-500 mb-8">Partner hotels with room types and nightly prices. Add a hotel while booking a tour.</p>

<form method="get" class="card bg-white shadow p-5 mb-8 grid gap-4 md:grid-cols-3 items-end">
  <label class="form-control">
    <span class="label-text font-semibold mb-1">Destination</span>
    <select name="destination" class="select select-bordered w-full">
      <option value="0">All destinations</option>
      <?php foreach ($destinations as $d): ?>
        <option value="<?= (int)$d['destination_id'] ?>" <?= $destinationId === (int)$d['destination_id'] ? 'selected' : '' ?>><?= e($d['name']) ?></option>
      <?php endforeach; ?>
    </select>
  </label>
  <label class="form-control">
    <span class="label-text font-semibold mb-1">Minimum star rating</span>
    <select name="star" class="select select-bordered w-full">
      <?php foreach ([0, 3, 4, 4.5, 5] as $s): ?>
        <option value="<?= $s ?>" <?= $minStar == $s ? 'selected' : '' ?>><?= $s == 0 ? 'Any' : $s . '★ & up' ?></option>
      <?php endforeach; ?>
    </select>
  </label>
  <button class="btn btn-primary">Filter</button>
</form>

<div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
<?php foreach ($hotels as $h): ?>
  <article class="card bg-white shadow hover:shadow-xl transition overflow-hidden">
    <figure class="h-44"><img src="<?= e($h['image_url']) ?>" alt="<?= e($h['name']) ?>" class="w-full h-full object-cover"></figure>
    <div class="card-body">
      <div class="flex justify-between items-center">
        <span class="badge badge-outline"><?= e($h['destination']) ?></span>
        <span class="text-amber-500 font-bold">★ <?= e($h['star_rating']) ?></span>
      </div>
      <h2 class="card-title"><?= e($h['name']) ?></h2>
      <p class="text-sm text-slate-500"><?= e($h['address']) ?></p>
      <p class="text-sm text-slate-500 line-clamp-2"><?= e($h['description']) ?></p>
      <div class="card-actions justify-between items-center mt-2">
        <span class="text-sm text-slate-500"><?= (int)$h['room_types'] ?> room types · from</span>
        <span class="text-xl font-extrabold text-emerald-700"><?= money($h['min_price']) ?><span class="text-xs text-slate-400 font-normal">/night</span></span>
      </div>
    </div>
  </article>
<?php endforeach; ?>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
