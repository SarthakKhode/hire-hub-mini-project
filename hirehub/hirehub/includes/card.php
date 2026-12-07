<a class="job" href="job.php?id=<?= $j['id'] ?>">
  <h3><?= e($j['title']) ?></h3><small><?= e($j['company']) ?> &middot; <?= e($j['location']) ?></small>
  <div><span class="tag"><?= e($j['type']) ?></span></div>
  <p class="mute"><?= e(mb_strimwidth($j['description'], 0, 90, '...')) ?></p>
  <span class="sal"><?= e($j['salary']) ?></span>
</a>
