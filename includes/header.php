<?php
require_once __DIR__ . '/functions.php';
$pageTitle = $pageTitle ?? 'WanderBD Travel Agency';
$user = current_user();
$current = basename($_SERVER['PHP_SELF'] ?? 'index.php');
$nav = [
    'index.php' => 'Home', 'destinations.php' => 'Destinations',
    'packages.php' => 'Packages', 'hotels.php' => 'Hotels',
    'flights.php' => 'Flights', 'guides.php' => 'Guides',
    'schedules.php' => 'Upcoming Tours', 'contact.php' => 'Contact',
];
?>
<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($pageTitle) ?> | WanderBD</title>
<script src="https://cdn.tailwindcss.com"></script>
<link href="https://cdn.jsdelivr.net/npm/daisyui@4.12.14/dist/full.min.css" rel="stylesheet" type="text/css">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
  body { font-family: 'Inter', system-ui, sans-serif; background:#f8fafc; }
  .hero-gradient { background: linear-gradient(120deg, rgba(2,44,34,.82), rgba(8,145,178,.55)); }
</style>
</head>
<body class="min-h-screen flex flex-col text-slate-800">
<header class="navbar bg-white/95 backdrop-blur shadow-sm sticky top-0 z-50 px-4 lg:px-10">
  <div class="navbar-start">
    <div class="dropdown lg:hidden">
      <div tabindex="0" role="button" class="btn btn-ghost btn-circle">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
      </div>
      <ul tabindex="0" class="menu menu-sm dropdown-content mt-3 z-[1] p-2 shadow bg-white rounded-box w-56">
        <?php foreach ($nav as $file => $label): ?>
          <li><a href="<?= $file ?>"><?= $label ?></a></li>
        <?php endforeach; ?>
      </ul>
    </div>
    <a href="index.php" class="text-xl font-extrabold tracking-tight text-emerald-700">Wander<span class="text-cyan-600">BD</span>
      <span class="hidden sm:inline text-xs font-medium text-slate-400 ml-1">Travel Agency</span></a>
  </div>
  <nav class="navbar-center hidden lg:flex">
    <ul class="menu menu-horizontal px-1 font-medium">
      <?php foreach ($nav as $file => $label): ?>
        <li><a href="<?= $file ?>" class="<?= $current === $file ? 'text-emerald-700 font-bold' : '' ?>"><?= $label ?></a></li>
      <?php endforeach; ?>
    </ul>
  </nav>
  <div class="navbar-end gap-2">
    <?php if ($user): ?>
      <a href="wishlist.php" class="btn btn-ghost btn-sm hidden sm:inline-flex">Wishlist</a>
      <a href="my-bookings.php" class="btn btn-ghost btn-sm hidden sm:inline-flex">My Bookings</a>
      <?php if ($user['role'] === 'admin'): ?>
        <a href="admin.php" class="btn btn-warning btn-sm">Admin</a>
      <?php endif; ?>
      <div class="dropdown dropdown-end">
        <div tabindex="0" role="button" class="btn btn-primary btn-sm rounded-full px-4"><?= e(explode(' ', $user['full_name'])[0]) ?></div>
        <ul tabindex="0" class="menu menu-sm dropdown-content mt-3 z-[1] p-2 shadow bg-white rounded-box w-48">
          <li><a href="profile.php">My Profile</a></li>
          <li><a href="my-bookings.php">My Bookings</a></li>
          <li><a href="wishlist.php">Wishlist</a></li>
          <li><a href="logout.php">Logout</a></li>
        </ul>
      </div>
    <?php else: ?>
      <a href="login.php" class="btn btn-ghost btn-sm">Login</a>
      <a href="register.php" class="btn btn-primary btn-sm rounded-full px-5">Register</a>
    <?php endif; ?>
  </div>
</header>
<main class="flex-1 w-full max-w-7xl mx-auto px-4 lg:px-10 py-8">
<?php if ($msg = flash()): ?>
  <div role="alert" class="alert alert-success shadow-sm mb-6"><span><?= e($msg) ?></span></div>
<?php endif; ?>
