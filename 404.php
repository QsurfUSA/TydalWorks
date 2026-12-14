<?php
declare(strict_types=1);
require __DIR__ . '/inc/site.php';
http_response_code(404);
page_start('Not found · TydalWorks', 'Page not found.');
?>
<section class="band"><div class="wrap"><h1>Page not found</h1><p class="lead">That page isn't here. Try the <a href="/">home page</a> or the <a href="/products/">products</a>.</p></div></section>
<?php page_end();
