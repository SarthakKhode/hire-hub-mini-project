<?php require 'config.php'; $id = (int)($_GET['id'] ?? 0);
$j = row(q("SELECT * FROM jobs WHERE id=?", 'i', $id)); if (!$j) go('jobs.php');
$u = $_SESSION['u'] ?? null; $applied = $u ? row(q("SELECT id FROM applications WHERE job_id=? AND seeker_id=?", 'ii', $id, $u['id'])) : null;
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  need('seeker'); $file = '';
  if (!$applied && isset($_FILES['resume']) && $_FILES['resume']['error'] == 0) {   // file handling: resume upload
    $ext = strtolower(pathinfo($_FILES['resume']['name'], PATHINFO_EXTENSION));
    if (in_array($ext, ['pdf','doc','docx']) && $_FILES['resume']['size'] <= 2097152) {
      $file = 'cv_' . $u['id'] . '_' . time() . '.' . $ext; move_uploaded_file($_FILES['resume']['tmp_name'], "uploads/$file");
    }
  }
  if (!$applied) { q("INSERT INTO applications(job_id,seeker_id,note,resume) VALUES(?,?,?,?)", 'iiss', $id, $u['id'], trim($_POST['note']), $file); flash('Application sent.'); }
  go("job.php?id=$id");
}
$title = $j['title']; include 'includes/header.php'; ?>
<div class="cols">
  <div><span class="tag"><?= e($j['type']) ?></span><h1 style="font-size:3.2rem;margin:14px 0"><?= e($j['title']) ?></h1>
    <p class="mute"><?= e($j['company']) ?> &middot; <?= e($j['location']) ?></p>
    <p style="color:var(--gold);font-weight:600;margin:10px 0 24px"><?= e($j['salary']) ?></p>
    <p><?= nl2br(e($j['description'])) ?></p></div>
  <div class="panel" style="margin:0"><h2>Apply</h2>
    <?php if (!$u): ?><p class="mute">Log in as a job seeker to apply.</p><a class="btn" href="login.php">Log in</a>
    <?php elseif ($u['role'] != 'seeker'): ?><p class="mute">Employer accounts cannot apply to jobs.</p>
    <?php elseif ($applied): ?><p class="status" style="display:block;text-align:center">You have already applied for this role.</p>
    <?php else: ?><form method="post" enctype="multipart/form-data">
      <label>Short note</label><textarea name="note" placeholder="Why are you a good fit?"></textarea>
      <label>Résumé (PDF/DOC, max 2 MB)</label><input type="file" name="resume" accept=".pdf,.doc,.docx" required>
      <button class="btn">Submit application</button></form><?php endif; ?></div>
</div>
<?php include 'includes/footer.php'; ?>
