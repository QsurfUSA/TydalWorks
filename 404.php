<?php
require_once __DIR__ . '/inc/bootstrap.php';
require_once __DIR__ . '/inc/layout.php';
http_response_code(404);
page_start('Page not found', 'That page doesn’t exist.');
?>
<section class="hero">
  <div class="wrap">
    <h1>That page doesn’t exist.</h1>
    <p class="lede">It may have moved. Try the home page, or sign in to your app.</p>
    <div class="ctas"><a class="btn pri" href="/">TydalWorks home</a><a class="btn ghost" href="<?= e(DESK_URL) ?>/find">Sign in</a></div>
  </div>
</section>
<?php page_end();
