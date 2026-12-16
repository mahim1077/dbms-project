<?php
// Page 2: Destinations — package count per destination
// Query concept: LEFT JOIN + GROUP BY + COUNT
require_once __DIR__ . '/config/db.php';
$pageTitle = 'Destinations';
require_once __DIR__ . '/includes/header.php';

$destinations = $pdo->query(
    "SELECT d.*, COUNT(p.package_id) AS package_count
     FROM destinations d
     LEFT JOIN tour_packages p
       ON p.destination_id = d.destination_id AND p.status = 'active'
     GROUP BY d.destination_id
     ORDER BY package_count DESC, d.name ASC"
)->fetchAll();
?>
<h1 class="text-4xl font-extrabold mb-2">Destinations</h1>
<p class="text-slate-500 mb-8">Every place we take you, with the number of active tour packages for each.</p>

<div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
<?php foreach ($destinations as $d): ?>
  <a href="destination.php?id=<?= (int)$d['destination_id'] ?>" class="card bg-white shadow hover:shadow-xl transition overflow-hidden group">
    <figure class="h-52 relative">
      <img src="<?= e($d['image_url']) ?>" alt="<?= e($d['name']) ?>" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
      <span class="badge badge-primary absolute top-3 right-3"><?= (int)$d['package_count'] ?> packages</span>
    </figure>
    <div class="card-body">
      <h2 class="card-title"><?= e($d['name']) ?> <span class="text-sm font-normal text-slate-400"><?= e($d['city']) ?>, <?= e($d['country']) ?></span></h2>
      <p class="text-sm text-slate-500 line-clamp-2"><?= e($d['description']) ?></p>
      <p class="text-sm"><span class="font-semibold">Best season:</span> <?= e($d['best_season']) ?></p>
    </div>
  </a>
<?php endforeach; ?>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
