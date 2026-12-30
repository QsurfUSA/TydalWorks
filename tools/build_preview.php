<?php
// Renders the site to static HTML for a preview (not used in production).
//   php tools/build_preview.php /tmp/tw-preview
// Pages use relative links, so the folder opens anywhere, including as a hosted preview.
$root = dirname(__DIR__);
$out  = rtrim($argv[1] ?? '/tmp/tw-preview', '/');
// Company details: pass a saved copy of desk.tydalworks.com/company.json as the 2nd argument,
// otherwise the preview fetches it (or shows only the default emails if it can't).
if (!empty($argv[2])) $GLOBALS['TW_COMPANY_JSON'] = $argv[2];

function render(string $file, string $base, ?string $slug = null): string {
    $GLOBALS['TW_BASE'] = $base;
    $GLOBALS['TW_PRETTY'] = false;
    $GLOBALS['TW_SLUG'] = $slug;
    ob_start();
    include $file;
    return ob_get_clean();
}

function put(string $path, string $html): void {
    @mkdir(dirname($path), 0777, true);
    file_put_contents($path, $html);
}

require_once "$root/inc/site.php";
put("$out/index.html", render("$root/index.php", ''));
foreach (TW_PAGES as $slug => [$label, $file]) put("$out/$slug/index.html", render("$root/$file", '../'));
put("$out/404.html", render("$root/404.php", ''));
foreach (array_keys($GLOBALS['TW_PRODUCTS']) as $slug) {
    put("$out/products/$slug/index.html", render("$root/product.php", '../../', $slug));
}

// Copy what the pages load: stylesheet, brand colors, SVG marks, lockups and favicons.
$copy = ['assets/site.css', 'assets/insights-load.js', 'assets/consent.js', 'brand/colors/tydalworks-colors.css', 'brand/overview/TydalWorks-product-family-light.svg'];
foreach (glob("$root/logos/*/{*.svg,*.ico,lockups/*.svg,animation/*.svg}", GLOB_BRACE) as $f) $copy[] = substr($f, strlen($root) + 1);
$copy[] = 'logos/master/PNG/TydalWorks-Master-app-icon-256.png';
foreach ($copy as $rel) { @mkdir(dirname("$out/$rel"), 0777, true); copy("$root/$rel", "$out/$rel"); }
echo "Preview written to $out (" . count($copy) . " assets)\n";
