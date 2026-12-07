<?php require 'config.php'; $title = 'Register'; $err = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $name = trim($_POST['name']); $email = strtolower(trim($_POST['email'])); $pw = $_POST['password']; $role = $_POST['role'] == 'employer' ? 'employer' : 'seeker';
  $company = trim($_POST['company'] ?? '');
  if (strlen($name) < 2 || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($pw) < 6) $err = 'Please fill all fields correctly.';
  elseif (row(q("SELECT id FROM users WHERE email=?", 's', $email))) $err = 'This email is already registered.';
  else {
    q("INSERT INTO users(name,email,password,role,company) VALUES(?,?,?,?,?)", 'sssss', $name, $email, password_hash($pw, PASSWORD_DEFAULT), $role, $company);
    flash('Account created. Log in to continue.'); go('login.php');
  }
}
include 'includes/header.php'; ?>
<div class="panel"><h2>Create your account</h2>
<?php if ($err) echo "<div class='alert'>".e($err)."</div>"; ?>
<form method="post" class="v" novalidate>
  <label>Full name</label><input name="name" value="<?= e($_POST['name'] ?? '') ?>"><span class="err"></span>
  <label>Email</label><input name="email" type="email" value="<?= e($_POST['email'] ?? '') ?>"><span class="err"></span>
  <label>Password</label><input name="password" type="password"><span class="err"></span>
  <label>Confirm password</label><input name="confirm" type="password"><span class="err"></span>
  <label>I am a</label><select name="role"><option value="seeker">Job seeker</option><option value="employer">Employer</option></select>
  <label>Company (employers only)</label><input name="company"><span class="err"></span>
  <button class="btn">Create account</button>
</form><p class="mute" style="margin-top:18px;text-align:center">Already a member? <a href="login.php" style="color:var(--gold)">Log in</a></p></div>
<?php include 'includes/footer.php'; ?>
