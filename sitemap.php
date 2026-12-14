<?php
// /sitemap.xml (rewritten here by .htaccess): every page and product page.
require_once __DIR__ . '/inc/site.php';
header('Content-Type: application/xml; charset=utf-8');
$urls = [''];
foreach (array_keys(TW_PAGES) as $p) $urls[] = "$p/";
foreach (array_keys($GLOBALS['TW_PRODUCTS']) as $s) $urls[] = "products/$s/";
echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n" . '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
foreach ($urls as $u) echo '  <url><loc>https://tydalworks.com/' . $u . "</loc></url>\n";
echo "</urlset>\n";
