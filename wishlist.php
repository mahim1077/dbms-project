<?php
// Page 23: Wishlist — add, list, remove
// Query concepts: INSERT IGNORE, JOIN list, DELETE
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/functions.php';
require_login();
$userId = (int)current_user()['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $packageId = (int)($_POST['package_id'] ?? 0);
    if (($_POST['action'] ?? '') === 'add') {
        $stmt = $pdo->prepare("INSERT IGNORE INTO wishlist (user_id, package_id) VALUES (?, ?)");
        $stmt->execute([$userId, $packageId]);
        flash($stmt->rowCount() ? 'Added to your wishlist.' : 'Already in your wishlist.');
    } elseif (($_POST['action'] ?? '') === 'remove') {
        $stmt = $pdo->prepare("DELETE FROM wishlist WHERE user_id = ? AND package_id = ?");
        $stmt->execute([$userId, $packageId]);
        flash('Removed from your wishlist.');
    }
    redirect('wishlist.php');
}

$stmt = $pdo->prepare(
    "SELECT p.package_id, p.title, p.base_price, p.duration_days, p.image_url,
            d.name AS destination, w.added_at
     FROM wishlist w
     JOIN tour_packages p ON p.package_id = w.package_id
     JOIN destinations d ON d.destination_id = p.destination_id
     WHERE w.user_id = ?
     ORDER BY w.added_at DESC"
);
$stmt->execute([$userId]);
$items = $stmt->fetchAll();

$pageTitle = 'My Wishlist';
require_once __DIR__ . '/includes/header.php';
?>
<h1 class="text-4xl font-extrabold mb-2">My Wishlist</h1>
<p class="text-slate-500 mb-8"><?= count($items) ?> package(s) saved for later.</p>

<?php if (!$items): ?>
  <div class="card bg-white shadow p-12 text-center">
    <p class="text-lg font-semibold mb-4">Your wishlist is empty.</p>
    <a href="packages.php" class="btn btn-primary rounded-full px-8 mx-auto">Browse packages</a>
  </div>
<?php endif; ?>

<div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
<?php foreach ($items as $p): ?>
  <article class="card bg-white shadow hover:shadow-xl transition overflow-hidden">
    <figure class="h-44"><img src="<?= e($p['image_url']) ?>" class="w-full h-full object-cover" alt=""></figure>
    <div class="card-body">
      <span class="badge badge-outline w-fit"><?= e($p['destination']) ?></span>
      <h2 class="card-title"><?= e($p['title']) ?></h2>
      <p class="text-sm text-slate-500"><?= (int)$p['duration_days'] ?> days · saved <?= e(date('d M Y', strtotime($p['added_at']))) ?></p>
      <div class="card-actions justify-between items-center mt-2">
        <span class="text-xl font-extrabold text-emerald-700"><?= money($p['base_price']) ?></span>
        <div class="flex gap-2">
          <form method="post">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="remove">
            <input type="hidden" name="package_id" value="<?= (int)$p['package_id'] ?>">
            <button class="btn btn-error btn-outline btn-sm rounded-full">Remove</button>
          </form>
          <a href="package.php?id=<?= (int)$p['package_id'] ?>" class="btn btn-primary btn-sm rounded-full px-5">Details</a>
        </div>
      </div>
    </div>
  </article>
<?php endforeach; ?>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
