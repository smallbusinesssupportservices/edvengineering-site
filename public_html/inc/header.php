<?php
/** Shared <head> + sticky header. Pages set $page (slug), $title, $desc before including. */
$cfg = require __DIR__ . '/config.php';
require_once __DIR__ . '/logo.php';
$logo = edv_active_logo($cfg);   // must run before any output — it sets a cookie
$page = $page ?? '';
$title = $title ?? ($cfg['firm'] . ' — ' . $cfg['tagline']);
$desc  = $desc ?? 'Water and wastewater civil engineering for the ' . $cfg['region']
       . '. Permitting, design, and construction administration from a licensed PE.';
$nav = [
    'index'    => ['Home', '/index.php'],
    'services' => ['Services', '/services.php'],
    'projects' => ['Projects', '/projects.php'],
    'about'    => ['About', '/about.php'],
    'contact'  => ['Contact', '/contact.php'],
];
?>
<!doctype html>
<html lang="en" class="logo-<?= htmlspecialchars($logo['key']) ?>">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars($title) ?></title>
  <meta name="description" content="<?= htmlspecialchars($desc) ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="/assets/css/style.css?v=<?= urlencode($cfg['asset_ver']) ?>">
</head>
<body>
<header class="site-header" id="siteHeader">
  <div class="container header-inner">
    <div class="brand-lockup">
      <a class="brand" href="/index.php">
        <img src="<?= htmlspecialchars($logo['light']) ?>?v=<?= urlencode($cfg['asset_ver']) ?>"
             alt="<?= htmlspecialchars($cfg['legal_name']) ?>"
             width="<?= (int) $logo['w'] ?>" height="<?= (int) $logo['h'] ?>"
             decoding="async" fetchpriority="high">
      </a>
      <span class="brand-tag">Civil &middot; SC</span>
    </div>
    <nav class="nav" id="nav">
      <?php foreach ($nav as $slug => [$label, $href]): ?>
        <a href="<?= $href ?>" class="<?= $page === $slug ? 'active' : '' ?>"><?= $label ?></a>
      <?php endforeach; ?>
    </nav>
    <div class="header-cta">
      <a class="tel" href="tel:<?= $cfg['phone_href'] ?>"><?= $cfg['phone'] ?></a>
      <a class="btn btn--primary" href="/contact.php" aria-label="Request a Proposal">
        <span class="label-full">Request a Proposal</span><span class="label-compact">Proposal</span>
      </a>
      <button class="nav-toggle" id="navToggle" aria-label="Menu" aria-expanded="false">
        <span></span><span></span><span></span>
      </button>
    </div>
  </div>
</header>
<main>
