<?php
// Page 8: Guides — filter by language
// Query concept: LIKE search + ORDER BY experience
require_once __DIR__ . '/config/db.php';
$pageTitle = 'Our Guides';
require_once __DIR__ . '/includes/header.php';

$language = trim($_GET['language'] ?? '');
$stmt = $pdo->prepare(
    "SELECT * FROM guides
     WHERE language LIKE CONCAT('%', ?, '%')
     ORDER BY experience_years DESC"
);
$stmt->execute([$language]);
$guides = $stmt->fetchAll();
?>
<h1 class="text-4xl font-extrabold mb-2">Our Guides</h1>
<p class="text-slate-500 mb-8">Local experts who lead our tours. Filter by the language you speak.</p>

<form method="get" class="flex gap-3 mb-8 max-w-xl">
  <input type="text" name="language" value="<?= e($language) ?>" placeholder="e.g. English, Bangla, Hindi"
         class="input input-bordered w-full bg-white">
  <button class="btn btn-primary px-8">Search</button>
</form>

<div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
<?php foreach ($guides as $g): ?>
  <article class="card bg-white shadow hover:shadow-xl transition">
    <div class="card-body items-center text-center">
      <div class="avatar placeholder mb-2">
        <div class="bg-emerald-100 text-emerald-700 rounded-full w-20">
          <span class="text-2xl font-extrabold"><?= e(strtoupper(substr($g['full_name'], 0, 1))) ?></span>
        </div>
      </div>
      <h2 class="card-title"><?= e($g['full_name']) ?></h2>
      <p class="text-sm text-slate-500"><?= e($g['language']) ?></p>
      <div class="flex gap-2 mt-2">
        <span class="badge badge-outline"><?= (int)$g['experience_years'] ?> years experience</span>
        <span class="badge badge-outline"><?= money($g['daily_fee']) ?>/day</span>
      </div>
      <p class="text-sm text-slate-400 mt-3"><?= e($g['email']) ?> · <?= e($g['phone']) ?></p>
    </div>
  </article>
<?php endforeach; ?>
</div>
<?php if (!$guides): ?><div class="alert alert-info">No guide found for that language.</div><?php endif; ?>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
