<?php /** Shared CTA band + footer. Expects $cfg and $logo in scope (set by header.php). */ ?>
</main>

<section class="cta-band section section--tight">
  <div class="container">
    <h2>Have a water or wastewater project?</h2>
    <p>Tell us about it and we'll get back to you within one business day.</p>
    <div class="hero-actions" style="justify-content:center;margin-top:22px">
      <a class="btn btn--primary" href="/contact.php">Request a Proposal</a>
      <a class="btn btn--ghost" href="tel:<?= $cfg['phone_href'] ?>">Call <?= $cfg['phone'] ?></a>
    </div>
  </div>
</section>

<footer class="site-footer">
  <div class="container">
    <div class="footer-grid">
      <div>
        <a class="brand brand--footer" href="/index.php">
          <img src="<?= htmlspecialchars($logo['dark']) ?>?v=<?= urlencode($cfg['asset_ver']) ?>"
               alt="<?= htmlspecialchars($cfg['legal_name']) ?>"
               width="<?= (int) $logo['w'] ?>" height="<?= (int) $logo['h'] ?>"
               loading="lazy" decoding="async">
        </a>
        <p style="margin-top:14px;max-width:34ch"><?= htmlspecialchars($cfg['tagline']) ?> serving the <?= htmlspecialchars($cfg['region']) ?>.</p>
        <div class="footer-badges">
          <?php foreach ($cfg['affiliations'] as $a): ?><span><?= htmlspecialchars($a) ?></span><?php endforeach; ?>
          <span><?= htmlspecialchars($cfg['pe_license']) ?></span>
        </div>
      </div>
      <div>
        <h4>Company</h4>
        <ul class="footer-nav">
          <li><a href="/services.php">Services</a></li>
          <li><a href="/projects.php">Projects</a></li>
          <li><a href="/about.php">About</a></li>
          <li><a href="/contact.php">Contact</a></li>
        </ul>
      </div>
      <div>
        <h4>Contact</h4>
        <ul class="footer-nav">
          <li><a href="tel:<?= $cfg['phone_href'] ?>"><?= htmlspecialchars($cfg['phone']) ?></a></li>
          <li><a href="mailto:<?= $cfg['email'] ?>"><?= htmlspecialchars($cfg['email']) ?></a></li>
          <li><?= htmlspecialchars($cfg['address']) ?></li>
          <li><?= htmlspecialchars($cfg['city_state']) ?></li>
          <li><?= htmlspecialchars($cfg['hours']) ?></li>
        </ul>
      </div>
    </div>
    <div class="footer-bottom">
      <span>&copy; <?= date('Y') ?> <?= htmlspecialchars($cfg['legal_name']) ?>. All rights reserved. <?= htmlspecialchars($cfg['pe_license']) ?>.</span>
      <span>Licensed in <?= htmlspecialchars($cfg['licensed_in']) ?></span>
    </div>
  </div>
</footer>

<script src="/assets/js/main.js"></script>
</body>
</html>
