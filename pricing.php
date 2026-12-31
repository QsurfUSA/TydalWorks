<?php
// Prices are not typed here: they live in the platform admin and show on Desk's pricing page.
require_once __DIR__ . '/inc/site.php';
page_head('Pricing · TydalWorks', 'TydalWorks pricing: plans priced per technician, a free trial with every feature, and optional add-ons.', 'master', 'pricing', 'pricing/');
$plans = [
    ['Starter', 'For small teams getting organized.', ['Requests, portal and knowledge base', 'SLAs and business hours', 'Single sign-on as an add-on', 'Conditional tasks and fields as an add-on']],
    ['Professional', 'For growing teams and MSPs.', ['Everything in Starter', 'Single sign-on included', 'Conditional tasks and fields as an add-on', 'Branded workspaces for each client']],
    ['Enterprise', 'For larger teams with more to manage.', ['Everything in Professional', 'Conditional tasks and fields included', 'Custom contracts', 'Help getting set up']],
];
?>
<section class="phero phero-center">
  <div class="wrap">
    <p class="eyebrow">Pricing</p>
    <h1>Pay for the people who do the work</h1>
    <p class="lead">Every plan is priced per technician. The people who ask for help, your users and your clients' users, are never counted.</p>
    <div class="actions actions-center">
      <a class="btn btn-primary btn-lg" href="<?= TW_PRICES ?>">See current prices</a>
      <a class="btn btn-ghost btn-lg" href="<?= TW_TRIAL ?>">Start free trial</a>
    </div>
  </div>
</section>

<section class="section section-tight">
  <div class="wrap">
    <div class="plans">
      <?php foreach ($plans as $i => [$name, $for, $items]): ?>
        <div class="plan <?= $i === 1 ? 'plan-hl' : '' ?>">
          <?php if ($i === 1): ?><span class="plan-flag">Recommended</span><?php endif; ?>
          <h3><?= e($name) ?></h3>
          <p class="muted"><?= e($for) ?></p>
          <p class="plan-price">Per technician, per month</p>
          <ul class="ticks"><?php foreach ($items as $it): ?><li><?= e($it) ?></li><?php endforeach; ?></ul>
          <a class="btn <?= $i === 1 ? 'btn-primary' : 'btn-ghost' ?>" href="<?= $i === 2 ? page_url('contact') : TW_TRIAL ?>"><?= $i === 2 ? 'Talk to sales' : 'Start free trial' ?></a>
        </div>
      <?php endforeach; ?>
    </div>
    <p class="muted small center">Current prices, add-ons and taxes are shown on the <a href="<?= TW_PRICES ?>">TydalWorks Desk pricing page</a> and at checkout.</p>
  </div>
</section>

<section class="section section-foam">
  <div class="wrap">
    <div class="head"><h2>How billing works</h2></div>
    <div class="why">
      <div><h3>Free trial, every feature</h3><p>Try everything before you pick a plan. Choose a plan when you're ready.</p></div>
      <div><h3>Add as you grow</h3><p>New technicians and add-ons are prorated for the rest of the month and shown for your approval before you're charged.</p></div>
      <div><h3>No surprise credits or cuts</h3><p>Remove a technician or add-on and you keep it until your renewal date, then it drops off.</p></div>
      <div><h3>Invoices from TydalWorks</h3><p>Every invoice and receipt comes from TydalWorks, with major credit cards accepted.</p></div>
    </div>
  </div>
</section>

<section class="section">
  <div class="wrap faq-wrap">
    <div><p class="eyebrow">Questions</p><h2>Pricing questions</h2><p class="sub">Need a quote for several products or many clients? <a href="<?= page_url('contact') ?>">Talk to sales</a>.</p></div>
    <?php faq_list([
        ['Who counts as a technician?', 'Anyone on your team who works requests. Requesters, approvers and portal users are free.'],
        ['Do you offer bundles across products?', 'Yes. Talk to sales about pricing for more than one product or for MSPs with many clients.'],
        ['How is Insights priced?', 'By the actions on your websites each month, not per technician. Plans and prices are on insights.tydalworks.com.'],
        ['Which payment methods do you take?', 'Major credit cards. Larger accounts can ask about paying by invoice.'],
        ['What happens when the trial ends?', 'Your workspace is paused until you choose a plan. Choose one at any time to pick up where you left off.'],
    ]); ?>
  </div>
</section>
<?php cta_band(); page_foot();
