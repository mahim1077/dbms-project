<?php
// Page 4: Tour packages — search + filter
// Query concept: multiple JOINs + LIKE + BETWEEN + category filter
require_once __DIR__ . '/config/db.php';
$pageTitle = 'Tour Packages';
require_once __DIR__ . '/includes/header.php';

$keyword  = trim($_GET['q'] ?? '');
$minPrice = (float)($_GET['min'] ?? 0);
$maxPrice = (float)($_GET['max'] ?? 1000000);
$category = (int)($_GET['category'] ?? 0);

$categories = $pdo->query("SELECT * FROM categories ORDER BY name")->fetchAll();

$sql = "SELECT p.*, d.name AS destination, c.name AS category
        FROM tour_packages p
        JOIN destinations d ON d.destination_id = p.destination_id
        JOIN categories  c ON c.category_id  = p.category_id
        WHERE p.status = 'active'
          AND p.title LIKE CONCAT('%', ?, '%')
          AND p.base_price BETWEEN ? AND ?";
$params = [$keyword, $minPrice, $maxPrice];
if ($category > 0) {
    $sql .= " AND p.category_id = ?";
    $params[] = $category;
}
$sql .= " ORDER BY p.base_price ASC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$packages = $stmt->fetchAll();
?>
<h1 class="text-4xl font-extrabold mb-2">Tour Packages</h1>
<p class="text-slate-500 mb-8">Search by name, filter by price range and category.</p>

<form method="get" class="card bg-white shadow p-5 mb-8 grid gap-4 md:grid-cols-5 items-end">
  <label class="form-control md:col-span-2">
    <span class="label-text font-semibold mb-1">Keyword</span>
    <input type="text" name="q" value="<?= e($keyword) ?>" placeholder="e.g. Cox's Bazar" class="input input-bordered w-full">
  </label>
  <label class="form-control">
    <span class="label-text font-semibold mb-1">Min price (৳)</span>
    <input type="number" name="min" min="0" value="<?= e($minPrice ?: '') ?>" class="input input-bordered w-full">
  </label>
  <label class="form-control">
    <span class="label-text font-semibold mb-1">Max price (৳)</span>
    <input type="number" name="max" min="0" value="<?= e($maxPrice < 1000000 ? $maxPrice : '') ?>" class="input input-bordered w-full">
  </label>
  <div class="flex gap-2">
    <label class="form-control flex-1">
      <span class="label-text font-semibold mb-1">Category</span>
      <select name="category" class="select select-bordered w-full">
        <option value="0">All</option>
        <?php foreach ($categories as $c): ?>
          <option value="<?= (int)$c['category_id'] ?>" <?= $category === (int)$c['category_id'] ? 'selected' : '' ?>><?= e($c['name']) ?></option>
        <?php endforeach; ?>
      </select>
    </label>
    <button class="btn btn-primary self-end">Search</button>
  </div>
</form>

<p class="text-sm text-slate-500 mb-4"><?= count($packages) ?> package(s) found.</p>
<div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
<?php foreach ($packages as $p): ?>
  <article class="card bg-white shadow hover:shadow-xl transition overflow-hidden">
    <figure class="h-44"><img src="<?= e($p['image_url']) ?>" alt="<?= e($p['title']) ?>" class="w-full h-full object-cover"></figure>
    <div class="card-body">
      <div class="flex gap-2">
        <span class="badge badge-outline"><?= e($p['destination']) ?></span>
        <span class="badge badge-secondary"><?= e($p['category']) ?></span>
      </div>
      <h2 class="card-title"><?= e($p['title']) ?></h2>
      <p class="text-sm text-slate-500 line-clamp-2"><?= e($p['description']) ?></p>
      <div class="card-actions justify-between items-center mt-2">
        <span class="text-xl font-extrabold text-emerald-700"><?= money($p['base_price']) ?>
          <span class="text-xs text-slate-400 font-normal">/ <?= (int)$p['duration_days'] ?> days</span></span>
        <div class="flex gap-2">
          <?php if (current_user()): ?>
          <form method="post" action="wishlist.php">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="add">
            <input type="hidden" name="package_id" value="<?= (int)$p['package_id'] ?>">
            <button class="btn btn-outline btn-sm rounded-full" title="Add to wishlist">♡</button>
          </form>
          <?php endif; ?>
          <a href="package.php?id=<?= (int)$p['package_id'] ?>" class="btn btn-primary btn-sm rounded-full px-5">Details</a>
        </div>
      </div>
    </div>
  </article>
<?php endforeach; ?>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
