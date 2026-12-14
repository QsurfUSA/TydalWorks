<?php
// Every contact detail on this page comes from admin.tydalworks.com > Company details (inc/company.php).
require_once __DIR__ . '/inc/site.php';
$c = tw_company();
page_head('Contact · TydalWorks', 'Contact TydalWorks sales and support.', 'master', 'contact', 'contact/');
$cards = [
    ['Sales', 'Questions about products, pricing, bundles or partnering.', $c['sales'], 'Email sales'],
    ['Support', 'Help with your workspace, a product or your account.', $c['support'], 'Email support'],
    ['Billing', 'Invoices, receipts and payment questions.', $c['accounting'], 'Email billing'],
    ['Security', 'Report a vulnerability privately.', $c['security'], 'Email security'],
];
?>
<section class="phero phero-center">
  <div class="wrap">
    <p class="eyebrow">Contact</p>
    <h1>Talk to TydalWorks</h1>
    <p class="lead">Questions about the suite, a demo, or help with your workspace: we're here.</p>
    <div class="actions actions-center">
      <a class="btn btn-primary btn-lg" href="<?= TW_FORM ?>">Send us a message</a>
      <a class="btn btn-ghost btn-lg" href="<?= TW_SIGNIN ?>">Sign in to your workspace</a>
    </div>
  </div>
</section>

<section class="section section-tight">
  <div class="wrap">
    <div class="contacts">
      <?php foreach ($cards as [$h, $t, $mail, $btn]): ?>
        <div class="feature">
          <h3><?= e($h) ?></h3><p><?= e($t) ?></p>
          <a class="mail" href="mailto:<?= e($mail) ?>"><?= e($mail) ?></a>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php if ($c['phone'] !== '' || $c['lines']): ?>
<section class="section section-foam section-tight">
  <div class="wrap contacts contacts-2">
    <?php if ($c['phone'] !== ''): ?><div class="feature"><h3>Phone</h3><a class="mail" href="tel:<?= e(tw_tel($c['phone'])) ?>"><?= e($c['phone']) ?></a></div><?php endif; ?>
    <?php if ($c['lines']): ?><div class="feature"><h3>Mailing address</h3><p><?= e($c['name']) ?><br><?= implode('<br>', array_map('e', $c['lines'])) ?></p></div><?php endif; ?>
  </div>
</section>
<?php endif; ?>

<section class="section">
  <div class="wrap faq-wrap">
    <div><h2>Already a customer?</h2><p class="sub">The fastest way to get help is from inside your workspace.</p></div>
    <?php faq_list([
        ['How do I open a support request?', 'Sign in to your workspace and open a request, or email support. Include your workspace address so we can find it.'],
        ['I can\'t find my workspace.', 'Go to the sign-in page and enter your work email to find your workspace.'],
        ['How do I change my plan?', 'Admins can change plans and add-ons from Billing in their workspace.'],
    ]); ?>
  </div>
</section>
<?php page_foot();
