<?php
/** Shared <head> + sticky header. Pages set $page (slug), $title, $desc before including. */
$cfg = require __DIR__ . '/config.php';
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
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars($title) ?></title>
  <meta name="description" content="<?= htmlspecialchars($desc) ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>
<header class="site-header" id="siteHeader">
  <div class="container header-inner">
    <a class="brand" href="/index.php">EDV<span>.</span> Engineering <small>Civil · SC</small></a>
    <nav class="nav" id="nav">
      <?php foreach ($nav as $slug => [$label, $href]): ?>
        <a href="<?= $href ?>" class="<?= $page === $slug ? 'active' : '' ?>"><?= $label ?></a>
      <?php endforeach; ?>
    </nav>
    <div class="header-cta">
      <a class="tel" href="tel:<?= $cfg['phone_href'] ?>"><?= $cfg['phone'] ?></a>
      <a class="btn btn--primary" href="/contact.php">Request a Proposal</a>
      <button class="nav-toggle" id="navToggle" aria-label="Menu" aria-expanded="false">
        <span></span><span></span><span></span>
      </button>
    </div>
  </div>
</header>
<main>
