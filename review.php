<?php
// Page 22: Write / edit review
// Query concept: INSERT ... ON DUPLICATE KEY UPDATE (unique user+package)
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/functions.php';
require_login();

$packageId = (int)($_REQUEST['package_id'] ?? 0);
$packages = $pdo->query(
    "SELECT package_id, title FROM tour_packages WHERE status = 'active' ORDER BY title"
)->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $packageId = (int)($_POST['package_id'] ?? 0);
    $rating = max(1, min(5, (int)($_POST['rating'] ?? 5)));
    $comment = trim($_POST['comment'] ?? '');
    $stmt = $pdo->prepare(
        "INSERT INTO reviews (user_id, package_id, rating, comment)
         VALUES (?, ?, ?, ?)
         ON DUPLICATE KEY UPDATE rating = VALUES(rating), comment = VALUES(comment)"
    );
    $stmt->execute([(int)current_user()['user_id'], $packageId, $rating, $comment]);
    flash('Thanks! Your review has been saved.');
    redirect('package.php?id=' . $packageId);
}

$existing = null;
if ($packageId > 0) {
    $stmt = $pdo->prepare("SELECT * FROM reviews WHERE user_id = ? AND package_id = ?");
    $stmt->execute([(int)current_user()['user_id'], $packageId]);
    $existing = $stmt->fetch() ?: null;
}
$pageTitle = 'Write a Review';
require_once __DIR__ . '/includes/header.php';
?>
<div class="max-w-xl mx-auto card bg-white shadow-xl p-8 mt-6">
  <h1 class="text-3xl font-extrabold mb-2"><?= $existing ? 'Edit your review' : 'Write a review' ?></h1>
  <p class="text-slate-500 mb-6">One review per package — submitting again updates your previous review.</p>
  <form method="post" class="space-y-5">
    <?= csrf_field() ?>
    <label class="form-control"><span class="label-text font-semibold mb-1">Tour package</span>
      <select name="package_id" class="select select-bordered w-full" required>
        <option value="">Choose a package</option>
        <?php foreach ($packages as $p): ?>
          <option value="<?= (int)$p['package_id'] ?>" <?= $packageId === (int)$p['package_id'] ? 'selected' : '' ?>><?= e($p['title']) ?></option>
        <?php endforeach; ?>
      </select></label>
    <div>
      <span class="label-text font-semibold">Your rating</span>
      <div class="rating rating-lg mt-2">
        <?php for ($i = 1; $i <= 5; $i++): ?>
          <input type="radio" name="rating" value="<?= $i ?>" class="mask mask-star-2 bg-amber-400"
                 <?= (($existing['rating'] ?? 5) == $i) ? 'checked' : '' ?>>
        <?php endfor; ?>
      </div>
    </div>
    <label class="form-control"><span class="label-text font-semibold mb-1">Comment</span>
      <textarea name="comment" rows="4" class="textarea textarea-bordered w-full"
                placeholder="How was the tour?"><?= e($existing['comment'] ?? '') ?></textarea></label>
    <button class="btn btn-primary rounded-full w-full">Save review</button>
  </form>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
