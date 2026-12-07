<?php require 'config.php'; need('employer'); $u = $_SESSION['u']; $id = (int)($_GET['id'] ?? 0);
$j = $id ? row(q("SELECT * FROM jobs WHERE id=? AND employer_id=?", 'ii', $id, $u['id'])) : null;
if ($id && !$j) go('my_jobs.php');
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $d = [trim($_POST['title']), trim($_POST['company']), trim($_POST['location']), $_POST['type'], trim($_POST['salary']), trim($_POST['description'])];
  if ($j) { q("UPDATE jobs SET title=?,company=?,location=?,type=?,salary=?,description=? WHERE id=? AND employer_id=?", 'ssssssii', ...$d, $id, $u['id']); flash('Job updated.'); }
  else { q("INSERT INTO jobs(title,company,location,type,salary,description,employer_id) VALUES(?,?,?,?,?,?,?)", 'ssssssi', ...$d, $u['id']); flash('Job published.'); }
  go('my_jobs.php');
}
$f = fn($k, $d = '') => e($j[$k] ?? $d); $title = $j ? 'Edit job' : 'Post a job'; include 'includes/header.php'; ?>
<div class="panel wide"><h2><?= $title ?></h2>
<form method="post" class="v" novalidate>
  <label>Job title</label><input name="title" value="<?= $f('title') ?>"><span class="err"></span>
  <label>Company</label><input name="company" required value="<?= $f('company', $u['company']) ?>"><span class="err"></span>
  <label>Location</label><input name="location" required value="<?= $f('location') ?>"><span class="err"></span>
  <label>Type</label><select name="type"><?php foreach (['Full-time','Part-time','Internship','Remote','Contract'] as $t) echo "<option ".(($j['type'] ?? '')==$t?'selected':'').">$t</option>"; ?></select>
  <label>Salary</label><input name="salary" value="<?= $f('salary') ?>">
  <label>Description</label><textarea name="description"><?= $f('description') ?></textarea><span class="err"></span>
  <button class="btn"><?= $j ? 'Save changes' : 'Publish job' ?></button>
</form></div>
<?php include 'includes/footer.php'; ?>
