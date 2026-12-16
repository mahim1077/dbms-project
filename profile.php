<?php
// Page 12: My profile — view & update
// Query concept: UPDATE ... WHERE user_id = ?
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/functions.php';
require_login();
$userId = (int)current_user()['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $name  = trim($_POST['full_name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    if ($name !== '') {
        $stmt = $pdo->prepare("UPDATE users SET full_name = ?, phone = ? WHERE user_id = ?");
        $stmt->execute([$name, $phone, $userId]);
        $_SESSION['user']['full_name'] = $name;
        flash('Profile updated.');
        redirect('profile.php');
    }
}

$stmt = $pdo->prepare(
    "SELECT user_id, full_name, email, phone, role, created_at,
            (SELECT COUNT(*) FROM bookings WHERE user_id = users.user_id) AS booking_count,
            (SELECT COUNT(*) FROM reviews  WHERE user_id = users.user_id) AS review_count
     FROM users WHERE user_id = ?"
);
$stmt->execute([$userId]);
$profile = $stmt->fetch();

$pageTitle = 'My Profile';
require_once __DIR__ . '/includes/header.php';
?>
<div class="max-w-2xl mx-auto">
  <h1 class="text-4xl font-extrabold mb-8">My Profile</h1>
  <div class="card bg-white shadow p-8">
    <div class="flex items-center gap-5 mb-8">
      <div class="avatar placeholder">
        <div class="bg-emerald-100 text-emerald-700 rounded-full w-20">
          <span class="text-3xl font-extrabold"><?= e(strtoupper(substr($profile['full_name'], 0, 1))) ?></span>
        </div>
      </div>
      <div>
        <p class="text-2xl font-extrabold"><?= e($profile['full_name']) ?></p>
        <p class="text-slate-500"><?= e($profile['email']) ?> · <?= e(ucfirst($profile['role'])) ?></p>
        <p class="text-sm text-slate-400">Member since <?= e(date('d M Y', strtotime($profile['created_at']))) ?>
          · <?= (int)$profile['booking_count'] ?> bookings · <?= (int)$profile['review_count'] ?> reviews</p>
      </div>
    </div>
    <form method="post" class="space-y-4">
      <?= csrf_field() ?>
      <label class="form-control"><span class="label-text font-semibold mb-1">Full name</span>
        <input name="full_name" required class="input input-bordered w-full" value="<?= e($profile['full_name']) ?>"></label>
      <label class="form-control"><span class="label-text font-semibold mb-1">Phone</span>
        <input name="phone" class="input input-bordered w-full" value="<?= e($profile['phone']) ?>"></label>
      <label class="form-control"><span class="label-text font-semibold mb-1">Email (cannot change)</span>
        <input class="input input-bordered w-full bg-slate-50" value="<?= e($profile['email']) ?>" disabled></label>
      <button class="btn btn-primary rounded-full px-8">Save changes</button>
    </form>
  </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
