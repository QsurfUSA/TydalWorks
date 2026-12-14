<?php
// One page per product: /products/<slug>/ is rewritten here by .htaccess.
require_once __DIR__ . '/inc/site.php';
$P = $GLOBALS['TW_PRODUCTS'];
$slug = $GLOBALS['TW_SLUG'] ?? strtolower((string)($_GET['p'] ?? ''));
if (!isset($P[$slug])) { http_response_code(404); require __DIR__ . '/404.php'; exit; }
$p = $P[$slug];
$live = $p['status'] === 'live';
$url  = $p['url'] ?? "https://$slug.tydalworks.com/";

page_head("TydalWorks {$p['name']}: {$p['short']}", $p['lead'], $slug);
?>
<section class="phero">
  <div class="wrap phero-in">
    <a class="crumb" href="<?= home_url() ?>#products">All products</a>
    <img class="phero-lockup" src="<?= lockup($slug) ?>" alt="TydalWorks <?= e($p['name']) ?>">
    <p class="eyebrow"><?= e($p['short']) ?></p>
    <p class="lead"><?= e($p['lead']) ?></p>
    <div class="actions">
      <?php if ($live): ?>
        <?php if (!empty($p['signup'])): ?>
          <a class="btn btn-primary" href="<?= e($p['signup']) ?>">Start free trial</a>
          <?php if (!empty($p['signin'])): ?><a class="btn btn-ghost" href="<?= e($p['signin']) ?>">Sign in</a><?php endif; ?>
        <?php else: ?>
          <a class="btn btn-primary" href="<?= e($url) ?>">Get started with <?= e($p['name']) ?></a>
          <a class="btn btn-ghost" href="mailto:<?= e(tw_company()['sales']) ?>?subject=<?= rawurlencode('TydalWorks ' . $p['name']) ?>">Talk to sales</a>
        <?php endif; ?>
      <?php else: ?>
        <span class="pill pill-lg">Coming soon</span>
        <a class="btn btn-ghost" href="mailto:<?= e(tw_company()['sales']) ?>?subject=<?= rawurlencode('TydalWorks ' . $p['name']) ?>">Ask about early access</a>
      <?php endif; ?>
    </div>
    <?php if (!empty($p['store'])): ?><p class="muted small">App store name: <?= e($p['store']) ?></p><?php endif; ?>
  </div>
</section>

<section class="section">
  <div class="wrap">
    <h2>What <?= e($p['name']) ?> does</h2>
    <div class="features">
      <?php foreach ($p['points'] as [$h, $t]): ?>
        <div class="feature"><h3><?= e($h) ?></h3><p><?= e($t) ?></p></div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section band">
  <div class="wrap band-in">
    <img src="<?= u("logos/$slug/TydalWorks-{$p['name']}-app-icon.svg") ?>" alt="" width="96" height="96" class="band-icon">
    <div>
      <h2>Part of the TydalWorks suite</h2>
      <p>One TydalWorks account works across <?= e($p['name']) ?> and every other product, with your clients' brand on top.</p>
    </div>
    <div class="actions">
      <?php if ($live): ?>
        <a class="btn btn-crest" href="<?= e($p['signup'] ?? $url) ?>"><?= !empty($p['signup']) ? 'Start free trial' : 'Get started' ?></a>
      <?php else: ?>
        <a class="btn btn-crest" href="mailto:<?= e(tw_company()['sales']) ?>?subject=<?= rawurlencode('TydalWorks ' . $p['name']) ?>">Talk to sales</a>
      <?php endif; ?>
    </div>
  </div>
</section>

<section class="section">
  <div class="wrap">
    <h2>More from TydalWorks</h2>
    <div class="grid">
      <?php foreach (array_keys($P) as $s) if ($s !== $slug) product_card($s); ?>
    </div>
  </div>
</section>
<?php page_foot();
