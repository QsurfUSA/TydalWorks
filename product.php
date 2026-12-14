<?php
require __DIR__ . '/inc/bootstrap.php';
require __DIR__ . '/inc/layout.php';
$slug = strtolower((string)($_GET['p'] ?? ''));
if (!isset(PRODUCTS[$slug])) { http_response_code(404); require __DIR__ . '/404.php'; exit; }
$p = PRODUCTS[$slug];
$live = $p['status'] === 'live';
page_start('TydalWorks ' . $p['name'], $p['summary'], 'products');
?>
<section class="hero product">
  <div class="wrap">
    <h1 class="visually-hidden">TydalWorks <?= e($p['name']) ?></h1>
    <img class="lockup big" src="<?= e(product_logo($slug, 'lockup-ocean')) ?>" alt="TydalWorks <?= e($p['name']) ?>" height="88">
    <p class="eyebrow"><?= e($p['tagline']) ?><?php if (!$live): ?> · <span class="pill">Coming soon</span><?php endif; ?></p>
    <p class="lede"><?= e($p['summary']) ?></p>
    <div class="ctas">
      <?php if (!empty($p['cta'])): ?><a class="btn pri" href="<?= e($p['cta'][1]) ?>"><?= e($p['cta'][0]) ?></a><?php endif; ?>
      <?php if (!empty($p['cta2'])): ?><a class="btn ghost" href="<?= e($p['cta2'][1]) ?>"><?= e($p['cta2'][0]) ?></a><?php endif; ?>
      <?php if ($live && empty($p['cta'])): ?><a class="btn pri" href="<?= e(DESK_URL) ?>/contact?topic=sales">Talk to us</a><a class="btn ghost" href="<?= e($p['app']) ?>">Sign in to <?= e($p['name']) ?></a><?php endif; ?>
      <?php if (!$live): ?><a class="btn pri" href="<?= e(DESK_URL) ?>/contact?topic=sales">Ask us about <?= e($p['name']) ?></a><?php endif; ?>
    </div>
    <?php if (!empty($p['note'])): ?><p class="fine"><?= e($p['note']) ?></p><?php endif; ?>
  </div>
</section>

<?php if (!empty($p['features'])): ?>
<section class="section">
  <div class="wrap">
    <h2 class="h2">What you get</h2>
    <div class="grid feats">
      <?php foreach ($p['features'] as [$h, $t]): ?>
      <div class="feat"><h3><?= e($h) ?></h3><p><?= e($t) ?></p></div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<section class="band">
  <div class="wrap band-in">
    <div>
      <h2><img class="lockup" src="<?= e(product_logo($slug, 'lockup-dark')) ?>" alt="TydalWorks <?= e($p['name']) ?>" height="40"></h2>
      <p><?= $live ? 'Part of the TydalWorks family, on the same account as every other app.' : 'Coming soon to the TydalWorks family.' ?></p>
    </div>
    <a class="btn pri on-dark" href="/#products">See every product</a>
  </div>
</section>
<?php page_end();
