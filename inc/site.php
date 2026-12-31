<?php
// Shared helpers and the page header/footer for tydalworks.com.
// No config, keys or passwords belong in this repo: it is public.

$GLOBALS['TW_BASE']    = $GLOBALS['TW_BASE'] ?? '/';     // prefix for every site link (the preview build sets a relative one)
$GLOBALS['TW_PRETTY']  = $GLOBALS['TW_PRETTY'] ?? true;  // /products/desk/ (live) or products/desk/index.html (preview)
$GLOBALS['TW_PRODUCTS'] = require __DIR__ . '/products.php';
require_once __DIR__ . '/company.php';
require_once __DIR__ . '/consent.php';

const TW_SIGNIN  = 'https://desk.tydalworks.com/find';
const TW_TRIAL   = 'https://desk.tydalworks.com/signup';
const TW_PRICES  = 'https://desk.tydalworks.com/pricing';
const TW_TERMS   = 'https://desk.tydalworks.com/terms';
const TW_PRIVACY = 'https://desk.tydalworks.com/privacy';
const TW_FORM    = 'https://desk.tydalworks.com/contact';

// The site's pages: slug => [menu label, file]. Each is served at /<slug>/.
const TW_PAGES = [
    'products'  => ['Products', 'products.php'],
    'solutions' => ['Solutions', 'solutions.php'],
    'pricing'   => ['Pricing', 'pricing.php'],
    'security'  => ['Security', 'security.php'],
    'about'     => ['About', 'about.php'],
    'contact'   => ['Contact', 'contact.php'],
];

function e(string $s): string { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }

// Link to a file or page on this site, e.g. u('logos/master/TydalWorks-Master-ocean.svg').
function u(string $path = ''): string {
    $path = ltrim($path, '/');
    // Images, stylesheets and scripts get ?v=<file time>, so a changed logo reaches browsers and Cloudflare at once.
    if (preg_match('/\.(svg|png|ico|css|js)$/', $path)) {
        $f = dirname(__DIR__) . '/' . $path;
        if (is_file($f)) return $GLOBALS['TW_BASE'] . $path . '?v=' . filemtime($f);
    }
    return $GLOBALS['TW_BASE'] . $path;
}

// Stylesheets with ?v=<file time>, so browsers and Cloudflare fetch a changed file right after a deploy.
function asset(string $path): string { return u($path); }

function home_url(string $hash = ''): string { return ($GLOBALS['TW_PRETTY'] ? u('') : u('index.html')) . $hash; }
function page_url(string $slug, string $hash = ''): string {
    return ($GLOBALS['TW_PRETTY'] ? u("$slug/") : u("$slug/index.html")) . $hash;
}
function product_url(string $slug): string { return page_url("products/$slug"); }
function product_site(string $slug): string {
    $p = $GLOBALS['TW_PRODUCTS'][$slug];
    return $p['url'] ?? "https://$slug.tydalworks.com/";
}

// Logo files from the brand kit, kept where they are under logos/<slug>/.
function pfile(string $slug): string { return $slug === 'master' ? 'Master' : $GLOBALS['TW_PRODUCTS'][$slug]['name']; }
function mark(string $slug, string $variant = 'ocean'): string { return u("logos/$slug/TydalWorks-" . pfile($slug) . "-$variant.svg"); }
function lockup(string $slug, string $variant = 'ocean'): string { return u("logos/$slug/lockups/TydalWorks-" . pfile($slug) . "-lockup-$variant.svg"); }
// The kit's rule: below 32 px use the app icon, not the bare mark.
function app_icon(string $slug): string { return u("logos/$slug/TydalWorks-" . pfile($slug) . "-app-icon.svg"); }
function favicon(string $slug): string { return u("logos/$slug/TydalWorks-" . pfile($slug) . "-favicon.ico"); }

// "TydalWorks <Product>" in brand colors: "Tydal" ink, "Works" teal (Crest on dark), product name ink, never teal.
function pname(string $slug): string {
    return '<span class="pn"><b>Tydal</b><i>Works</i> <b>' . e($GLOBALS['TW_PRODUCTS'][$slug]['name']) . '</b></span>';
}
function wordmark(): string { return '<span class="wm"><b>Tydal</b><i>Works</i></span>'; }

function by_category(): array {
    $out = [];
    foreach (tw_categories() as $k => $c) $out[$k] = [];
    foreach ($GLOBALS['TW_PRODUCTS'] as $slug => $p) $out[$p['category']][] = $slug;
    return array_filter($out);
}

