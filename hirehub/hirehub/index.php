<?php require 'config.php'; $title = 'Home'; include 'includes/header.php';
$n = fn($t) => $db->query("SELECT COUNT(*) c FROM $t")->fetch_assoc()['c'];
$latest = $db->query("SELECT * FROM jobs ORDER BY created_at DESC, id DESC LIMIT 6")->fetch_all(MYSQLI_ASSOC); ?>
<section class="hero">
  <h1>Careers worth<br><em>the climb.</em></h1>
  <p>HireHub connects ambitious professionals with employers who value them. Search openings, apply in minutes and track every application in one place.</p>
  <form class="search" action="jobs.php">
    <input name="q" placeholder="Job title or keyword" value="<?= e($_COOKIE['last_q'] ?? '') ?>">
    <input name="location" placeholder="City">
    <button class="btn">Find jobs</button>
  </form>
</section>
<div class="stats">
  <div><b><?= $n('jobs') ?></b><span>Open positions</span></div>
  <div><b><?= $n('users') ?></b><span>Members</span></div>
  <div><b><?= $n('applications') ?></b><span>Applications sent</span></div>
</div>
<div class="sec-head"><h2>Latest openings</h2><a class="btn ghost sm" href="jobs.php">View all jobs</a></div>
<div class="grid"><?php foreach ($latest as $j) include 'includes/card.php'; ?></div>
<?php include 'includes/footer.php'; ?>
