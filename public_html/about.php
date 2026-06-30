<?php
$page  = 'about';
$title = 'About — EDV Engineering | Lowcountry Civil Engineers';
$desc  = 'Meet the licensed civil engineer behind EDV Engineering and the firm\'s focus on '
       . 'water and wastewater infrastructure in the South Carolina Lowcountry.';
require __DIR__ . '/inc/icons.php';
require __DIR__ . '/inc/header.php';
?>

<section class="section section--tight section--gray">
  <div class="container center">
    <p class="eyebrow">About</p>
    <h1>Senior engineering, close to home</h1>
    <p class="lead">EDV Engineering was founded to give Lowcountry communities, utilities, and
       developers the senior-level water and wastewater expertise of a large firm — with the
       direct access and accountability of working with the principal.</p>
  </div>
</section>

<!-- OWNER BIO -->
<section class="section">
  <div class="container split">
    <div class="headshot"><span class="ph">[ owner headshot<br>— replace in /assets/img/owner.jpg ]</span></div>
    <div class="bio">
      <div class="name"><?= htmlspecialchars($cfg['owner']['name']) ?></div>
      <div class="role"><?= htmlspecialchars($cfg['owner']['title']) ?></div>
      <p style="color:var(--slate)"><?= htmlspecialchars($cfg['owner']['bio']) ?></p>
      <div class="footer-badges" style="margin-top:8px">
        <?php foreach ($cfg['affiliations'] as $a): ?><span style="border-color:var(--line);color:var(--navy)"><?= htmlspecialchars($a) ?></span><?php endforeach; ?>
        <span style="border-color:var(--line);color:var(--navy)"><?= htmlspecialchars($cfg['pe_license']) ?></span>
      </div>
    </div>
  </div>
</section>

<!-- CREDENTIALS -->
<section class="section section--gray">
  <div class="container">
    <div class="center" style="margin-bottom:40px">
      <p class="eyebrow">Credentials &amp; affiliations</p>
      <h2>The trust behind the stamp</h2>
    </div>
    <div class="grid grid--3">
      <div class="card">
        <div class="icon"><?= icon('shield', 26) ?></div>
        <h3>Licensed Professional Engineer</h3>
        <p style="color:var(--slate)"><?= htmlspecialchars($cfg['pe_license']) ?> — licensed to practice in <?= htmlspecialchars($cfg['licensed_in']) ?>.</p>
      </div>
      <div class="card">
        <div class="icon"><?= icon('award', 26) ?></div>
        <h3>Professional memberships</h3>
        <p style="color:var(--slate)">Active member of <?= htmlspecialchars(implode(', ', $cfg['affiliations'])) ?>.</p>
      </div>
      <div class="card">
        <div class="icon"><?= icon('map', 26) ?></div>
        <h3>Local focus</h3>
        <p style="color:var(--slate)">A decade of water &amp; wastewater work in the <?= htmlspecialchars($cfg['region']) ?>, with the agency relationships that move permits.</p>
      </div>
    </div>
  </div>
</section>

<?php require __DIR__ . '/inc/footer.php'; ?>
