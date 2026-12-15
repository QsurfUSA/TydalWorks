<?php
// One page per product: /products/<slug>/ is rewritten here by .htaccess.
require_once __DIR__ . '/inc/site.php';
$P = $GLOBALS['TW_PRODUCTS'];
$slug = $GLOBALS['TW_SLUG'] ?? strtolower((string)($_GET['p'] ?? ''));
if (!isset($P[$slug])) { http_response_code(404); require __DIR__ . '/404.php'; exit; }
$p = $P[$slug];
$live = $p['status'] === 'live';
$site = product_site($slug);
$sales = tw_company()['sales'];
$cat = tw_categories()[$p['category']][0];

page_head("TydalWorks {$p['name']}: {$p['short']}", $p['lead'], $slug, 'products', "products/$slug/");
?>
<section class="phero">
  <div class="wrap phero-in">
    <div>
      <nav class="crumbs" aria-label="Breadcrumb"><a href="<?= page_url('products') ?>">Products</a><span>/</span><a href="<?= page_url('products', '#' . $p['category']) ?>"><?= e($cat) ?></a></nav>
      <img class="phero-lockup" src="<?= lockup($slug) ?>" alt="TydalWorks <?= e($p['name']) ?>">
      <h1 class="phero-tag"><?= e($p['tagline']) ?></h1>
      <p class="lead"><?= e($p['lead']) ?></p>
      <div class="actions">
        <?php if ($live && !empty($p['signup'])): ?>
          <a class="btn btn-primary btn-lg" href="<?= e($p['signup']) ?>">Start free trial</a>
          <?php if (!empty($p['signin'])): ?><a class="btn btn-ghost btn-lg" href="<?= e($p['signin']) ?>">Sign in</a><?php endif; ?>
        <?php elseif ($live): ?>
          <a class="btn btn-primary btn-lg" href="<?= e($site) ?>">Get started with <?= e($p['name']) ?></a>
          <a class="btn btn-ghost btn-lg" href="mailto:<?= e($sales) ?>?subject=<?= rawurlencode('TydalWorks ' . $p['name'] . ' demo') ?>">Book a demo</a>
        <?php else: ?>
          <span class="pill pill-lg">Coming soon</span>
          <a class="btn btn-ghost btn-lg" href="mailto:<?= e($sales) ?>?subject=<?= rawurlencode('TydalWorks ' . $p['name']) ?>">Ask about early access</a>
        <?php endif; ?>
      </div>
      <?php if (!empty($p['store'])): ?><p class="muted small">In app stores as "<?= e($p['store']) ?>"</p><?php endif; ?>
    </div>
    <div class="ptile" aria-hidden="true">
      <?php if (!empty($p['anim'])): ?>
      <img class="ptile-anim" src="<?= u($p['anim']) ?>" alt="" width="132" height="132">
      <?php else: ?>
      <img class="ptile-icon" src="<?= u("logos/$slug/TydalWorks-{$p['name']}-app-icon.svg") ?>" alt="">
      <?php endif; ?>
      <ul>
        <?php foreach (array_slice($p['features'], 0, 3) as [$h]): ?><li><?= e($h) ?></li><?php endforeach; ?>
      </ul>
      <img class="ptile-lockup" src="<?= lockup($slug, 'dark') ?>" alt="">
    </div>
  </div>
</section>

<section class="section">
  <div class="wrap">
    <div class="head"><p class="eyebrow">Features</p><h2>What <?= pname($slug) ?> does</h2></div>
    <div class="features">
      <?php foreach ($p['features'] as $i => [$h, $t]): ?>
        <div class="feature"><span class="fnum" aria-hidden="true"><img src="<?= app_icon($slug) ?>" alt="" width="28" height="28"></span><h3><?= e($h) ?></h3><p><?= e($t) ?></p></div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section section-navy">
  <div class="wrap">
    <div class="head"><p class="eyebrow eyebrow-dark">Better together</p><h2><?= pname($slug) ?> works with</h2></div>
    <div class="pairs">
      <?php foreach ($p['pairs'] as $s): ?>
        <a class="pair" href="<?= product_url($s) ?>"><img src="<?= u("logos/$s/TydalWorks-{$P[$s]['name']}-app-icon.svg") ?>" alt="" width="56" height="56"><b><?= pname($s) ?></b><span><?= e($P[$s]['short']) ?></span></a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section section-foam">
  <div class="wrap faq-wrap">
    <div><p class="eyebrow">Questions</p><h2>About <?= pname($slug) ?></h2><p class="sub">Something else? <a href="<?= page_url('contact') ?>">Ask us</a>.</p></div>
    <?php faq_list(array_merge($p['faq'], [['How is it priced?', 'Per technician, with optional add-ons. See the pricing page for current plans, or talk to sales about bundles.']])); ?>
  </div>
</section>

<section class="section">
  <div class="wrap">
    <div class="head"><h2>More from <?= wordmark() ?></h2></div>
    <div class="grid">
      <?php foreach (array_keys($P) as $s) if ($s !== $slug && !in_array($s, $p['pairs'], true)) product_card($s); ?>
    </div>
  </div>
</section>
<?php
if ($live && !empty($p['signup'])) cta_band('Try ' . pname($slug) . ' free', 'Every feature is unlocked during the trial, so you can set up a real workspace first.');
else cta_band('See ' . pname($slug) . ' in action', 'Book a walkthrough with our team, or start with a free Desk trial today.');
page_foot();
