<?php require 'config.php'; $title = 'Browse jobs';
$q = trim($_GET['q'] ?? ''); $loc = trim($_GET['location'] ?? ''); $type = $_GET['type'] ?? '';
if (isset($_GET['q'])) setcookie('last_q', $q, time() + 86400 * 30, '/'); // cookie: remembers last search
$like = "%$q%"; $ll = "%$loc%";
$s = q("SELECT * FROM jobs WHERE (title LIKE ? OR company LIKE ? OR description LIKE ?) AND location LIKE ? AND (?='' OR type=?) ORDER BY id DESC", 'ssssss', $like, $like, $like, $ll, $type, $type);
$list = rows($s); include 'includes/header.php'; ?>
<h2>Browse jobs</h2>
<form class="filters" method="get">
  <input name="q" placeholder="Keyword" value="<?= e($q) ?>"><input name="location" placeholder="City" value="<?= e($loc) ?>">
  <select name="type"><option value="">All types</option>
  <?php foreach (['Full-time','Part-time','Internship','Remote','Contract'] as $t) echo "<option ".($type==$t?'selected':'').">$t</option>"; ?></select>
  <button class="btn">Search</button>
</form>
<p class="mute" style="margin-bottom:18px"><?= count($list) ?> result(s)</p>
<div class="grid"><?php foreach ($list as $j) include 'includes/card.php'; ?></div>
<?php if (!$list) echo '<p class="mute">No jobs match your search. Try a broader keyword or clear the filters.</p>'; include 'includes/footer.php'; ?>