// TydalWorks Insights (website 9) on the live site only: never a preview, a local copy or a client workspace.
// data-mode="basic" counts page views with no cookie until the visitor chooses; assets/consent.js then sends
// allowAll (Accept) or stopAll (Reject, or a Global Privacy Control signal).
function tw_insights_on(): bool {
    if (PHP_SAPI === 'cli') return false;
    $host = strtolower(preg_replace('/:\d+$/', '', (string)($_SERVER['HTTP_HOST'] ?? '')));
    return $host === 'tydalworks.com' || $host === 'www.tydalworks.com';
}

function page_head(string $title, string $description, string $icon = 'master', string $active = '', string $path = ''): void {
    $c = tw_company(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title) ?></title>
<meta name="description" content="<?= e($description) ?>">
<link rel="canonical" href="https://tydalworks.com/<?= e($path) ?>">
<meta property="og:type" content="website">
<meta property="og:site_name" content="TydalWorks">
<meta property="og:title" content="<?= e($title) ?>">
<meta property="og:description" content="<?= e($description) ?>">
<meta property="og:url" content="https://tydalworks.com/<?= e($path) ?>">
<meta property="og:image" content="https://tydalworks.com/logos/<?= e($icon) ?>/PNG/TydalWorks-<?= e(pfile($icon)) ?>-app-icon-512.png">
<meta name="twitter:card" content="summary">
<meta name="theme-color" content="#0B2540">
<link rel="icon" href="<?= favicon($icon) ?>">
<link rel="apple-touch-icon" href="<?= u('logos/master/PNG/TydalWorks-Master-app-icon-256.png') ?>">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Space+Grotesk:wght@500;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= asset('brand/colors/tydalworks-colors.css') ?>">
<link rel="stylesheet" href="<?= asset('assets/site.css') ?>">
<?php if (tw_insights_on()): ?><script src="<?= asset('assets/insights-choice.js') ?>"></script>
<script async src="https://insights.tydalworks.com/insights.js" data-site="9" data-mode="basic"></script>
<?php endif; ?>
<script type="application/ld+json"><?= json_encode(['@context' => 'https://schema.org', '@type' => 'Organization', 'name' => $c['name'], 'url' => 'https://tydalworks.com/', 'logo' => 'https://tydalworks.com/logos/master/PNG/TydalWorks-Master-app-icon-512.png', 'email' => $c['sales']] + ($c['phone'] !== '' ? ['telephone' => $c['phone']] : []), JSON_UNESCAPED_SLASHES) ?></script>
</head>
<body>
<a class="skip" href="#main">Skip to content</a>
<header class="nav">
  <div class="wrap nav-in">
    <a class="brand" href="<?= home_url() ?>" aria-label="TydalWorks home">
      <img src="<?= mark('master') ?>" alt="" width="36" height="36"><?= wordmark() ?>
    </a>
    <nav class="links" aria-label="Main">
      <div class="menu">
        <a class="<?= $active === 'products' ? 'on' : '' ?>" href="<?= page_url('products') ?>" aria-haspopup="true">Products <span aria-hidden="true">▾</span></a>
        <div class="mega" role="menu">
          <?php foreach (by_category() as $cat => $slugs): ?>
            <div class="mega-col">
              <h5><?= e(tw_categories()[$cat][0]) ?></h5>
              <?php foreach ($slugs as $s): $p = $GLOBALS['TW_PRODUCTS'][$s]; ?>
                <a class="mega-item" role="menuitem" href="<?= product_url($s) ?>"><img src="<?= mark($s) ?>" alt="" width="32" height="32"><span><b><?= e($p['name']) ?></b><small><?= e($p['short']) ?></small></span></a>
              <?php endforeach; ?>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
      <?php foreach (['solutions', 'pricing', 'security', 'about', 'contact'] as $s): ?>
        <a class="<?= $active === $s ? 'on' : '' ?>" href="<?= page_url($s) ?>"><?= e(TW_PAGES[$s][0]) ?></a>
      <?php endforeach; ?>
    </nav>
    <div class="nav-right">
      <a class="signin" href="<?= TW_SIGNIN ?>">Sign in</a>
      <a class="btn btn-primary nav-cta" href="<?= TW_TRIAL ?>">Start free trial</a>
      <details class="mnav">
        <summary aria-label="Menu"><span></span><span></span><span></span></summary>
        <div class="mnav-panel">
          <a href="<?= page_url('products') ?>">All products</a>
          <div class="mnav-grid">
            <?php foreach ($GLOBALS['TW_PRODUCTS'] as $s => $p): ?><a href="<?= product_url($s) ?>"><img src="<?= app_icon($s) ?>" alt="" width="24" height="24"><?= e($p['name']) ?></a><?php endforeach; ?>
          </div>
          <?php foreach (['solutions', 'pricing', 'security', 'about', 'contact'] as $s): ?><a href="<?= page_url($s) ?>"><?= e(TW_PAGES[$s][0]) ?></a><?php endforeach; ?>
          <a href="<?= TW_SIGNIN ?>">Sign in</a>
          <a class="btn btn-primary" href="<?= TW_TRIAL ?>">Start free trial</a>
        </div>
      </details>
    </div>
  </div>
</header>
<main id="main">
<?php }

