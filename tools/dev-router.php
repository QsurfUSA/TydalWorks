<?php
/**
 * Local preview only: php -S 127.0.0.1:8080 tools/dev-router.php (from the repo root). Does what .htaccess does.
 * Company details: set TW_COMPANY_SOURCE=file:/path/to/company.json to preview without the network.
 */
$path = rawurldecode((string)parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));
$root = dirname(__DIR__);
if (preg_match('#(^|/)\.(?!well-known/)|^/(inc|tools)(/|$)|\.md$|^/products/product\.php$#', $path)) { http_response_code(404); require "$root/404.php"; return true; }
if (preg_match('#^/products/([a-z]+)/?$#', $path, $m)) { $_GET['p'] = $m[1]; require "$root/products/product.php"; return true; }
if (is_dir($root . $path) && is_file($root . rtrim($path, '/') . '/index.php')) { require $root . rtrim($path, '/') . '/index.php'; return true; }
if (is_file($root . $path)) return false;
http_response_code(404); require "$root/404.php"; return true;
