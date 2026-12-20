<?php include __DIR__ . '/inc/header.php'; ?>
<?php
$current = ((array) $parameters)['type'];

// highlight.js language of each target which does not match the target name
$languages = [
    'html' => 'xml',
    'jsonschema' => 'json',
    'jsonschema-anthropic' => 'json',
    'jsonschema-gemini' => 'json',
    'jsonschema-openai' => 'json',
    'protobuf' => 'plaintext',
    'typeschema' => 'json',
    'visualbasic' => 'vbnet',
];
$language = $languages[$current] ?? $current;
?>

<section class="section hero-site">
  <div class="container">
    <p class="is-size-7 mb-2"><a href="<?php echo $url; ?>">TypeSchema</a> / Examples</p>
    <h1 class="title is-2"><?php echo $type; ?> examples</h1>
    <p class="subtitle is-5 site-narrow">The code which is generated for the <?php echo $type; ?> target, side by side with its TypeSchema source.</p>
    <div class="buttons">
<?php foreach ($types as $key => $label): ?>
      <a class="button is-small<?php echo $key === $current ? ' is-link' : ''; ?>"<?php echo $key === $current ? ' aria-current="page"' : ''; ?> href="<?php echo $router->getAbsolutePath([\App\Controller\Example::class, 'show'], ['type' => $key]); ?>"><?php echo $label; ?></a>
<?php endforeach; ?>
    </div>
  </div>
</section>

<?php foreach ($examples as $index => $example): ?>
<section class="section site-section" id="example-<?php echo $index + 1; ?>">
  <div class="container">
    <h2 class="title is-4 mb-2"><?php echo $example->title; ?></h2>
    <p class="mb-5"><?php echo $example->description; ?></p>
    <div class="columns">
      <div class="column">
        <figure class="code-file is-auto">
          <figcaption><span>typeschema.json</span><span>Specification</span></figcaption>
          <pre><code class="language-json"><?php echo htmlspecialchars($example->schema); ?></code></pre>
        </figure>
      </div>
      <div class="column">
<?php foreach ($example->types as $code): ?>
<?php if ($code === null): ?>
        <div class="notification">This schema can not be represented by the <?php echo $type; ?> target.</div>
<?php else: ?>
<?php $files = $code instanceof \stdClass ? (array) $code : ['Output' => $code]; ?>
        <div data-tabs>
<?php if (count($files) > 1): ?>
          <div class="tabs is-small mb-3">
            <ul>
<?php foreach (array_keys($files) as $position => $fileName): ?>
              <li<?php echo $position === 0 ? ' class="is-active"' : ''; ?>><a href="#" data-tab="<?php echo $position; ?>"><?php echo htmlspecialchars((string) $fileName); ?></a></li>
<?php endforeach; ?>
            </ul>
          </div>
<?php endif; ?>
<?php foreach (array_keys($files) as $position => $fileName): ?>
          <div data-pane="<?php echo $position; ?>"<?php echo $position === 0 ? '' : ' class="is-hidden"'; ?>>
            <figure class="code-file is-auto">
              <figcaption><span><?php echo htmlspecialchars((string) $fileName); ?></span><span><?php echo $type; ?></span></figcaption>
              <pre><code class="language-<?php echo $language; ?>"><?php echo htmlspecialchars($files[$fileName]); ?></code></pre>
            </figure>
          </div>
<?php endforeach; ?>
        </div>
<?php endif; ?>
<?php endforeach; ?>
      </div>
    </div>
  </div>
</section>
<?php endforeach; ?>

<div class="container">
  <div class="typeschema-edit">
    <a href="https://github.com/apioo/typeschema/blob/master/www/resources/template/<?php echo pathinfo(__FILE__, PATHINFO_BASENAME); ?>">Edit this page</a>
  </div>
</div>

<?php include __DIR__ . '/inc/footer.php'; ?>
