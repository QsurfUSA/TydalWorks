<?php
require_once __DIR__ . '/inc/site.php';
$P = $GLOBALS['TW_PRODUCTS'];
page_head('TydalWorks: IT software that keeps you ahead of the swell',
    'TydalWorks builds IT software for service desks and MSPs: Desk, Hub, Nodes, Pulse, ID, Flow, Atlas, Shield, Vault and Token, each branded as your own.');
?>
<section class="hero">
  <div class="wrap hero-in">
    <div class="hero-copy">
      <p class="eyebrow">The TydalWorks suite</p>
      <h1>IT software that keeps you ahead of the swell.</h1>
      <p class="lead">Service desk, monitoring, identity and security tools built to work together, and to carry your clients' brand, not ours.</p>
      <div class="actions">
        <a class="btn btn-primary" href="https://desk.tydalworks.com/signup">Start a free Desk trial</a>
        <a class="btn btn-ghost" href="#products">See every product</a>
      </div>
    </div>
    <div class="hero-art" aria-hidden="true">
      <img src="<?= mark('master', 'dark') ?>" alt="" width="220" height="220">
      <div class="hero-icons">
        <?php foreach (['desk', 'nodes', 'id', 'vault'] as $s): ?><img src="<?= u('logos/' . $s . '/TydalWorks-' . $P[$s]['name'] . '-app-icon.svg') ?>" alt="" width="64" height="64"><?php endforeach; ?>
      </div>
    </div>
  </div>
</section>

<section class="section" id="products">
  <div class="wrap">
    <h2>One family of products</h2>
    <p class="sub">Start with one and add the rest as you grow. Every product shares one TydalWorks account.</p>
    <div class="grid">
      <?php foreach (array_keys($P) as $slug) product_card($slug); ?>
    </div>
  </div>
</section>

<section class="section section-foam" id="why">
  <div class="wrap">
    <h2>Why TydalWorks</h2>
    <div class="why">
      <div><h3>Your brand on every screen</h3><p>Each client workspace carries its own logo, colors and address. TydalWorks stays in the background with a small "Powered by" in the footer.</p></div>
      <div><h3>Made to work together</h3><p>One account, one sign-in and shared records across the suite: an alert in Nodes becomes a ticket in Desk, on the asset Atlas already knows.</p></div>
      <div><h3>Simple, per-technician pricing</h3><p>Pay for the people who do the work, not for every user who asks for help. Add-ons when you need them, nothing you don't.</p></div>
    </div>
  </div>
</section>

<section class="section band">
  <div class="wrap band-in">
    <img src="<?= lockup('desk', 'dark') ?>" alt="TydalWorks Desk" class="band-lockup">
    <div>
      <h2><?= pname('desk') ?> is available now</h2>
      <p>Requests, SLAs, approvals, changes, assets and a self-service portal, ready for your first client today.</p>
    </div>
    <div class="actions">
      <a class="btn btn-crest" href="https://desk.tydalworks.com/signup">Start free trial</a>
      <a class="btn btn-ghost-dark" href="<?= product_url('desk') ?>">Learn more</a>
    </div>
  </div>
</section>
<?php page_foot();
