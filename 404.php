<?php
require_once __DIR__ . '/inc/site.php';
if (!headers_sent()) http_response_code(404);
page_head('Page not found · TydalWorks', 'This page could not be found.');
?>
<section class="phero phero-center">
  <div class="wrap">
    <p class="eyebrow">404</p>
    <h1>That page drifted out to sea.</h1>
    <p class="lead">The address may be old or mistyped. Try one of these instead.</p>
    <div class="actions actions-center">
      <a class="btn btn-primary" href="<?= home_url() ?>">TydalWorks home</a>
      <a class="btn btn-ghost" href="<?= page_url('products') ?>">All products</a>
      <a class="btn btn-ghost" href="<?= page_url('contact') ?>">Contact</a>
    </div>
  </div>
</section>
<?php page_foot();
