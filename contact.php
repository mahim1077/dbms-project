<?php
// Page 24: Contact / inquiry
// Query concept: INSERT with nullable FK (guest = NULL user_id)
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/functions.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $name    = trim($_POST['name'] ?? '');
    $email   = trim($_POST['email'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');
    if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || $subject === '' || $message === '') {
        $error = 'Please fill every field with a valid email.';
    } else {
        $stmt = $pdo->prepare(
            "INSERT INTO inquiries (user_id, name, email, subject, message) VALUES (?, ?, ?, ?, ?)"
        );
        $stmt->execute([
            current_user() ? (int)current_user()['user_id'] : null,
            $name, $email, $subject, $message,
        ]);
        flash('Message sent. We will reply to ' . $email . ' soon.');
        redirect('contact.php');
    }
}
$pageTitle = 'Contact Us';
require_once __DIR__ . '/includes/header.php';
?>
<div class="grid lg:grid-cols-5 gap-8 max-w-5xl mx-auto">
  <div class="lg:col-span-2">
    <h1 class="text-4xl font-extrabold mb-4">Contact us</h1>
    <p class="text-slate-500 leading-relaxed mb-8">Questions about a tour, group booking or custom trip? Send a message — it is saved in the <span class="font-mono">inquiries</span> table and the admin sees it on the dashboard.</p>
    <div class="space-y-3 text-sm">
      <p><span class="font-bold">Office:</span> House 12, Road 5, Dhanmondi, Dhaka</p>
      <p><span class="font-bold">Phone:</span> +880 1700-000000</p>
      <p><span class="font-bold">Email:</span> hello@wanderbd.test</p>
      <p><span class="font-bold">Hours:</span> Sat–Thu, 9 AM – 8 PM</p>
    </div>
  </div>
  <div class="lg:col-span-3 card bg-white shadow-xl p-8">
    <?php if ($error): ?><div class="alert alert-error mb-5"><span><?= e($error) ?></span></div><?php endif; ?>
    <form method="post" class="space-y-4">
      <?= csrf_field() ?>
      <div class="grid md:grid-cols-2 gap-4">
        <label class="form-control"><span class="label-text font-semibold mb-1">Your name</span>
          <input name="name" required class="input input-bordered w-full"
                 value="<?= e(current_user()['full_name'] ?? ($_POST['name'] ?? '')) ?>"></label>
        <label class="form-control"><span class="label-text font-semibold mb-1">Email</span>
          <input type="email" name="email" required class="input input-bordered w-full"
                 value="<?= e(current_user()['email'] ?? ($_POST['email'] ?? '')) ?>"></label>
      </div>
      <label class="form-control"><span class="label-text font-semibold mb-1">Subject</span>
        <input name="subject" required class="input input-bordered w-full" value="<?= e($_POST['subject'] ?? '') ?>"></label>
      <label class="form-control"><span class="label-text font-semibold mb-1">Message</span>
        <textarea name="message" rows="5" required class="textarea textarea-bordered w-full"><?= e($_POST['message'] ?? '') ?></textarea></label>
      <button class="btn btn-primary rounded-full w-full">Send message</button>
    </form>
  </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
