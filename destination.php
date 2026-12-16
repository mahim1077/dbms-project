<?php
// Page 3: Destination details — packages of one destination
// Query concept: JOIN + WHERE with parameter
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/functions.php';

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM destinations WHERE destination_id = ?");
$stmt->execute([$id]);
$destination = $stmt->fetch();
if (!$destination) { http_response_code(404); die('Destination not found.'); }

$stmt = $pdo->prepare(
    "SELECT p.*, c.name AS category
     FROM tour_packages p
     JOIN categories c ON c.category_id = p.category_id
     WHERE p.destination_id = ? AND p.status = 'active'
     ORDER BY p.base_price ASC"
);
$stmt->execute([$id]);
$packages = $stmt->fetchAll();

$pageTitle = $destination['name'];
require_once __DIR__ . '/includes/header.php';
?>
<section class="hero rounded-3xl overflow-hidden shadow mb-10"
  style="background-image:url('<?= e($destination['image_url']) ?>');background-size:cover;background-position:center;">
  <div class="hero-overlay hero-gradient"></div>
  <div class="hero-content text-white py-20 text-center">
    <div>
      <h1 class="text-5xl font-extrabold"><?= e($destination['name']) ?></h1>
      <p class="mt-3 text-white/90"><?= e($destination['city']) ?>, <?= e($destination['country']) ?> · Best season: <?= e($destination['best_season']) ?></p>
      <p class="mt-4 max-w-2xl mx-auto text-white/85"><?= e($destination['description']) ?></p>
    </div>
  </div>
</section>

<h2 class="text-2xl font-extrabold mb-6">Packages in <?= e($destination['name']) ?></h2>
<?php if (!$packages): ?>
  <div class="alert alert-info">No active packages for this destination yet.</div>
<?php endif; ?>
<div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
<?php foreach ($packages as $p): ?>
  <article class="card bg-white shadow hover:shadow-xl transition overflow-hidden">
    <figure class="h-44"><img src="<?= e($p['image_url']) ?>" alt="<?= e($p['title']) ?>" class="w-full h-full object-cover"></figure>
    <div class="card-body">
      <span class="badge badge-secondary w-fit"><?= e($p['category']) ?></span>
      <h3 class="card-title"><?= e($p['title']) ?></h3>
      <p class="text-sm text-slate-500 line-clamp-2"><?= e($p['description']) ?></p>
      <div class="card-actions justify-between items-center mt-2">
        <span class="text-xl font-extrabold text-emerald-700"><?= money($p['base_price']) ?>
          <span class="text-xs text-slate-400 font-normal">/ <?= (int)$p['duration_days'] ?> days</span></span>
        <a href="package.php?id=<?= (int)$p['package_id'] ?>" class="btn btn-primary btn-sm rounded-full px-5">Details</a>
      </div>
    </div>
  </article>
<?php endforeach; ?>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
