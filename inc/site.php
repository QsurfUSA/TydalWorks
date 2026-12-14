<?php
// Shared helpers and the page header/footer for tydalworks.com.
// No config, keys or passwords belong in this repo: it is public.

$GLOBALS['TW_BASE']    = $GLOBALS['TW_BASE'] ?? '/';     // prefix for every site link (the preview build sets a relative one)
$GLOBALS['TW_PRETTY']  = $GLOBALS['TW_PRETTY'] ?? true;  // /products/desk/ (live) or products/desk/index.html (preview)
$GLOBALS['TW_PRODUCTS'] = require __DIR__ . '/products.php';
require_once __DIR__ . '/company.php';

function e(string $s): string { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }

// Link to a file or page on this site, e.g. u('logos/master/TydalWorks-Master-ocean.svg').
function u(string $path = ''): string { return $GLOBALS['TW_BASE'] . ltrim($path, '/'); }

function home_url(): string { return $GLOBALS['TW_PRETTY'] ? u('') : u('index.html'); }

function product_url(string $slug): string {
    return $GLOBALS['TW_PRETTY'] ? u("products/$slug/") : u("products/$slug/index.html");
}

// Logo files from the brand kit, kept where they are under logos/<slug>/.
function mark(string $slug, string $variant = 'ocean'): string {
    $n = $slug === 'master' ? 'Master' : $GLOBALS['TW_PRODUCTS'][$slug]['name'];
    return u("logos/$slug/TydalWorks-$n-$variant.svg");
}
function lockup(string $slug, string $variant = 'ocean'): string {
    $n = $GLOBALS['TW_PRODUCTS'][$slug]['name'];
    return u("logos/$slug/lockups/TydalWorks-$n-lockup-$variant.svg");
}
function favicon(string $slug): string {
    $n = $slug === 'master' ? 'Master' : $GLOBALS['TW_PRODUCTS'][$slug]['name'];
    return u("logos/$slug/TydalWorks-$n-favicon.ico");
}

const TW_SIGNIN = 'https://desk.tydalworks.com/find';

function page_head(string $title, string $description, string $icon = 'master'): void { ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title) ?></title>
<meta name="description" content="<?= e($description) ?>">
<meta property="og:title" content="<?= e($title) ?>">
<meta property="og:description" content="<?= e($description) ?>">
<meta property="og:image" content="https://tydalworks.com/logos/master/PNG/TydalWorks-Master-app-icon-512.png">
<meta name="theme-color" content="#0B2540">
<link rel="icon" href="<?= favicon($icon) ?>">
<link rel="apple-touch-icon" href="<?= u('logos/master/PNG/TydalWorks-Master-app-icon-256.png') ?>">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Space+Grotesk:wght@500;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= u('brand/colors/tydalworks-colors.css') ?>">
<link rel="stylesheet" href="<?= u('assets/site.css') ?>">
</head>
<body>
<header class="nav">
  <div class="wrap nav-in">
    <a class="brand" href="<?= home_url() ?>" aria-label="TydalWorks home">
      <img src="<?= mark('master') ?>" alt="" width="36" height="36">
      <span class="wm"><b>Tydal</b><i>Works</i></span>
    </a>
    <nav class="links" aria-label="Main">
      <a href="<?= home_url() ?>#products">Products</a>
      <a href="<?= home_url() ?>#why">Why TydalWorks</a>
      <a href="<?= home_url() ?>#contact">Contact</a>
      <a href="<?= TW_SIGNIN ?>">Sign in</a>
    </nav>
    <a class="btn btn-primary nav-cta" href="https://desk.tydalworks.com/signup">Start free trial</a>
  </div>
</header>
<main>
<?php }

function page_foot(): void { $P = $GLOBALS['TW_PRODUCTS']; $c = tw_company(); ?>
</main>
<footer class="foot" id="contact">
  <div class="wrap foot-in">
    <div class="foot-brand">
      <a class="brand brand-dark" href="<?= home_url() ?>" aria-label="TydalWorks home">
        <img src="<?= mark('master', 'dark') ?>" alt="" width="36" height="36">
        <span class="wm"><b>Tydal</b><i>Works</i></span>
      </a>
      <p>IT software that keeps you ahead of the swell.</p>
    </div>
    <div>
      <h4>Products</h4>
      <ul class="foot-list foot-products">
        <?php foreach ($P as $slug => $p): ?><li><a href="<?= product_url($slug) ?>"><?= e($p['name']) ?></a></li><?php endforeach; ?>
      </ul>
    </div>
    <div>
      <h4>Contact</h4>
      <ul class="foot-list foot-list-1">
        <li>Sales: <a href="mailto:<?= e($c['sales']) ?>"><?= e($c['sales']) ?></a></li>
        <li>Support: <a href="mailto:<?= e($c['support']) ?>"><?= e($c['support']) ?></a></li>
        <?php if ($c['phone'] !== ''): ?><li>Phone: <a href="tel:<?= e(tw_tel($c['phone'])) ?>"><?= e($c['phone']) ?></a></li><?php endif; ?>
        <?php if ($c['address'] !== ''): ?><li class="muted"><?= e($c['address']) ?></li><?php endif; ?>
        <li><a href="<?= TW_SIGNIN ?>">Sign in to your workspace</a></li>
      </ul>
    </div>
  </div>
  <div class="wrap foot-base">© <?= date('Y') ?> <?= e($c['name']) ?>. All rights reserved.</div>
</footer>
</body>
</html>
<?php }

// "TydalWorks <Product>" in brand colors: "Tydal" ink, "Works" teal (Crest on dark), product name ink, never teal.
function pname(string $slug): string {
    return '<span class="pn"><b>Tydal</b><i>Works</i> <b>' . e($GLOBALS['TW_PRODUCTS'][$slug]['name']) . '</b></span>';
}

// Card for one product in a grid.
function product_card(string $slug): void { $p = $GLOBALS['TW_PRODUCTS'][$slug]; ?>
<a class="card" href="<?= product_url($slug) ?>">
  <img src="<?= mark($slug) ?>" alt="" width="56" height="56">
  <span class="card-name"><?= pname($slug) ?></span>
  <span class="card-short"><?= e($p['short']) ?></span>
  <?php if ($p['status'] === 'live'): ?><span class="pill pill-live">Available now</span><?php else: ?><span class="pill">Coming soon</span><?php endif; ?>
</a>
<?php }
