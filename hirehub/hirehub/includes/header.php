<?php $theme = ($_COOKIE['theme'] ?? 'dark') === 'light' ? 'light' : 'dark'; $u = $_SESSION['u'] ?? null; $cur = basename($_SERVER['PHP_SELF']); ?>
<!DOCTYPE html>
<html lang="en" data-theme="<?= $theme ?>">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title ?? 'HireHub') ?> | HireHub</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&family=Montserrat:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<header class="nav">
  <a class="brand" href="index.php" aria-label="HireHub home">
    <svg width="46" height="46" viewBox="0 0 60 60"><circle cx="30" cy="31" r="19" fill="var(--logo)"/><path d="M21 21v20M39 21v20M21 31h18" stroke="var(--bg)" stroke-width="4.5" fill="none"/><circle cx="20" cy="9" r="4.5" fill="var(--teal)"/><circle cx="46" cy="10" r="4.5" fill="none" stroke="var(--logo)" stroke-width="3"/><circle cx="12" cy="52" r="4.5" fill="none" stroke="var(--logo)" stroke-width="3"/><circle cx="37" cy="54" r="4.5" fill="var(--teal)"/></svg>
    <span><b>Hire</b><i>Hub</i></span>
  </a>
  <button class="burger" id="burger" aria-label="Menu">☰</button>
  <nav id="menu">
    <a href="index.php" class="<?= $cur=='index.php'?'on':'' ?>">Home</a>
    <a href="jobs.php" class="<?= $cur=='jobs.php'?'on':'' ?>">Browse jobs</a>
    <a href="about.php" class="<?= $cur=='about.php'?'on':'' ?>">About &amp; contact</a>
    <?php if ($u): ?>
      <a href="<?= $u['role']=='employer' ? 'my_jobs.php' : 'dashboard.php' ?>">Dashboard</a>
      <a href="profile.php">Profile</a>
      <a class="btn sm" href="logout.php">Log out</a>
    <?php else: ?>
      <a href="login.php">Log in</a><a class="btn sm" href="register.php">Join HireHub</a>
    <?php endif; ?>
    <button class="toggle" id="themeBtn" aria-label="Switch light or dark mode"><?= $theme=='dark' ? '☀' : '☾' ?></button>
  </nav>
</header>
<main class="wrap">
<?php if ($m = flash()): ?><div class="alert"><?= e($m) ?></div><?php endif; ?>
