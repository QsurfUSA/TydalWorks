<?php
/** Page shell. page_start($title, $description, $active) … page_end(). */
function page_start(string $title, string $description, string $active = ''): void
{
    send_headers();
    $full = $title === '' ? 'TydalWorks: IT tools that work together' : $title . ' · TydalWorks';
    ?><!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($full) ?></title>
<meta name="description" content="<?= e($description) ?>">
<meta property="og:title" content="<?= e($full) ?>">
<meta property="og:description" content="<?= e($description) ?>">
<meta property="og:image" content="https://tydalworks.com/logos/master/PNG/TydalWorks-Master-app-icon-512.png">
<meta name="theme-color" content="#0B2540">
<link rel="icon" href="<?= e(asset('logos/master/TydalWorks-Master-favicon.ico')) ?>" sizes="any">
<link rel="icon" href="<?= e(asset('logos/master/TydalWorks-Master-app-icon.svg')) ?>" type="image/svg+xml">
<link rel="apple-touch-icon" href="<?= e(asset('logos/master/PNG/TydalWorks-Master-app-icon-256.png')) ?>">
<link rel="stylesheet" href="<?= e(asset('brand/colors/tydalworks-colors.css')) ?>">
<link rel="stylesheet" href="<?= e(asset('assets/site.css')) ?>">
</head>
<body>
<a class="skip" href="#main">Skip to content</a>
<header class="top">
  <div class="wrap top-in">
    <a class="brand" href="/" aria-label="TydalWorks home">
      <img src="<?= e(asset('logos/master/TydalWorks-Master-ocean.svg')) ?>" alt="" width="36" height="36">
      <span class="word"><span class="tydal">Tydal</span><span class="works">Works</span></span>
    </a>
    <nav class="nav" aria-label="Main">
      <a href="/#products"<?= $active === 'products' ? ' aria-current="page"' : '' ?>>Products</a>
      <a href="<?= e(DESK_URL) ?>/pricing">Pricing</a>
      <a href="<?= e(DESK_URL) ?>/contact">Contact</a>
      <a class="btn ghost sm" href="<?= e(DESK_URL) ?>/find">Sign in</a>
      <a class="btn pri sm" href="<?= e(DESK_URL) ?>/signup">Start free trial</a>
    </nav>
  </div>
</header>
<main id="main">
<?php
}

function page_end(): void
{
    $c = company();
    ?>
</main>
<footer class="foot">
  <div class="wrap foot-in">
    <div class="foot-brand">
      <img src="<?= e(asset('logos/master/TydalWorks-Master-dark.svg')) ?>" alt="" width="40" height="40">
      <p class="word on-dark"><span class="tydal">Tydal</span><span class="works">Works</span></p>
      <p class="muted">IT tools that work together.</p>
    </div>
    <nav class="foot-col" aria-label="Products">
      <h2>Products</h2>
      <?php foreach (PRODUCTS as $slug => $p): if ($p['status'] !== 'live') continue; ?>
      <a href="/products/<?= e($slug) ?>">TydalWorks <?= e($p['name']) ?></a>
      <?php endforeach; ?>
      <a href="/#products">Coming soon</a>
    </nav>
    <nav class="foot-col" aria-label="Company">
      <h2>Company</h2>
      <a href="<?= e(DESK_URL) ?>/pricing">Pricing</a>
      <a href="<?= e(DESK_URL) ?>/contact">Contact</a>
      <a href="<?= e(DESK_URL) ?>/terms">Terms of Service</a>
      <a href="<?= e(DESK_URL) ?>/privacy">Privacy Policy</a>
    </nav>
    <div class="foot-col">
      <h2>Talk to us</h2>
      <p>Sales: <?= mailto($c['sales_email']) ?></p>
      <p>Support: <?= mailto($c['support_email']) ?></p>
      <?php if ($c['phone'] !== ''): ?><p><?= tel($c['phone']) ?></p><?php endif; ?>
    </div>
  </div>
  <div class="wrap legal">
    <p>© <?= date('Y') ?> <?= e($c['name']) ?><?php if ($c['address'] !== ''): ?> · <?= e($c['address']) ?><?php endif; ?></p>
  </div>
</footer>
</body>
</html>
<?php
}
