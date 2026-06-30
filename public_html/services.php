<?php
$page  = 'services';
$title = 'Services — Permitting, Design & Construction Administration | EDV Engineering';
$desc  = 'Water and wastewater permitting, design, and construction administration for the '
       . 'South Carolina Lowcountry.';
require __DIR__ . '/inc/icons.php';
require __DIR__ . '/inc/header.php';
$svc_icons = ['permitting' => 'permitting', 'design' => 'design', 'construction' => 'construction'];
?>

<section class="section section--tight section--gray">
  <div class="container center">
    <p class="eyebrow">Services</p>
    <h1>Water &amp; wastewater, end to end</h1>
    <p class="lead">One senior team handling permitting, design, and construction administration —
       so your project moves without the gaps that come from juggling vendors.</p>
  </div>
</section>

<?php foreach ($cfg['services'] as $i => $s): ?>
<section class="section <?= $i % 2 ? 'section--gray' : '' ?>" id="<?= $s['slug'] ?>">
  <div class="container split">
    <?php if ($i % 2): ?>
      <div class="bio">
        <div class="icon" style="width:56px;height:56px;border-radius:12px;display:grid;place-items:center;background:rgba(232,115,42,.12);color:var(--accent);margin-bottom:18px"><?= icon($svc_icons[$s['slug']], 28) ?></div>
        <h2><?= htmlspecialchars($s['title']) ?></h2>
        <p class="lead" style="margin-bottom:18px"><?= htmlspecialchars($s['lead']) ?></p>
        <ul class="contact-list">
          <?php foreach ($s['scope'] as $line): ?><li><?= icon('check', 20) ?><span><?= htmlspecialchars($line) ?></span></li><?php endforeach; ?>
        </ul>
        <a class="btn btn--primary" href="/contact.php" style="margin-top:24px">Request a <?= htmlspecialchars($s['title']) ?> Proposal</a>
      </div>
      <div class="headshot" style="aspect-ratio:4/3"><span class="ph">[ <?= htmlspecialchars($s['title']) ?> project photo ]</span></div>
    <?php else: ?>
      <div class="headshot" style="aspect-ratio:4/3"><span class="ph">[ <?= htmlspecialchars($s['title']) ?> project photo ]</span></div>
      <div class="bio">
        <div class="icon" style="width:56px;height:56px;border-radius:12px;display:grid;place-items:center;background:rgba(232,115,42,.12);color:var(--accent);margin-bottom:18px"><?= icon($svc_icons[$s['slug']], 28) ?></div>
        <h2><?= htmlspecialchars($s['title']) ?></h2>
        <p class="lead" style="margin-bottom:18px"><?= htmlspecialchars($s['lead']) ?></p>
        <ul class="contact-list">
          <?php foreach ($s['scope'] as $line): ?><li><?= icon('check', 20) ?><span><?= htmlspecialchars($line) ?></span></li><?php endforeach; ?>
        </ul>
        <a class="btn btn--primary" href="/contact.php" style="margin-top:24px">Request a <?= htmlspecialchars($s['title']) ?> Proposal</a>
      </div>
    <?php endif; ?>
  </div>
</section>
<?php endforeach; ?>

<?php require __DIR__ . '/inc/footer.php'; ?>
