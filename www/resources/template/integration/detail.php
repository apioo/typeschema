<?php include __DIR__ . '/../inc/header.php'; ?>
<?php
// highlight.js uses a different name for Visual Basic
$language = $type === 'visualbasic' ? 'vbnet' : $type;
?>

<section class="section hero-site">
  <div class="container">
    <p class="is-size-7 mb-2"><a href="<?php echo $url; ?>">TypeSchema</a> / <a href="<?php echo $router->getAbsolutePath([\App\Controller\Integration::class, 'show']); ?>">Integration</a></p>
    <h1 class="title is-2"><?php echo $typeName; ?> Integration</h1>
    <div class="buttons">
<?php foreach ($types as $key => $label): ?>
      <a class="button is-small<?php echo $key === $type ? ' is-link' : ''; ?>"<?php echo $key === $type ? ' aria-current="page"' : ''; ?> href="<?php echo $router->getAbsolutePath([\App\Controller\Integration::class, 'showType'], ['type' => $key]); ?>"><?php echo $label; ?></a>
<?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section site-section">
  <div class="container">
    <div class="content site-narrow"><?php echo $intro; ?></div>
    <div class="columns">
      <div class="column">
        <h2 class="title is-5">DTO</h2>
        <figure class="code-file is-auto">
          <figcaption><span>Student</span><span>generated</span></figcaption>
          <pre><code class="language-<?php echo $language; ?>"><?php echo htmlspecialchars($dto); ?></code></pre>
        </figure>
      </div>
      <div class="column">
        <h2 class="title is-5">Integration</h2>
        <figure class="code-file is-auto">
          <figcaption><span>Read and write JSON</span><span>your code</span></figcaption>
          <pre><code class="language-<?php echo $language; ?>"><?php echo htmlspecialchars($integration); ?></code></pre>
        </figure>
      </div>
    </div>
    <div class="typeschema-edit">
      <a href="https://github.com/apioo/typeschema/tree/master/www/resources/template/integration">Edit this page</a>
    </div>
  </div>
</section>

<?php include __DIR__ . '/../inc/footer.php'; ?>
