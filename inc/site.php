<?php
/**
 * tydalworks.com: shared pieces for every page (products, company details, header and footer).
 *
 * Logos come from /logos/<product>/ in this repo (the brand kit; never redrawn). Colors come from
 * /brand/colors/tydalworks-colors.css. Company details (name, address, phone, emails) are never written here:
 * they are read from https://desk.tydalworks.com/company.json, edited in the Desk admin console.
 */
declare(strict_types=1);

const SITE_COMPANY_SOURCE = 'https://desk.tydalworks.com/company.json';

/**
 * The product family, in the order the site shows it. 'covers' is the brand kit's line; 'url' is the product's
 * own site (null: no site yet, the page offers to get in touch).
 */
function products(): array
{
    return [
        'hub' => ['name' => 'Hub', 'covers' => 'Dashboard of the suite', 'url' => 'https://hub.tydalworks.com',
            'about' => 'The starting point for everything TydalWorks: see the products you use and open any of them with one TydalWorks account.'],
        'desk' => ['name' => 'Desk', 'covers' => 'Service desk & ticketing', 'url' => 'https://desk.tydalworks.com',
            'about' => 'Tickets, requests and email to ticket, in a workspace with your own name and logo at yourname.tydalworks.com.'],
        'nodes' => ['name' => 'Nodes', 'covers' => 'Remote monitoring & management', 'url' => 'https://nodes.tydalworks.com',
            'about' => 'Keep an eye on the computers and servers you look after, and reach them remotely when something needs fixing.'],
        'pulse' => ['name' => 'Pulse', 'covers' => 'Network monitoring', 'url' => 'https://pulse.tydalworks.com',
            'about' => 'Watch the network itself: know when a link, device or service goes down, and when it comes back.'],
        'id' => ['name' => 'ID', 'covers' => 'Single sign-on', 'url' => 'https://id.tydalworks.com',
            'about' => 'One TydalWorks account for every product, with two-step sign-in and single sign-on.'],
        'flow' => ['name' => 'Flow', 'covers' => 'Change management', 'url' => 'https://flow.tydalworks.com',
            'about' => 'Plan, approve and record changes, so everyone knows what is changing, when, and who signed off.'],
        'atlas' => ['name' => 'Atlas', 'covers' => 'Map of every asset & dependency', 'url' => 'https://atlas.tydalworks.com',
            'about' => 'A map of every asset you manage and what depends on what, so the impact of a change or an outage is clear.'],
        'shield' => ['name' => 'Shield', 'covers' => 'Protection & compliance', 'url' => 'https://shield.tydalworks.com',
            'about' => 'Protection and compliance for the businesses you support, in the same family as the rest of your tools.'],
        'vault' => ['name' => 'Vault', 'covers' => 'Password manager', 'url' => 'https://vault.tydalworks.com',
            'about' => 'An end-to-end encrypted password manager for individuals, families and teams, on the web, Mac, iPhone and in the browser.'],
        'token' => ['name' => 'Token', 'covers' => 'Authenticator: two-step codes & sign-in approvals', 'url' => null,
            'about' => 'An authenticator app for two-step codes and sign-in approvals, for your TydalWorks account and the other services you use.'],
    ];
}

/** Paths to a product's brand files (the master mark has no lockup). */
function logo(string $key, string $kind = 'ocean'): string
{
    $P = $key === 'master' ? 'Master' : (products()[$key]['name'] ?? 'Master');
    return match ($kind) {
        'lockup-ocean', 'lockup-dark' => "/logos/$key/lockups/TydalWorks-$P-" . $kind . '.svg',
        'favicon' => "/logos/$key/TydalWorks-$P-favicon.ico",
        'app-icon-png' => "/logos/$key/PNG/TydalWorks-$P-app-icon-512.png",
        default => "/logos/$key/TydalWorks-$P-$kind.svg",
    };
}

function e(string $s): string { return htmlspecialchars($s, ENT_QUOTES | ENT_HTML5, 'UTF-8'); }

/**
 * Company details from company.json: cached for 5 minutes in the system temp folder, the last good copy kept if
 * a fetch fails. Never throws; missing values come back empty (the footer leaves them out).
 */
function company(): array
{
    static $memo = null;
    if ($memo !== null) return $memo;
    $src = getenv('TW_COMPANY_SOURCE') ?: SITE_COMPANY_SOURCE; // a file: path for local previews
    $file = sys_get_temp_dir() . '/tydalworks-site-company.json';
    $cached = is_file($file) ? json_decode((string)@file_get_contents($file), true) : null;
    if (!is_array($cached) || time() - (int)@filemtime($file) >= 300) {
        $got = company_fetch($src);
        if ($got !== null) {
            $cached = $got;
            $tmp = $file . '.' . bin2hex(random_bytes(4));
            if (@file_put_contents($tmp, json_encode($got)) !== false) @rename($tmp, $file);
        } elseif (is_file($file)) {
            @touch($file);
        }
    }
    $j = is_array($cached) ? $cached : [];
    $s = fn($v) => is_string($v) ? trim($v) : '';
    $mail = fn($v) => filter_var($s($v), FILTER_VALIDATE_EMAIL) ? $s($v) : '';
    $em = is_array($j['emails'] ?? null) ? $j['emails'] : [];
    $lines = array_values(array_filter(array_map($s, is_array($j['address']['lines'] ?? null) ? $j['address']['lines'] : [])));
    return $memo = [
        'name' => $s($j['name'] ?? null) ?: 'TydalWorks',
        'address_lines' => $lines,
        'phone' => $s($j['phone'] ?? null),
        'sales' => $mail($em['sales'] ?? null),
        'support' => $mail($em['support'] ?? null),
        'privacy' => $mail($em['privacy'] ?? null),
        'security' => $mail($em['security'] ?? null),
    ];
}

