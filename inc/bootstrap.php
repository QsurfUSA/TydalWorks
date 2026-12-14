<?php
declare(strict_types=1);
/**
 * tydalworks.com: shared setup. Plain PHP, no framework, no database, no secrets.
 * Company details (name, address, phone, emails) come from Desk's public company.json
 * (edited at admin.tydalworks.com → Platform settings → Company details), cached 5 minutes.
 */

const SITE_ROOT = __DIR__ . '/..';
const COMPANY_SOURCE = 'https://desk.tydalworks.com/company.json';
const DESK_URL = 'https://desk.tydalworks.com';

function e($v): string { return htmlspecialchars((string)($v ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }

/** URL of a file in this repo with a cache-busting version. */
function asset(string $path): string
{
    $p = '/' . ltrim($path, '/');
    $m = @filemtime(SITE_ROOT . $p);
    return $p . ($m ? '?v=' . $m : '');
}

/** Writable folder for the company cache, outside the web root when possible. */
function cache_dir(): string
{
    $outside = dirname(realpath(SITE_ROOT) ?: SITE_ROOT) . '/.tydalworks-site-cache';
    if (is_dir($outside) || @mkdir($outside, 0700, true)) return $outside;
    $tmp = sys_get_temp_dir() . '/tydalworks-site-cache';
    if (!is_dir($tmp)) @mkdir($tmp, 0700, true);
    return $tmp;
}

/**
 * {company.*}: name, address, address_lines, phone, sales/support/privacy/security/accounting emails.
 * Fetch failures keep the last good copy; with nothing cached, the standard fallbacks apply.
 */
function company(): array
{
    static $c = null;
    if ($c !== null) return $c;
    $cache = cache_dir() . '/company.json';
    $data = is_file($cache) ? json_decode((string)@file_get_contents($cache), true) : null;
    if (!is_file($cache) || filemtime($cache) <= time() - 300) {
        $fresh = company_fetch($cache);
        if ($fresh !== null) {
            $data = $fresh;
            $tmp = $cache . '.' . bin2hex(random_bytes(4));
            if (@file_put_contents($tmp, json_encode($fresh, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)) !== false) @rename($tmp, $cache);
        } elseif (is_file($cache)) {
            @touch($cache); // keep the last good copy; try again in 5 minutes
        }
    }
    $d = is_array($data) ? $data : [];
    $str = fn($v) => is_string($v) ? trim($v) : '';
    $em = is_array($d['emails'] ?? null) ? $d['emails'] : [];
    $support = $str($em['support'] ?? '') ?: 'support@tydalworks.com';
    $lines = array_values(array_filter(array_map($str, is_array($d['address']['lines'] ?? null) ? $d['address']['lines'] : []), 'strlen'));
    return $c = [
        'name' => $str($d['name'] ?? '') ?: 'TydalWorks',
        'address' => $str($d['address']['one_line'] ?? '') ?: implode(', ', $lines),
        'address_lines' => $lines,
        'phone' => $str($d['phone'] ?? ''),
        'sales_email' => $str($em['sales'] ?? '') ?: 'sales@tydalworks.com',
        'support_email' => $support,
        'privacy_email' => $str($em['privacy'] ?? '') ?: $support,
        'security_email' => $str($em['security'] ?? '') ?: $support,
        'accounting_email' => $str($em['accounting'] ?? '') ?: $support,
    ];
}

/** One fetch of company.json; null on failure. At most one try a minute while nothing is cached. */
function company_fetch(string $cache): ?array
{
    $marker = $cache . '.failed';
    if (!is_file($cache) && is_file($marker) && filemtime($marker) > time() - 60) return null;
    $src = getenv('TYDALWORKS_COMPANY_SOURCE') ?: COMPANY_SOURCE; // a local file only for previews/tests
    if (!str_starts_with($src, 'https://')) {
        $raw = is_file($src) ? (string)file_get_contents($src) : '';
        $code = $raw !== '' ? 200 : 0;
    } elseif (function_exists('curl_init')) {
        $ch = curl_init($src);
        curl_setopt_array($ch, [CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 3, CURLOPT_CONNECTTIMEOUT => 2,
            CURLOPT_PROTOCOLS => CURLPROTO_HTTPS, CURLOPT_FOLLOWLOCATION => false,
            CURLOPT_HTTPHEADER => ['Accept: application/json', 'User-Agent: tydalworks.com']]);
        $raw = curl_exec($ch);
        $code = (int)curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
        curl_close($ch);
    } else {
        return null;
    }
    $d = is_string($raw) ? json_decode($raw, true) : null;
    if ($code !== 200 || !is_array($d) || !is_string($d['name'] ?? null) || trim($d['name']) === '') { @touch($marker); return null; }
    @unlink($marker);
    return $d;
}

function mailto(string $email): string { return '<a href="mailto:' . e($email) . '">' . e($email) . '</a>'; }

function tel(string $phone): string
{
    $digits = preg_replace('/[^0-9+]/', '', $phone);
    return '<a href="tel:' . e($digits) . '">' . e($phone) . '</a>';
}

require __DIR__ . '/products.php';

function send_headers(): void
{
    header('Content-Type: text/html; charset=utf-8');
    header("Content-Security-Policy: default-src 'self'; img-src 'self' data:; style-src 'self'; font-src 'self'; script-src 'none'; frame-ancestors 'none'; base-uri 'self'; form-action 'self'");
    header('X-Content-Type-Options: nosniff');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header('Permissions-Policy: camera=(), microphone=(), geolocation=()');
}
