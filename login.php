<?php
// Page 11: Login
// Query concept: SELECT by unique email + password_verify in PHP
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/functions.php';
if (current_user()) redirect('index.php');

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $email = trim($_POST['email'] ?? '');
    $pass  = $_POST['password'] ?? '';

    $stmt = $pdo->prepare(
        "SELECT user_id, full_name, email, role, password_hash FROM users WHERE email = ?"
    );
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($pass, $user['password_hash'])) {
        unset($user['password_hash']);
        $_SESSION['user'] = $user;
        flash('Welcome back, ' . $user['full_name'] . '!');
        redirect($user['role'] === 'admin' ? 'admin.php' : 'my-bookings.php');
    }
    $error = 'Invalid email or password.';
}
$pageTitle = 'Login';
require_once __DIR__ . '/includes/header.php';
?>
<div class="max-w-md mx-auto card bg-white shadow-xl p-8 mt-6">
  <h1 class="text-3xl font-extrabold mb-1">Welcome back</h1>
  <p class="text-slate-500 mb-6">Log in to manage your bookings.</p>
  <?php if ($error): ?><div class="alert alert-error mb-5"><span><?= e($error) ?></span></div><?php endif; ?>
  <form method="post" class="space-y-4">
    <?= csrf_field() ?>
    <label class="form-control"><span class="label-text font-semibold mb-1">Email</span>
      <input type="email" name="email" required class="input input-bordered w-full" value="<?= e($_POST['email'] ?? '') ?>"></label>
    <label class="form-control"><span class="label-text font-semibold mb-1">Password</span>
      <input type="password" name="password" required class="input input-bordered w-full"></label>
    <button class="btn btn-primary w-full rounded-full">Login</button>
  </form>
  <div class="bg-slate-50 rounded-2xl p-4 text-sm mt-6">
    <p class="font-bold mb-1">Demo accounts</p>
    <p>Customer: customer@wanderbd.test / customer123<br>Admin: admin@wanderbd.test / admin123</p>
  </div>
  <p class="text-sm text-center mt-5">New here? <a href="register.php" class="link link-primary font-semibold">Create an account</a></p>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
