<?php
require __DIR__ . '/inc/bootstrap.php';
require __DIR__ . '/inc/layout.php';
page_start('', 'Service desk, device management, passwords and sign-in from TydalWorks: one family of IT tools under one account.');
?>
<section class="hero">
  <div class="wrap hero-in">
    <div>
      <p class="eyebrow">IT tools that work together</p>
      <h1>Run IT for every client from one family of tools.</h1>
      <p class="lede">Service desk, device management, passwords and sign-in, built to work as one, under one TydalWorks account, with your clients’ brands up front.</p>
      <div class="ctas">
        <a class="btn pri" href="<?= e(DESK_URL) ?>/signup">Start free trial</a>
        <a class="btn ghost" href="#products">Explore the products</a>
      </div>
      <p class="fine">14-day free trial of Desk with every feature. No credit card needed.</p>
    </div>
    <div class="hero-marks" aria-hidden="true">
      <?php foreach (['desk', 'nodes', 'vault', 'id'] as $s): ?>
      <img src="<?= e(product_logo($s, 'app-icon')) ?>" alt="" width="112" height="112">
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section" id="products">
  <div class="wrap">
    <h2 class="h2">The TydalWorks family</h2>
    <p class="sub">Every product shares one account, one look and one wave.</p>
    <div class="grid">
      <?php foreach (PRODUCTS as $slug => $p): if ($p['status'] !== 'live') continue; ?>
      <a class="card" href="/products/<?= e($slug) ?>">
        <img src="<?= e(product_logo($slug, 'ocean')) ?>" alt="" width="56" height="56">
        <h3>TydalWorks <?= e($p['name']) ?></h3>
        <p class="tag"><?= e($p['tagline']) ?></p>
        <p><?= e($p['summary']) ?></p>
        <span class="more">Learn more</span>
      </a>
      <?php endforeach; ?>
    </div>
    <h3 class="h3">Coming soon</h3>
    <div class="grid soon">
      <?php foreach (PRODUCTS as $slug => $p): if ($p['status'] !== 'soon') continue; ?>
      <a class="card small" href="/products/<?= e($slug) ?>">
        <img src="<?= e(product_logo($slug, 'ocean')) ?>" alt="" width="40" height="40">
        <div><h3>TydalWorks <?= e($p['name']) ?></h3><p class="tag"><?= e($p['tagline']) ?></p></div>
      </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section alt">
  <div class="wrap split">
    <div>
      <img class="lockup" src="<?= e(product_logo('id', 'lockup-ocean')) ?>" alt="TydalWorks ID" height="56">
      <h2 class="h2">One account for everything</h2>
      <p class="sub">Your TydalWorks account signs you in to Desk, Nodes and Vault. Sign in once and move between them.</p>
      <ul class="ticks">
        <li>Passkeys with Face ID, Touch ID or Windows Hello</li>
        <li>Two-step sign-in with any authenticator app</li>
        <li>See and sign out the devices you’re signed in on</li>
      </ul>
      <a class="btn ghost" href="/products/id">About TydalWorks ID</a>
    </div>
    <div>
      <img class="lockup" src="<?= e(product_logo('desk', 'lockup-ocean')) ?>" alt="TydalWorks Desk" height="56">
      <h2 class="h2">Your clients see their brand</h2>
      <p class="sub">Each client gets a portal with their own logo, colors and address, so the help they get feels like their own.</p>
      <ul class="ticks">
        <li>Logo, colors and custom domain per client</li>
        <li>A familiar self-service portal for end users</li>
        <li>Unlimited end users on every plan</li>
      </ul>
      <a class="btn ghost" href="/products/desk">About TydalWorks Desk</a>
    </div>
  </div>
</section>

<section class="band">
  <div class="wrap band-in">
    <img src="<?= e(asset('logos/master/TydalWorks-Master-dark.svg')) ?>" alt="" width="56" height="56">
    <div>
      <h2>Want a demo or help getting set up?</h2>
      <p>Tell us about your team and we’ll show you around.</p>
    </div>
    <a class="btn pri on-dark" href="<?= e(DESK_URL) ?>/contact?topic=sales">Talk to us</a>
  </div>
</section>
<?php page_end();
