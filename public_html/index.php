<?php
$page  = 'index';
$title = 'EDV Engineering — Water & Wastewater Civil Engineering | SC Lowcountry';
$desc  = 'Licensed civil engineers designing, permitting, and delivering water and wastewater '
       . 'infrastructure across the South Carolina Lowcountry. Request a proposal today.';
require __DIR__ . '/inc/icons.php';
require __DIR__ . '/inc/header.php';
$svc_icons = ['permitting' => 'permitting', 'design' => 'design', 'construction' => 'construction'];
?>

<!-- HERO -->
<section class="hero">
  <div class="container">
    <div class="hero-inner">
      <p class="eyebrow">Serving the <?= htmlspecialchars($cfg['region']) ?></p>
      <h1>Water &amp; wastewater engineering for the South Carolina Lowcountry.</h1>
      <p>For over a decade, EDV Engineering has designed, permitted, and delivered water and
         wastewater systems for Lowcountry communities, utilities, and developers — from pipelines
         and pump stations to treatment plants.</p>
      <div class="hero-actions">
        <a class="btn btn--primary" href="/contact.php">Request a Proposal</a>
        <a class="btn btn--ghost" href="tel:<?= $cfg['phone_href'] ?>"><?= icon('phone', 18) ?> Call <?= $cfg['phone'] ?></a>
      </div>
    </div>
  </div>
</section>

<!-- TRUST STRIP -->
<div class="trust-strip">
  <div class="container">
    <span class="item"><?= icon('shield', 18) ?> <?= htmlspecialchars($cfg['pe_license']) ?></span>
    <span class="item"><?= icon('clock', 18) ?> <?= htmlspecialchars($cfg['years']) ?> years in practice</span>
    <span class="item"><?= icon('award', 18) ?> <?= htmlspecialchars(implode(' · ', $cfg['affiliations'])) ?></span>
    <span class="item"><?= icon('pin', 18) ?> <?= htmlspecialchars($cfg['region']) ?></span>
  </div>
</div>

<!-- SERVICES -->
<section class="section" id="services">
  <div class="container">
    <div class="center" style="margin-bottom:48px">
      <p class="eyebrow">What we do</p>
      <h2>Full-cycle water &amp; wastewater engineering</h2>
      <p class="lead">From the first agency conversation to final inspection — one senior team, accountable end to end.</p>
    </div>
    <div class="grid grid--3">
      <?php foreach ($cfg['services'] as $s): ?>
        <div class="card">
          <div class="icon"><?= icon($svc_icons[$s['slug']] ?? 'design', 26) ?></div>
          <h3><?= htmlspecialchars($s['title']) ?></h3>
          <p style="color:var(--slate)"><?= htmlspecialchars($s['lead']) ?></p>
          <ul>
            <?php foreach ($s['scope'] as $line): ?><li><?= htmlspecialchars($line) ?></li><?php endforeach; ?>
          </ul>
          <a class="card-link" href="/services.php#<?= $s['slug'] ?>">Learn more →</a>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- PROJECTS -->
<section class="section section--gray" id="projects">
  <div class="container">
    <div class="center" style="margin-bottom:48px">
      <p class="eyebrow">Proof of work</p>
      <h2>Recent projects</h2>
      <p class="lead">Real infrastructure, delivered for Lowcountry communities and utilities.</p>
    </div>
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
            <p><?= htmlspecialchars($p['challenge']) ?></p>
            <p class="result"><?= htmlspecialchars($p['result']) ?></p>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
    <div class="center" style="margin-top:36px"><a class="btn btn--outline" href="/projects.php">View all projects</a></div>
  </div>
</section>

<!-- STATS -->
<section class="section section--navy section--tight">
  <div class="container">
    <div class="stats">
      <?php foreach ($cfg['stats'] as $st): ?>
        <div><div class="n"><?= htmlspecialchars($st['n']) ?></div><div class="l"><?= htmlspecialchars($st['label']) ?></div></div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- TESTIMONIAL -->
<section class="section">
  <div class="container quote">
    <blockquote><?= htmlspecialchars($cfg['testimonial']['quote']) ?></blockquote>
    <cite>— <?= htmlspecialchars($cfg['testimonial']['cite']) ?></cite>
  </div>
</section>

<!-- OWNER TEASER -->
<section class="section section--gray">
  <div class="container split">
    <div class="headshot"><span class="ph">[ owner headshot<br>— replace in /assets/img/owner.jpg ]</span></div>
    <div class="bio">
      <p class="eyebrow">Who you'll work with</p>
      <div class="name"><?= htmlspecialchars($cfg['owner']['name']) ?></div>
      <div class="role"><?= htmlspecialchars($cfg['owner']['title']) ?></div>
      <p style="color:var(--slate)">EDV Engineering was founded to bring senior-level water and
         wastewater engineering directly to Lowcountry communities — no layers, no handoffs, just
         a licensed PE accountable for your project from concept to construction.</p>
      <a class="btn btn--outline" href="/about.php">Meet the team</a>
    </div>
  </div>
</section>

<?php require __DIR__ . '/inc/footer.php'; ?>
