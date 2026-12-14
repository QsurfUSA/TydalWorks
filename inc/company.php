<?php
// Company details (name, phone, address, emails) come from the platform admin:
// admin.tydalworks.com > Settings > Company details, published by Desk at /company.json.
// Nothing about the company is typed into this repo. The last good copy is kept in cache/
// (gitignored, blocked by .htaccess) so the site still shows details if Desk is unreachable.

const TW_COMPANY_SOURCE = 'https://desk.tydalworks.com/company.json';
const TW_COMPANY_TTL = 3600; // seconds between refreshes

function tw_company(): array
{
    static $c = null;
    if ($c !== null) return $c;

    $defaults = [
        'name' => 'TydalWorks', 'phone' => '', 'address' => '',
        'sales' => 'sales@tydalworks.com', 'support' => 'support@tydalworks.com',
    ];

    // Previews and local runs can point at a saved copy instead of fetching.
    $override = getenv('TW_COMPANY_JSON') ?: ($GLOBALS['TW_COMPANY_JSON'] ?? '');
    $cache = dirname(__DIR__) . '/cache/company.json';
    $json = null;

    if ($override !== '') {
        $json = @file_get_contents($override) ?: null;
    } elseif (!($GLOBALS['TW_OFFLINE'] ?? false)) {
        $fresh = is_file($cache) && (time() - filemtime($cache)) < TW_COMPANY_TTL;
        if ($fresh) {
            $json = @file_get_contents($cache) ?: null;
        } else {
            $ctx = stream_context_create(['http' => ['timeout' => 3, 'header' => "Accept: application/json\r\n"]]);
            $got = @file_get_contents(TW_COMPANY_SOURCE, false, $ctx);
            if ($got !== false && is_array(json_decode($got, true))) {
                $json = $got;
                if (!is_dir(dirname($cache))) @mkdir(dirname($cache), 0755, true);
                @file_put_contents($cache, $got, LOCK_EX);
            } elseif (is_file($cache)) {
                $json = @file_get_contents($cache) ?: null; // keep showing the last good copy
                @touch($cache);                             // and don't retry on every page view
            }
        }
    }

    $d = $json ? (json_decode($json, true) ?: []) : [];
    $c = [
        'name'    => trim((string)($d['name'] ?? '')) ?: $defaults['name'],
        'phone'   => trim((string)($d['phone'] ?? '')),
        'address' => trim((string)($d['address']['one_line'] ?? '')),
        'lines'   => array_values(array_filter(array_map('trim', (array)($d['address']['lines'] ?? [])), 'strlen')),
        'sales'   => trim((string)($d['emails']['sales'] ?? '')) ?: $defaults['sales'],
        'support' => trim((string)($d['emails']['support'] ?? '')) ?: $defaults['support'],
    ];
    $c['security'] = trim((string)($d['emails']['security'] ?? '')) ?: $c['support'];
    $c['privacy']  = trim((string)($d['emails']['privacy'] ?? '')) ?: $c['support'];
    $c['accounting'] = trim((string)($d['emails']['accounting'] ?? '')) ?: $c['support'];
    return $c;
}

function tw_tel(string $phone): string { return preg_replace('/[^0-9+]/', '', $phone); }
