<?php
require_once __DIR__ . '/inc/site.php';
$c = tw_company();
page_head('Security · TydalWorks', 'How TydalWorks protects your data and your clients: passkeys, two-step sign-in, single sign-on, separate client data and encrypted secrets.', 'shield', 'security', 'security/');
$pillars = [
    ['Strong sign-in', 'Passkeys, two-step verification and one-tap approvals in TydalWorks Token. Single sign-on with Microsoft Entra ID, Google or any standard OIDC provider.'],
    ['Separate client data', 'Every client workspace is kept apart, and every request is checked against the workspace it belongs to.'],
    ['Encrypted in transit', 'Every TydalWorks site and product is served only over HTTPS.'],
    ['Secrets stay secret', 'Vault encrypts passwords on your device before they are stored, so they are never readable on our side.'],
    ['Built-in protections', 'Protection against cross-site request forgery, sign-in throttling, sanitized content and uploads kept outside the web root.'],
    ['Full audit trail', 'Admin changes, sign-ins and access to sensitive records are logged so you can see who did what.'],
];
?>
<section class="phero phero-center">
  <div class="wrap">
    <img class="phero-mark" src="<?= u('logos/shield/TydalWorks-Shield-app-icon.svg') ?>" alt="" width="88" height="88">
    <p class="eyebrow">Security</p>
    <h1>Your clients trust you. You can trust us.</h1>
    <p class="lead">Security is built into every TydalWorks product from the first sign-in to the last log entry.</p>
  </div>
</section>

<section class="section section-tight">
  <div class="wrap">
    <div class="features">
      <?php foreach ($pillars as [$h, $t]): ?><div class="feature"><h3><?= e($h) ?></h3><p><?= e($t) ?></p></div><?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section section-navy">
  <div class="wrap split">
    <div>
      <p class="eyebrow eyebrow-dark">Identity & security products</p>
      <h2>Protect your clients the way we protect ours</h2>
      <p>The same tools we rely on are available for your team and your clients: single sign-on, an authenticator, a password manager and compliance tracking.</p>
    </div>
    <div class="pairs pairs-2">
      <?php foreach (['id', 'token', 'vault', 'shield'] as $s): $P = $GLOBALS['TW_PRODUCTS']; ?>
        <a class="pair" href="<?= product_url($s) ?>"><img src="<?= u("logos/$s/TydalWorks-{$P[$s]['name']}-app-icon.svg") ?>" alt="" width="48" height="48"><b><?= pname($s) ?></b><span><?= e($P[$s]['short']) ?></span></a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section">
  <div class="wrap split">
    <div>
      <h2>Report a security issue</h2>
      <p>If you think you've found a vulnerability in any TydalWorks product, please tell us privately so we can fix it quickly. We'll confirm we received your report and keep you updated.</p>
    </div>
    <div class="contact-card">
      <span class="muted small">Security reports</span>
      <a class="big" href="mailto:<?= e($c['security']) ?>"><?= e($c['security']) ?></a>
      <span class="muted small">Privacy questions</span>
      <a href="mailto:<?= e($c['privacy']) ?>"><?= e($c['privacy']) ?></a>
      <a href="<?= TW_PRIVACY ?>">Read the privacy policy</a>
    </div>
  </div>
</section>
<?php cta_band(); page_foot();