function page_foot(): void { $P = $GLOBALS['TW_PRODUCTS']; $c = tw_company(); ?>
</main>
<footer class="foot">
  <div class="wrap foot-in">
    <div class="foot-brand">
      <a class="brand brand-dark" href="<?= home_url() ?>" aria-label="TydalWorks home">
        <img src="<?= mark('master', 'dark') ?>" alt="" width="36" height="36"><?= wordmark() ?>
      </a>
      <p>IT software that keeps you ahead of the swell.</p>
      <a class="btn btn-crest" href="<?= TW_TRIAL ?>">Start free trial</a>
    </div>
    <?php foreach (by_category() as $cat => $slugs): if ($cat === 'platform') continue; ?>
    <div>
      <h4><?= e(tw_categories()[$cat][0]) ?></h4>
      <ul class="foot-list foot-products">
        <?php foreach ($slugs as $s): ?><li><a href="<?= product_url($s) ?>"><?= e($P[$s]['name']) ?></a></li><?php endforeach; ?>
        <?php if ($cat === 'service'): ?><li><a href="<?= product_url('hub') ?>">Hub</a></li><?php endif; ?>
      </ul>
    </div>
    <?php endforeach; ?>
    <div>
      <h4>Company</h4>
      <ul class="foot-list">
        <?php foreach (['solutions', 'pricing', 'security', 'about', 'contact'] as $s): ?><li><a href="<?= page_url($s) ?>"><?= e(TW_PAGES[$s][0]) ?></a></li><?php endforeach; ?>
      </ul>
    </div>
    <div>
      <h4>Contact</h4>
      <ul class="foot-list">
        <li><a href="mailto:<?= e($c['sales']) ?>"><?= e($c['sales']) ?></a></li>
        <li><a href="mailto:<?= e($c['support']) ?>"><?= e($c['support']) ?></a></li>
        <?php if ($c['phone'] !== ''): ?><li><a href="tel:<?= e(tw_tel($c['phone'])) ?>"><?= e($c['phone']) ?></a></li><?php endif; ?>
        <?php if ($c['address'] !== ''): ?><li class="muted"><?= e($c['address']) ?></li><?php endif; ?>
      </ul>
    </div>
  </div>
  <div class="wrap foot-base">
    <span>© <?= date('Y') ?> <?= e($c['name']) ?>. All rights reserved.</span>
    <span class="foot-legal"><a href="<?= TW_TERMS ?>">Terms of Service</a><a href="<?= TW_PRIVACY ?>">Privacy Policy</a><button type="button" data-cookie-settings>Cookie settings</button><a href="<?= TW_SIGNIN ?>">Sign in</a></span>
  </div>
</footer>
<?php cookie_notice(); ?>
<script src="<?= asset('assets/consent.js') ?>"></script>
</body>
</html>
<?php }

// Card for one product in a grid. The label under it is the product's category.
function product_card(string $slug): void { $p = $GLOBALS['TW_PRODUCTS'][$slug]; ?>
<a class="card" href="<?= product_url($slug) ?>">
  <img src="<?= mark($slug) ?>" alt="" width="56" height="56">
  <span class="card-name"><?= pname($slug) ?></span>
  <span class="card-short"><?= e($p['short']) ?></span>
  <?php if ($p['status'] === 'live'): ?><span class="card-more">Explore <?= e($p['name']) ?> <span aria-hidden="true">→</span></span><?php else: ?><span class="pill">Coming soon</span><?php endif; ?>
</a>
<?php }

// Closing call to action used on most pages.
// $title is HTML (so product names can use pname()); escape plain text before passing it.
function cta_band(string $title = 'Ready when you are', string $text = 'Start a free trial of TydalWorks Desk today, or talk to us about the rest of the suite.'): void { ?>
<section class="cta">
  <div class="wrap cta-in">
    <div><h2><?= $title ?></h2><p><?= e($text) ?></p></div>
    <div class="actions">
      <a class="btn btn-crest" href="<?= TW_TRIAL ?>">Start free trial</a>
      <a class="btn btn-ghost-dark" href="<?= page_url('contact') ?>">Talk to sales</a>
    </div>
  </div>
</section>
<?php }

function faq_list(array $faq): void { ?>
<div class="faq">
  <?php foreach ($faq as [$q, $a]): ?><details><summary><?= e($q) ?></summary><p><?= e($a) ?></p></details><?php endforeach; ?>
</div>
<?php }
