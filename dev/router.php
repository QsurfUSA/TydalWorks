<?php
// Local preview only: php -S localhost:8080 dev/router.php (from the repo root).
// Mirrors .htaccess routing; company details come from dev/company.sample.json.
putenv('TYDALWORKS_COMPANY_SOURCE=' . __DIR__ . '/company.sample.json');
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$root = dirname(__DIR__);
if (preg_match('#(^|/)\.|^/inc(/|$)|\.md$#', $path)) { http_response_code(403); exit('Forbidden'); }
if (preg_match('#^/products/([a-z]+)/?$#', $path, $m)) { $_GET['p'] = $m[1]; require $root . '/product.php'; return true; }
if ($path === '/' || $path === '/index.php') { require $root . '/index.php'; return true; }
if (is_file($root . $path)) return false;
http_response_code(404);
require $root . '/404.php';
