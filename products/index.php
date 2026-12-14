<?php
declare(strict_types=1);
require dirname(__DIR__) . '/inc/site.php';
page_start('Products · TydalWorks', 'The TydalWorks product family: Hub, Desk, Nodes, Pulse, ID, Flow, Atlas, Shield, Vault and Token.', 'products');
?>
<section class="band">
  <div class="wrap">
    <h1>Products</h1>
    <p class="lead">Ten products, one family. Each has its own mark on the same wave of bars.</p>
    <div class="product-list">
      <?php foreach (products() as $k => $p): ?>
      <a class="product-row" href="/products/<?= e($k) ?>/">
        <img src="<?= e(logo($k, 'lockup-ocean')) ?>" alt="TydalWorks <?= e($p['name']) ?>" height="48">
        <span><b><?= e($p['covers']) ?></b><br><?= e($p['about']) ?></span>
      </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php page_end();