function company_fetch(string $url): ?array
{
    if (str_starts_with($url, 'file:')) {
        $body = @file_get_contents(substr($url, 5));
    } elseif (str_starts_with($url, 'https://') && function_exists('curl_init')) {
        $ch = curl_init($url);
        curl_setopt_array($ch, [CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 4, CURLOPT_CONNECTTIMEOUT => 3,
            CURLOPT_FOLLOWLOCATION => false, CURLOPT_PROTOCOLS => CURLPROTO_HTTPS, CURLOPT_USERAGENT => 'tydalworks.com']);
        $body = curl_exec($ch);
        if (curl_getinfo($ch, CURLINFO_RESPONSE_CODE) !== 200) $body = false;
        curl_close($ch);
    } else {
        return null;
    }
    if (!is_string($body) || strlen($body) > 65536) return null;
    $j = json_decode($body, true);
    return is_array($j) && is_string($j['name'] ?? null) && trim($j['name']) !== '' ? $j : null;
}

function tel(string $phone): string
{
    $d = preg_replace('/[^0-9+]/', '', $phone) ?? '';
    return preg_match('/^\d{10}$/', $d) ? '+1' . $d : $d;
}

/** <head> and the site header. $active: 'home' | 'products' | 'contact'. */
function page_start(string $title, string $description, string $active = '', string $favicon = 'master'): void
{
    $nav = ['products' => ['/products/', 'Products'], 'contact' => ['/#contact', 'Contact']];
    ?><!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title) ?></title>
<meta name="description" content="<?= e($description) ?>">
<link rel="icon" href="<?= e(logo($favicon, 'favicon')) ?>">
<link rel="apple-touch-icon" href="<?= e(logo($favicon, 'app-icon-png')) ?>">
<link rel="stylesheet" href="/brand/colors/tydalworks-colors.css">
<link rel="stylesheet" href="/assets/site.css">
</head>
<body>
<header class="site-head">
  <div class="wrap head-row">
    <a class="brand" href="/" aria-label="TydalWorks home">
      <img src="<?= e(logo('master', 'ocean')) ?>" alt="" width="36" height="36">
      <span class="wordmark"><b>Tydal</b><span>Works</span></span>
    </a>
    <nav class="head-nav" aria-label="Main">
      <?php foreach ($nav as $k => [$href, $label]): ?>
        <a href="<?= e($href) ?>"<?= $k === $active ? ' aria-current="page"' : '' ?>><?= e($label) ?></a>
      <?php endforeach; ?>
    </nav>
  </div>
</header>
<main>
<?php
}

/** The footer: master logo, company details from company.json, product links. */
function page_end(): void
{
    $c = company();
    ?>
</main>
<footer class="site-foot">
  <div class="wrap foot-grid">
    <div class="foot-brand">
      <a class="brand on-dark" href="/" aria-label="TydalWorks home">
        <img src="<?= e(logo('master', 'dark')) ?>" alt="" width="36" height="36">
        <span class="wordmark"><b>Tydal</b><span>Works</span></span>
      </a>
      <?php if ($c['address_lines'] || $c['phone']): ?>
      <address>
        <?= e($c['name']) ?><br>
        <?php foreach ($c['address_lines'] as $l): ?><?= e($l) ?><br><?php endforeach; ?>
        <?php if ($c['phone']): ?><a href="tel:<?= e(tel($c['phone'])) ?>"><?= e($c['phone']) ?></a><?php endif; ?>
      </address>
      <?php endif; ?>
    </div>
    <nav class="foot-col" aria-label="Products">
      <h2>Products</h2>
      <?php foreach (products() as $k => $p): ?><a href="/products/<?= e($k) ?>/"><?= e($p['name']) ?></a><?php endforeach; ?>
    </nav>
    <div class="foot-col">
      <h2>Contact</h2>
      <?php foreach (['sales' => 'Sales', 'support' => 'Support', 'security' => 'Security', 'privacy' => 'Privacy'] as $k => $label): ?>
        <?php if ($c[$k]): ?><a href="mailto:<?= e($c[$k]) ?>"><?= e($label) ?>: <?= e($c[$k]) ?></a><?php endif; ?>
      <?php endforeach; ?>
    </div>
  </div>
  <div class="wrap foot-legal">© <?= gmdate('Y') ?> <?= e($c['name']) ?></div>
</footer>
</body>
</html>
<?php
}
