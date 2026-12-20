<?php include __DIR__ . '/inc/header.php'; ?>
<?php
$libraries = [
    'csharp' => 'System.Text.Json',
    'go' => 'encoding/json',
    'java' => 'Jackson',
    'php' => 'psx/schema',
    'python' => 'Pydantic',
    'rust' => 'Serde',
    'typescript' => 'Native JSON',
    'visualbasic' => 'System.Text.Json',
];
?>

<section class="section hero-site">
  <div class="container">
    <h1 class="title is-2">Integration</h1>
    <p class="subtitle is-5 site-narrow">How to work with the generated DTOs: read raw JSON data into a DTO and transform the DTO back into raw JSON data.</p>
    <p class="site-narrow">Since the generator uses mostly standard or well-known libraries most developers should be familiar with this process.</p>
  </div>
</section>

<section class="section site-section">
  <div class="container">
    <h2 class="title is-4">Choose your language</h2>
    <div class="columns is-multiline">
<?php foreach ($types as $key => $label): ?>
      <div class="column is-half-tablet is-one-quarter-desktop">
        <a class="box card-link" href="<?php echo $router->getAbsolutePath([\App\Controller\Integration::class, 'showType'], ['type' => $key]); ?>">
          <span class="title is-5 is-block mb-1"><?php echo $label; ?></span>
<?php if (isset($libraries[$key])): ?>
          <span class="is-size-7 has-text-grey"><?php echo $libraries[$key]; ?></span>
<?php endif; ?>
        </a>
      </div>
<?php endforeach; ?>
    </div>
    <div class="typeschema-edit">
      <a href="https://github.com/apioo/typeschema/blob/master/www/resources/template/<?php echo pathinfo(__FILE__, PATHINFO_BASENAME); ?>">Edit this page</a>
    </div>
  </div>
</section>

<?php include __DIR__ . '/inc/footer.php'; ?>
