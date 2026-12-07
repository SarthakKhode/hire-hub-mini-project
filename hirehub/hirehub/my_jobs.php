<?php require 'config.php'; need('employer'); $title = 'Employer dashboard'; $u = $_SESSION['u'];
if ($_SERVER['REQUEST_METHOD'] == 'POST') { q("DELETE FROM jobs WHERE id=? AND employer_id=?", 'ii', (int)$_POST['id'], $u['id']); flash('Job deleted.'); go('my_jobs.php'); }
$jobs = rows(q("SELECT j.*, (SELECT COUNT(*) FROM applications WHERE job_id=j.id) apps FROM jobs j WHERE employer_id=? ORDER BY id DESC", 'i', $u['id']));
include 'includes/header.php'; ?>
<div class="sec-head"><h2>Your job listings</h2><a class="btn" href="post_job.php">Post a job</a></div>
<div class="table-scroll"><table><tr><th>Title</th><th>Location</th><th>Type</th><th>Applicants</th><th>Actions</th></tr>
<?php foreach ($jobs as $j): ?><tr><td><?= e($j['title']) ?></td><td><?= e($j['location']) ?></td><td><?= e($j['type']) ?></td><td><?= $j['apps'] ?></td>
<td><a class="btn ghost sm" href="applicants.php?job=<?= $j['id'] ?>">Applicants</a> <a class="btn ghost sm" href="post_job.php?id=<?= $j['id'] ?>">Edit</a>
<form method="post" class="inline" data-confirm="Delete this job and its applications?"><input type="hidden" name="id" value="<?= $j['id'] ?>"><button class="btn danger">Delete</button></form></td></tr><?php endforeach; ?></table></div>
<?php if (!$jobs) echo '<p class="mute" style="margin-top:18px">You have not posted any jobs yet.</p>'; include 'includes/footer.php'; ?>
