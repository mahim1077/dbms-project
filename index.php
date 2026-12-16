<?php
// Page 1: Home — featured / top-rated packages
// Query concept: JOIN + LEFT JOIN + GROUP BY + AVG/COUNT + ORDER BY + LIMIT
require_once __DIR__ . '/config/db.php';
$pageTitle = 'Home';
require_once __DIR__ . '/includes/header.php';

$stmt = $pdo->query(
    "SELECT p.package_id, p.title, p.base_price, p.duration_days, p.image_url,
            d.name AS destination,
            ROUND(AVG(r.rating),1) AS avg_rating, COUNT(r.review_id) AS review_count
     FROM tour_packages p
     JOIN destinations d ON d.destination_id = p.destination_id
     LEFT JOIN reviews r ON r.package_id = p.package_id
     WHERE p.status = 'active'
     GROUP BY p.package_id
     ORDER BY avg_rating DESC, review_count DESC
     LIMIT 6"
);
$packages = $stmt->fetchAll();
?>
<section class="hero rounded-3xl overflow-hidden shadow-lg mb-12"
  style="background-image:url('https://images.unsplash.com/photo-1507525428034-b723cf961d3e?w=1600&q=80');background-size:cover;background-position:center;">
  <div class="hero-overlay hero-gradient"></div>
  <div class="hero-content text-center text-white py-24">
    <div class="max-w-2xl">
      <h1 class="text-4xl md:text-6xl font-extrabold leading-tight">Discover Bangladesh,<br>one journey at a time.</h1>
      <p class="py-6 text-lg text-white/90">Tour packages, hotels, flights and local guides — booked in minutes, stored in MySQL.</p>
      <a href="packages.php" class="btn btn-primary btn-lg rounded-full px-8">Explore Packages</a>
      <a href="schedules.php" class="btn btn-outline btn-lg rounded-full px-8 text-white border-white hover:bg-white hover:text-slate-900">Upcoming Tours</a>
    </div>
  </div>
</section>

<div class="flex items-end justify-between mb-6">
  <div>
    <h2 class="text-3xl font-extrabold">Top-rated packages</h2>
    <p class="text-slate-500 mt-1">Ranked by average customer review rating.</p>
  </div>
  <a href="packages.php" class="link link-primary font-semibold">View all →</a>
</div>

<div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
<?php foreach ($packages as $p): ?>
  <article class="card bg-white shadow hover:shadow-xl transition overflow-hidden">
    <figure class="h-48"><img src="<?= e($p['image_url']) ?>" alt="<?= e($p['title']) ?>" class="w-full h-full object-cover"></figure>
    <div class="card-body">
      <div class="flex justify-between items-center">
        <span class="badge badge-outline"><?= e($p['destination']) ?></span>
        <span class="text-sm font-semibold text-amber-500">★ <?= $p['avg_rating'] ? e($p['avg_rating']) : '—' ?>
          <span class="text-slate-400 font-normal">(<?= (int)$p['review_count'] ?>)</span></span>
      </div>
      <h3 class="card-title"><?= e($p['title']) ?></h3>
      <p class="text-slate-500 text-sm"><?= (int)$p['duration_days'] ?> days · per person</p>
      <div class="card-actions justify-between items-center mt-2">
        <span class="text-2xl font-extrabold text-emerald-700"><?= money($p['base_price']) ?></span>
        <a href="package.php?id=<?= (int)$p['package_id'] ?>" class="btn btn-primary btn-sm rounded-full px-5">Details</a>
      </div>
    </div>
  </article>
<?php endforeach; ?>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
