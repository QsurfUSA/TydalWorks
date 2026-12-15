<?php
require_once __DIR__ . '/inc/site.php';
$P = $GLOBALS['TW_PRODUCTS'];
page_head('Products · TydalWorks', 'Every TydalWorks product: Desk, Sign, Flow, Atlas, Nodes, Pulse, ID, Token, Vault, Shield and Hub.', 'master', 'products', 'products/');
?>
<section class="phero phero-center">
  <div class="wrap">
    <p class="eyebrow">Products</p>
    <h1>Everything your IT team runs on</h1>
    <p class="lead">Eleven products in four groups. Use one on its own or bring them together under one account.</p>
    <nav class="chips" aria-label="Product groups">
      <?php foreach (by_category() as $cat => $slugs): ?><a href="#<?= e($cat) ?>"><?= e(tw_categories()[$cat][0]) ?></a><?php endforeach; ?>
    </nav>
  </div>
</section>

<?php foreach (by_category() as $cat => $slugs): ?>
<section class="section section-tight" id="<?= e($cat) ?>">
  <div class="wrap">
    <div class="cat-head cat-head-lg"><h2><?= e(tw_categories()[$cat][0]) ?></h2><p><?= e(tw_categories()[$cat][1]) ?></p></div>
    <div class="prows">
      <?php foreach ($slugs as $s): $p = $P[$s]; ?>
        <a class="prow" href="<?= product_url($s) ?>">
          <img src="<?= u("logos/$s/TydalWorks-{$p['name']}-app-icon.svg") ?>" alt="" width="72" height="72">
          <div class="prow-main">
            <b><?= pname($s) ?></b>
            <span class="prow-short"><?= e($p['short']) ?></span>
            <p><?= e($p['lead']) ?></p>
          </div>
          <ul class="prow-feats"><?php foreach (array_slice($p['features'], 0, 3) as [$h]): ?><li><?= e($h) ?></li><?php endforeach; ?></ul>
          <span class="card-more"><?= $p['status'] === 'live' ? 'Explore ' . e($p['name']) : 'Coming soon' ?> <span aria-hidden="true">→</span></span>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endforeach; ?>
<?php cta_band(); page_foot();
