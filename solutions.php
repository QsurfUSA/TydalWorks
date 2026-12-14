<?php
require_once __DIR__ . '/inc/site.php';
$P = $GLOBALS['TW_PRODUCTS'];
page_head('Solutions · TydalWorks', 'How managed service providers and in-house IT teams use TydalWorks for service desk, monitoring, identity and security.', 'master', 'solutions', 'solutions/');

$solutions = [
    'msp' => [
        'title' => 'For managed service providers',
        'lead'  => 'Run every client from one place, and give each of them a service that looks like their own.',
        'points' => [
            ['A workspace per client', 'Each client gets its own branded workspace, portal and web address, with data kept apart.'],
            ['One team, many clients', 'Technicians switch between clients without signing in again, and Hub shows what needs attention across all of them.'],
            ['Proof of value', 'SLA, uptime and security reports you can send each client every month.'],
            ['Bill the way you sell', 'Per-technician pricing keeps your costs tied to your team, not to the size of each client.'],
        ],
        'stack' => ['desk', 'nodes', 'pulse', 'vault', 'hub'],
    ],
    'it' => [
        'title' => 'For in-house IT teams',
        'lead'  => 'Give your organization a modern service desk, and keep devices, sign-ins and changes under control.',
        'points' => [
            ['A portal people use', 'A self-service portal with a catalog and answers, so common requests never need a call.'],
            ['Changes without surprises', 'Approvals, a change calendar and impact from Atlas before anything ships.'],
            ['Single sign-on', 'One sign-in with passkeys and two-step, connected to Microsoft or Google.'],
            ['Audit ready', 'Shield keeps your controls and evidence together for the next audit.'],
        ],
        'stack' => ['desk', 'flow', 'atlas', 'id', 'shield'],
    ],
    'security' => [
        'title' => 'For security-minded teams',
        'lead'  => 'Lock down identities and secrets, and show auditors the proof.',
        'points' => [
            ['Passwordless sign-in', 'Passkeys and one-tap approvals in Token replace weak passwords.'],
            ['Shared secrets, safely', 'Vault keeps passwords encrypted and records who used them.'],
            ['Continuous checks', 'Shield checks devices and accounts against your policies every day.'],
            ['Fast response', 'Alerts and incidents flow straight into Desk for the right team.'],
        ],
        'stack' => ['id', 'token', 'vault', 'shield'],
    ],
];
?>
<section class="phero phero-center">
  <div class="wrap">
    <p class="eyebrow">Solutions</p>
    <h1>Built for the way you run IT</h1>
    <p class="lead">Whether you look after fifty clients or one organization, TydalWorks fits how your team works.</p>
    <nav class="chips" aria-label="Solutions">
      <?php foreach ($solutions as $k => $s): ?><a href="#<?= $k ?>"><?= e($s['title']) ?></a><?php endforeach; ?>
    </nav>
  </div>
</section>

<?php $n = 0; foreach ($solutions as $k => $s): ?>
<section class="section <?= $n++ % 2 ? 'section-foam' : '' ?>" id="<?= $k ?>">
  <div class="wrap sol">
    <div>
      <h2><?= e($s['title']) ?></h2>
      <p class="lead"><?= e($s['lead']) ?></p>
      <div class="stack">
        <span class="stack-label">Recommended products</span>
        <div><?php foreach ($s['stack'] as $p): ?><a href="<?= product_url($p) ?>" title="TydalWorks <?= e($P[$p]['name']) ?>"><img src="<?= u("logos/$p/TydalWorks-{$P[$p]['name']}-app-icon.svg") ?>" alt="TydalWorks <?= e($P[$p]['name']) ?>" width="48" height="48"></a><?php endforeach; ?></div>
      </div>
    </div>
    <div class="sol-points">
      <?php foreach ($s['points'] as [$h, $t]): ?><div class="feature"><h3><?= e($h) ?></h3><p><?= e($t) ?></p></div><?php endforeach; ?>
    </div>
  </div>
</section>
<?php endforeach; ?>
<?php cta_band('Find the right mix', 'Tell us how your team works and we\'ll suggest where to start.'); page_foot();
