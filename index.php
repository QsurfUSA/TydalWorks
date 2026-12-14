<?php
declare(strict_types=1);
require __DIR__ . '/inc/site.php';
$c = company();
page_start('TydalWorks', 'TydalWorks: service desk, monitoring, sign-in and password tools for IT teams, in one family.', 'home');
?>
<section class="hero">
  <div class="wrap hero-grid">
    <div>
      <p class="eyebrow">The TydalWorks suite</p>
      <h1>Everything it takes to run IT, in one family.</h1>
      <p class="lead">Service desk, monitoring, change, sign-in and passwords: TydalWorks products share one account and one look, and each can carry your own name and logo for the businesses you support.</p>
      <div class="cta-row">
        <a class="btn primary" href="/products/">See the products</a>
        <?php if ($c['sales']): ?><a class="btn" href="mailto:<?= e($c['sales']) ?>">Talk to sales</a><?php endif; ?>
      </div>
    </div>
    <img class="hero-mark" src="<?= e(logo('master', 'ocean')) ?>" alt="" width="260" height="260">
  </div>
</section>

<section class="band">
  <div class="wrap">
    <h2>The products</h2>
    <div class="product-grid">
      <?php foreach (products() as $k => $p): ?>
      <a class="product-card" href="/products/<?= e($k) ?>/">
        <img src="<?= e(logo($k, 'ocean')) ?>" alt="" width="56" height="56">
        <span class="pc-name">TydalWorks <?= e($p['name']) ?></span>
        <span class="pc-covers"><?= e($p['covers']) ?></span>
      </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="band alt">
  <div class="wrap three">
    <div><h3>One account</h3><p>Sign in once with a TydalWorks account and move between products without signing in again.</p></div>
    <div><h3>Your brand</h3><p>Client workspaces live at their own address, like yourname.tydalworks.com, with your name and logo.</p></div>
    <div><h3>Built together</h3><p>Every product follows the same design, so people who know one already know their way around the next.</p></div>
  </div>
</section>

<section class="band" id="contact">
  <div class="wrap contact">
    <h2>Get in touch</h2>
    <p class="lead">Questions about a product, pricing or a demo? We'd like to hear from you.</p>
    <div class="cta-row">
      <?php if ($c['sales']): ?><a class="btn primary" href="mailto:<?= e($c['sales']) ?>">Email sales</a><?php endif; ?>
      <?php if ($c['support']): ?><a class="btn" href="mailto:<?= e($c['support']) ?>">Email support</a><?php endif; ?>
      <?php if ($c['phone']): ?><a class="btn" href="tel:<?= e(tel($c['phone'])) ?>">Call <?= e($c['phone']) ?></a><?php endif; ?>
    </div>
  </div>
</section>
<?php page_end();
