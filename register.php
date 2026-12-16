<?php
// Page 10: Register
// Query concept: INSERT with hashed password
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/functions.php';
if (current_user()) redirect('index.php');

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $name  = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $pass  = $_POST['password'] ?? '';
    if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($pass) < 6) {
        $error = 'Fill every field correctly. Password must be at least 6 characters.';
    } else {
        try {
            $stmt = $pdo->prepare(
                "INSERT INTO users (full_name, email, password_hash, phone) VALUES (?, ?, ?, ?)"
            );
            $stmt->execute([$name, $email, password_hash($pass, PASSWORD_DEFAULT), $phone]);
            flash('Registration successful. Please log in.');
            redirect('login.php');
        } catch (PDOException $e) {
            $error = ($e->getCode() === '23000')
                ? 'This email is already registered. Try logging in.'
                : 'Registration failed. Please try again.';
        }
    }
}
$pageTitle = 'Register';
require_once __DIR__ . '/includes/header.php';
?>
<div class="max-w-md mx-auto card bg-white shadow-xl p-8 mt-6">
  <h1 class="text-3xl font-extrabold mb-1">Create account</h1>
  <p class="text-slate-500 mb-6">Book tours, save wishlists, write reviews.</p>
  <?php if ($error): ?><div class="alert alert-error mb-5"><span><?= e($error) ?></span></div><?php endif; ?>
  <form method="post" class="space-y-4">
    <?= csrf_field() ?>
    <label class="form-control"><span class="label-text font-semibold mb-1">Full name</span>
      <input name="full_name" required class="input input-bordered w-full" value="<?= e($_POST['full_name'] ?? '') ?>"></label>
    <label class="form-control"><span class="label-text font-semibold mb-1">Email</span>
      <input type="email" name="email" required class="input input-bordered w-full" value="<?= e($_POST['email'] ?? '') ?>"></label>
    <label class="form-control"><span class="label-text font-semibold mb-1">Phone</span>
      <input name="phone" class="input input-bordered w-full" value="<?= e($_POST['phone'] ?? '') ?>"></label>
    <label class="form-control"><span class="label-text font-semibold mb-1">Password</span>
      <input type="password" name="password" required minlength="6" class="input input-bordered w-full"></label>
    <button class="btn btn-primary w-full rounded-full">Register</button>
  </form>
  <p class="text-sm text-center mt-5">Already have an account? <a href="login.php" class="link link-primary font-semibold">Login</a></p>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
