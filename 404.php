<?php
require_once __DIR__ . '/inc/site.php';
if (!headers_sent()) http_response_code(404);
page_head('Page not found · TydalWorks', 'This page could not be found.');
?>
<section class="phero">
  <div class="wrap phero-in">
    <p class="eyebrow">404</p>
    <h1>That page drifted out to sea.</h1>
    <p class="lead">The address may be old or mistyped.</p>
    <div class="actions"><a class="btn btn-primary" href="<?= home_url() ?>">Back to TydalWorks</a></div>
  </div>
</section>
<?php page_foot();
