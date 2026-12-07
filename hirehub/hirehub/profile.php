<?php require 'config.php'; need(); $title = 'Profile'; $id = $_SESSION['u']['id'];
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  q("UPDATE users SET name=?, phone=?, company=? WHERE id=?", 'sssi', trim($_POST['name']), trim($_POST['phone']), trim($_POST['company'] ?? ''), $id);
  if (strlen($_POST['password']) >= 6) q("UPDATE users SET password=? WHERE id=?", 'si', password_hash($_POST['password'], PASSWORD_DEFAULT), $id);
  $u = row(q("SELECT * FROM users WHERE id=?", 'i', $id)); unset($u['password']); $_SESSION['u'] = $u; flash('Profile updated.'); go('profile.php');
}
$u = $_SESSION['u']; include 'includes/header.php'; ?>
<div class="panel"><h2>Your profile</h2>
<form method="post" class="v" novalidate>
  <label>Email (cannot be changed)</label><input value="<?= e($u['email']) ?>" disabled>
  <label>Full name</label><input name="name" value="<?= e($u['name']) ?>"><span class="err"></span>
  <label>Phone</label><input name="phone" value="<?= e($u['phone']) ?>"><span class="err"></span>
  <?php if ($u['role'] == 'employer'): ?><label>Company</label><input name="company" value="<?= e($u['company']) ?>"><?php endif; ?>
  <label>New password (leave blank to keep current)</label><input name="password" type="password">
  <button class="btn">Save changes</button>
</form></div>
<?php include 'includes/footer.php'; ?>
