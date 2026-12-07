<?php require 'config.php'; need('employer'); $u = $_SESSION['u']; $jid = (int)($_GET['job'] ?? 0);
$j = row(q("SELECT * FROM jobs WHERE id=? AND employer_id=?", 'ii', $jid, $u['id'])); if (!$j) go('my_jobs.php');
if ($_SERVER['REQUEST_METHOD'] == 'POST' && in_array($_POST['status'], ['Pending','Shortlisted','Rejected'])) {
  q("UPDATE applications SET status=? WHERE id=? AND job_id=?", 'sii', $_POST['status'], (int)$_POST['id'], $jid); flash('Status updated.'); go("applicants.php?job=$jid");
}
$apps = rows(q("SELECT a.*, u.name, u.email, u.phone FROM applications a JOIN users u ON u.id=a.seeker_id WHERE a.job_id=? ORDER BY a.id DESC", 'i', $jid));
$title = 'Applicants'; include 'includes/header.php'; ?>
<h2>Applicants: <?= e($j['title']) ?></h2>
<div class="table-scroll"><table><tr><th>Name</th><th>Email</th><th>Note</th><th>Résumé</th><th>Status</th></tr>
<?php foreach ($apps as $a): ?><tr><td><?= e($a['name']) ?></td><td><?= e($a['email']) ?></td><td><?= e($a['note']) ?></td>
<td><?= $a['resume'] ? '<a style="color:var(--gold)" href="uploads/'.e($a['resume']).'" target="_blank">Download</a>' : '-' ?></td>
<td><form method="post" class="inline"><input type="hidden" name="id" value="<?= $a['id'] ?>"><select name="status" style="width:auto;padding:6px" onchange="this.form.submit()">
<?php foreach (['Pending','Shortlisted','Rejected'] as $s) echo "<option ".($a['status']==$s?'selected':'').">$s</option>"; ?></select></form></td></tr><?php endforeach; ?></table></div>
<?php if (!$apps) echo '<p class="mute" style="margin-top:18px">No applications yet.</p>'; ?>
<p style="margin-top:24px"><a class="btn ghost sm" href="my_jobs.php">Back to listings</a></p>
<?php include 'includes/footer.php'; ?>
