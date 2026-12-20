<?php include __DIR__ . '/inc/header.php'; ?>

<section class="section hero-site">
  <div class="container">
    <p class="is-size-7 mb-2">404</p>
    <h1 class="title is-2">Page not found</h1>
    <p class="subtitle is-5 site-narrow">The page you requested does not exist or has been moved.</p>
    <div class="buttons">
      <a class="button is-link" href="<?php echo $url; ?>">Go to the homepage</a>
      <a class="button" href="<?php echo $router->getAbsolutePath([\App\Controller\Specification::class, 'show']); ?>">Read the Specification</a>
    </div>
  </div>
</section>

<?php include __DIR__ . '/inc/footer.php'; ?>
