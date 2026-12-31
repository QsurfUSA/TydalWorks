<?php
require_once __DIR__ . '/inc/site.php';
$P = $GLOBALS['TW_PRODUCTS'];
page_head('TydalWorks: IT software that keeps you ahead of the swell',
    'TydalWorks builds IT software for MSPs and IT teams: service desk, e-signatures, remote monitoring, network monitoring, web analytics, single sign-on, passwords and compliance, each branded as your own.');
?>
<section class="hero">
  <div class="wrap hero-in">
    <div class="hero-copy">
      <p class="eyebrow">IT software for MSPs and IT teams</p>
      <h1>IT software that keeps you ahead of the swell.</h1>
      <p class="lead">Twelve products that work as one: service desk, monitoring, identity and security, all under your clients' brand, not ours.</p>
      <div class="actions">
        <a class="btn btn-primary btn-lg" href="<?= TW_TRIAL ?>">Start free trial</a>
        <a class="btn btn-ghost btn-lg" href="<?= page_url('products') ?>">Explore the suite</a>
      </div>
      <ul class="ticks">
        <li>Every feature unlocked during the trial</li>
        <li>Your logo and colors on every client workspace</li>
        <li>One sign-in across every product</li>
      </ul>
    </div>
    <div class="suite" aria-hidden="true" style="--n:<?= count($P) - 1 ?>">
      <span class="ripple"></span><span class="ripple" style="--d:1"></span><span class="ripple" style="--d:2"></span>
      <div class="suite-hub"><img src="<?= mark('master', 'dark') ?>" alt=""></div>
      <?php $i = 0; foreach ($P as $s => $p): if ($s === 'hub') continue; ?>
        <span class="orb" style="--i:<?= $i++ ?>"><img src="<?= u("logos/$s/TydalWorks-{$p['name']}-app-icon.svg") ?>" alt=""></span>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="strip">
  <div class="wrap strip-in">
    <?php foreach (by_category() as $cat => $slugs): ?>
      <a href="<?= page_url('products', '#' . $cat) ?>"><b><?= e(tw_categories()[$cat][0]) ?></b><span><?= e(implode(' · ', array_map(fn($s) => $P[$s]['name'], $slugs))) ?></span></a>
    <?php endforeach; ?>
  </div>
</section>

<section class="section" id="products">
  <div class="wrap">
    <div class="head">
      <p class="eyebrow">The suite</p>
      <h2>One family of products</h2>
      <p class="sub">Start with one and add the rest as you grow. Every product shares one TydalWorks account.</p>
    </div>
    <?php foreach (by_category() as $cat => $slugs): ?>
      <div class="cat">
        <div class="cat-head"><h3><?= e(tw_categories()[$cat][0]) ?></h3><p><?= e(tw_categories()[$cat][1]) ?></p></div>
        <div class="grid"><?php foreach ($slugs as $s) product_card($s); ?></div>
      </div>
    <?php endforeach; ?>
  </div>
</section>

<section class="section section-navy" id="together">
  <div class="wrap split">
    <div>
      <p class="eyebrow eyebrow-dark">Made to work together</p>
      <h2>An alert becomes a ticket on the right asset, automatically.</h2>
      <p>TydalWorks products share one account and one set of records. Nodes spots a failing disk, Desk opens the ticket, Atlas already knows what depends on that server, and Flow schedules the fix.</p>
      <a class="btn btn-crest" href="<?= page_url('solutions') ?>">See how teams use it</a>
    </div>
    <ol class="flowline">
      <?php foreach ([['nodes', 'Nodes spots a failing disk on a file server.'], ['desk', 'Desk opens a ticket for the right team, with the details.'], ['atlas', 'Atlas shows the three services that depend on it.'], ['flow', 'Flow schedules the replacement in a quiet window.']] as [$s, $t]): ?>
        <li><img src="<?= u("logos/$s/TydalWorks-{$P[$s]['name']}-app-icon.svg") ?>" alt="" width="48" height="48"><div><b><?= pname($s) ?></b><span><?= e($t) ?></span></div></li>
      <?php endforeach; ?>
    </ol>
  </div>
</section>

<section class="section" id="brand">
  <div class="wrap split split-rev">
    <div class="portal" aria-hidden="true">
      <div class="portal-bar"><span></span><span></span><span></span><em>help.yourclient.com</em></div>
      <div class="portal-body">
        <div class="portal-logo">Your client's logo</div>
        <div class="portal-h">How can we help today?</div>
        <div class="portal-search">Search answers or describe the problem</div>
        <div class="portal-tiles"><span>Report an issue</span><span>Request software</span><span>New starter</span><span>My requests</span></div>
        <div class="portal-foot">Powered by <img src="<?= app_icon('master') ?>" alt="" width="16" height="16"> TydalWorks</div>
      </div>
    </div>
    <div>
      <p class="eyebrow">Your brand on every screen</p>
      <h2>Your clients see their name, not ours.</h2>
      <p>Every client workspace gets its own logo, colors and web address. Portals, emails and invoices carry their brand, with only a small "Powered by TydalWorks" in the footer.</p>
      <ul class="ticks">
        <li>Custom domain for each workspace</li>
        <li>Branded portal, emails and notifications</li>
        <li>Separate data for every client</li>
      </ul>
    </div>
  </div>
</section>

<section class="section section-foam" id="why">
  <div class="wrap">
    <div class="head"><p class="eyebrow">Why TydalWorks</p><h2>Built by IT people, for IT people</h2></div>
    <div class="why">
      <div><h3>Simple, per-technician pricing</h3><p>Pay for the people who do the work, not for every user who asks for help. Add-ons when you need them, nothing you don't.</p></div>
      <div><h3>Secure by default</h3><p>Passkeys, two-step sign-in and single sign-on come standard, and every client's data stays separate.</p></div>
      <div><h3>Set up in an afternoon</h3><p>Sensible defaults, ready-made forms and SLAs, and imports from spreadsheets, so you're working on day one.</p></div>
      <div><h3>Grow without switching</h3><p>Start with Desk and add monitoring, identity or passwords later. Everything you've set up carries over.</p></div>
    </div>
  </div>
</section>

<section class="section" id="start">
  <div class="wrap">
    <div class="head"><p class="eyebrow">Getting started</p><h2>Up and running in three steps</h2></div>
    <ol class="steps">
      <li><b>Start a free trial</b><span>Create your workspace in a couple of minutes. Every feature is unlocked.</span></li>
      <li><b>Make it yours</b><span>Add your logo and colors, invite your team and import your users.</span></li>
      <li><b>Bring on clients</b><span>Give each client its own branded workspace and portal.</span></li>
    </ol>
  </div>
</section>

<section class="section section-foam">
  <div class="wrap faq-wrap">
    <div><p class="eyebrow">Questions</p><h2>Frequently asked</h2><p class="sub">Something else? <a href="<?= page_url('contact') ?>">Get in touch</a>.</p></div>
    <?php faq_list([
        ['Who is TydalWorks for?', 'Managed service providers and in-house IT teams that want one suite for service desk, monitoring, identity and security.'],
        ['Can I use just one product?', 'Yes. Every product works on its own, and they work better together when you add more.'],
        ['How does pricing work?', 'Plans are priced per technician, with optional add-ons. See the pricing page for current plans.'],
        ['Can each client have its own branding?', 'Yes. Every client workspace has its own logo, colors and web address.'],
        ['How do I get support?', 'Email support or open a request from your workspace. Details are on the contact page.'],
    ]); ?>
  </div>
</section>
<?php cta_band(); page_foot();
