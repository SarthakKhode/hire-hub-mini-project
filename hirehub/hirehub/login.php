<?php require 'config.php'; $title = 'Log in'; $err = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $email = strtolower(trim($_POST['email']));
  $u = row(q("SELECT * FROM users WHERE email=?", 's', $email));
  if ($u && password_verify($_POST['password'], $u['password'])) {
    session_regenerate_id(true); unset($u['password']); $_SESSION['u'] = $u;
    if (!empty($_POST['remember'])) setcookie('remember_email', $email, time() + 86400 * 30, '/'); else setcookie('remember_email', '', time() - 3600, '/');
    go($u['role'] == 'employer' ? 'my_jobs.php' : 'dashboard.php');
  }
  $err = 'Incorrect email or password.';
}
include 'includes/header.php'; ?>
<div class="panel"><h2>Welcome back</h2>
<?php if ($err) echo "<div class='alert'>".e($err)."</div>"; ?>
<form method="post" class="v" novalidate>
  <label>Email</label><input name="email" type="email" value="<?= e($_COOKIE['remember_email'] ?? '') ?>"><span class="err"></span>
  <label>Password</label><input name="password" type="password"><span class="err"></span>
  <label style="display:flex;gap:8px;align-items:center"><input type="checkbox" name="remember" style="width:auto" <?= isset($_COOKIE['remember_email']) ? 'checked' : '' ?>> Remember my email</label>
  <button class="btn">Log in</button>
</form><p class="mute" style="margin-top:18px;text-align:center">New here? <a href="register.php" style="color:var(--gold)">Create an account</a></p></div>
<?php include 'includes/footer.php'; ?>
