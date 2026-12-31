<?php
require_once __DIR__ . '/inc/site.php';
$c = tw_company();
page_head('About · TydalWorks', 'TydalWorks builds IT software for managed service providers and IT teams.', 'master', 'about', 'about/');
?>
<section class="phero phero-center">
  <div class="wrap">
    <p class="eyebrow">About</p>
    <h1>Software that keeps IT ahead of the swell</h1>
    <p class="lead">TydalWorks builds the tools IT teams and managed service providers use every day, and makes them easy to put their own name on.</p>
  </div>
</section>

<section class="section section-tight">
  <div class="wrap split">
    <div>
      <h2>Why we build it</h2>
      <p>IT teams juggle a help desk, a monitoring tool, a password manager, an authenticator and a stack of spreadsheets, each with its own sign-in and its own idea of what a device is. We think that should be one suite, with one account and one set of records.</p>
      <p>And when you look after other people's IT, the tools should carry their brand, not ours. Every TydalWorks product is built to be white-labelled from the start.</p>
    </div>
    <div class="values">
      <div><b>Work as one</b><span>Every product shares one account and one set of records.</span></div>
      <div><b>Your name first</b><span>Clients see your brand and theirs; we stay in the footer.</span></div>
      <div><b>Secure by default</b><span>Passkeys, two-step and single sign-on are standard, not extras.</span></div>
      <div><b>Fair pricing</b><span>Pay for technicians, not for every person who asks for help.</span></div>
    </div>
  </div>
</section>

<section class="section section-foam">
  <div class="wrap">
    <div class="head"><h2>The brand</h2><p class="sub">The five bars of the TydalWorks mark are a rising tide. Each product adds its own symbol above the wave.</p></div>
    <img class="family" src="<?= u('brand/overview/TydalWorks-product-family-light.svg') ?>" alt="The TydalWorks product family: Hub, Desk, Nodes, Pulse, ID, Flow, Atlas, Shield, Vault, Token, Sign and Insights" loading="lazy">
    <p class="center small">Press and partners: for logos and brand guidelines, email <a href="mailto:<?= e($c['sales']) ?>"><?= e($c['sales']) ?></a>.</p>
  </div>
</section>
<?php cta_band('Come build with us', 'Start a free trial, or get in touch to talk about partnering with TydalWorks.'); page_foot();
