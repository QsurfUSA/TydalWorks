<?php
/** One product's page: /products/<key>/ (rewritten here by .htaccess). */
declare(strict_types=1);
require dirname(__DIR__) . '/inc/site.php';
$key = (string)($_GET['p'] ?? '');
$all = products();
if (!isset($all[$key])) {
    http_response_code(404);
    page_start('Not found · TydalWorks', 'Page not found.');
    echo '<section class="band"><div class="wrap"><h1>Not found</h1><p><a href="/products/">See all products</a></p></div></section>';
    page_end();
    exit;
}
$p = $all[$key];
$c = company();
$host = $p['url'] ? (string)parse_url($p['url'], PHP_URL_HOST) : '';
page_start('TydalWorks ' . $p['name'] . ' · ' . $p['covers'], $p['about'], 'products', $key);
?>
<section class="product-hero">
  <div class="wrap">
    <img class="lockup" src="<?= e(logo($key, 'lockup-dark')) ?>" alt="TydalWorks <?= e($p['name']) ?>" height="72">
    <p class="covers"><?= e($p['covers']) ?></p>
    <p class="lead"><?= e($p['about']) ?></p>
    <div class="cta-row">
      <?php if ($p['url']): ?><a class="btn primary" href="<?= e($p['url']) ?>">Go to <?= e($host) ?></a><?php endif; ?>
      <?php if ($c['sales']): ?><a class="btn on-dark" href="mailto:<?= e($c['sales']) ?>?subject=<?= rawurlencode('TydalWorks ' . $p['name']) ?>">Talk to sales</a><?php endif; ?>
    </div>
  </div>
</section>

<section class="band">
  <div class="wrap marks">
    <figure><img src="<?= e(logo($key, 'ocean')) ?>" alt="" width="120" height="120"><figcaption>Mark</figcaption></figure>
    <figure class="dark"><img src="<?= e(logo($key, 'dark')) ?>" alt="" width="120" height="120"><figcaption>On dark</figcaption></figure>
    <figure><img src="<?= e(logo($key, 'app-icon')) ?>" alt="" width="120" height="120"><figcaption>App icon</figcaption></figure>
    <p class="small">Logo files: <a href="<?= e(logo($key, 'ocean')) ?>">mark</a> · <a href="<?= e(logo($key, 'dark')) ?>">mark on dark</a> · <a href="<?= e(logo($key, 'lockup-ocean')) ?>">lockup</a> · <a href="<?= e(logo($key, 'lockup-dark')) ?>">lockup on dark</a> · <a href="<?= e(logo($key, 'app-icon')) ?>">app icon</a> (SVG).</p>
  </div>
</section>

<section class="band alt">
  <div class="wrap">
    <h2>More from TydalWorks</h2>
    <div class="product-grid compact">
      <?php foreach ($all as $k => $o): if ($k === $key) continue; ?>
      <a class="product-card" href="/products/<?= e($k) ?>/">
        <img src="<?= e(logo($k, 'ocean')) ?>" alt="" width="40" height="40">
        <span class="pc-name"><?= e($o['name']) ?></span>
        <span class="pc-covers"><?= e($o['covers']) ?></span>
      </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php page_end();
