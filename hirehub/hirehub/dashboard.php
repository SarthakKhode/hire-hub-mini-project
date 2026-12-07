<?php require 'config.php'; need('seeker'); $title = 'My applications'; $u = $_SESSION['u'];
if ($_SERVER['REQUEST_METHOD'] == 'POST') { q("DELETE FROM applications WHERE id=? AND seeker_id=?", 'ii', (int)$_POST['id'], $u['id']); flash('Application withdrawn.'); go('dashboard.php'); }
$apps = rows(q("SELECT a.*, j.title, j.company FROM applications a JOIN jobs j ON j.id=a.job_id WHERE a.seeker_id=? ORDER BY a.id DESC", 'i', $u['id']));
include 'includes/header.php'; ?>
<h2>Hello, <?= e($u['name']) ?></h2><p class="mute" style="margin-bottom:24px">Your applications</p>
<div class="table-scroll"><table><tr><th>Job</th><th>Company</th><th>Applied</th><th>Status</th><th></th></tr>
<?php foreach ($apps as $a): ?><tr><td><a href="job.php?id=<?= $a['job_id'] ?>"><?= e($a['title']) ?></a></td><td><?= e($a['company']) ?></td><td><?= date('d M Y', strtotime($a['applied_at'])) ?></td><td><span class="status"><?= $a['status'] ?></span></td>
<td><form method="post" class="inline" data-confirm="Withdraw this application?"><input type="hidden" name="id" value="<?= $a['id'] ?>"><button class="btn danger">Withdraw</button></form></td></tr><?php endforeach; ?></table></div>
<?php if (!$apps) echo '<p class="mute" style="margin-top:18px">No applications yet. <a href="jobs.php" style="color:var(--gold)">Browse jobs</a> to get started.</p>'; include 'includes/footer.php'; ?>
