<?php
$page  = 'projects';
$title = 'Projects — Water & Wastewater Infrastructure | EDV Engineering';
$desc  = 'Selected water and wastewater projects delivered across the South Carolina Lowcountry.';
require __DIR__ . '/inc/icons.php';
require __DIR__ . '/inc/header.php';
?>

<section class="section section--tight section--gray">
  <div class="container center">
    <p class="eyebrow">Projects</p>
    <h1>Infrastructure we've delivered</h1>
    <p class="lead">A look at recent water and wastewater work. Each project pairs a real challenge
       with the solution EDV engineered and the result the community got.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="grid grid--3">
      <?php foreach ($cfg['projects'] as $p): ?>
        <article class="card project">
          <div class="thumb">
            <span class="tag"><?= htmlspecialchars($p['type']) ?></span>
            <span class="ph">[ project photo ]</span>
          </div>
          <div class="body">
            <span class="meta"><?= htmlspecialchars($p['location']) ?></span>
            <h3 style="margin-top:6px"><?= htmlspecialchars($p['name']) ?></h3>
            <p><strong>Challenge:</strong> <?= htmlspecialchars($p['challenge']) ?></p>
            <p class="result"><strong>Result:</strong> <?= htmlspecialchars($p['result']) ?></p>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
    <div class="center" style="margin-top:48px">
      <p class="lead" style="margin-bottom:20px">Have a similar project in the Lowcountry?</p>
      <a class="btn btn--primary" href="/contact.php">Request a Proposal</a>
    </div>
  </div>
</section>

<?php require __DIR__ . '/inc/footer.php'; ?>
