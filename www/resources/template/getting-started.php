<?php include __DIR__ . '/inc/header.php'; ?>
<?php
$schema = file_get_contents(__DIR__ . '/../examples/reference.json');

$action = <<<'CODE'
- uses: actions/checkout@v4
- uses: apioo/typeschema-generator-action@v1
  with:
    format: 'typescript'
    source: './typeschema.json'
    output: './output'
CODE;

$docker = <<<'CODE'
# place your typeschema.json in the output/ folder
docker run --rm \
  -v "$(pwd)/output:/usr/src/typeschema/output" \
  -e FORMAT=typescript \
  apiootech/typeschema-generator
CODE;

$cli = <<<'CODE'
sdkgen generate model-typescript typeschema.json ./output
CODE;

$methods = [
    'sandbox' => 'Sandbox',
    'action' => 'GitHub Action',
    'docker' => 'Docker',
    'cli' => 'CLI',
];
?>

<section class="section hero-site">
  <div class="container">
    <h1 class="title is-2">Getting Started</h1>
    <p class="subtitle is-5 site-narrow">From your first schema to generated code in three steps.</p>
  </div>
</section>

<section class="section site-section">
  <div class="container">
    <h2 class="title is-4">1. Write a schema</h2>
    <p class="mb-4 site-narrow">Create a file <code>typeschema.json</code>. Every type is an entry under <code>definitions</code>, and
      <code>root</code> names the main type. This one describes a student with a faculty.</p>
    <div class="site-narrow">
      <figure class="code-file is-auto">
        <figcaption><span>typeschema.json</span></figcaption>
        <pre><code class="language-json"><?php echo htmlspecialchars($schema); ?></code></pre>
      </figure>
    </div>
  </div>
</section>

<section class="section site-section">
  <div class="container">
    <h2 class="title is-4">2. Generate code</h2>
    <p class="mb-4 site-narrow">Choose how you want to run the code generator. The examples generate TypeScript.</p>
    <div class="site-narrow" data-tabs>
      <div class="tabs">
        <ul>
<?php foreach ($methods as $key => $label): ?>
          <li<?php echo $key === 'sandbox' ? ' class="is-active"' : ''; ?>><a href="#" data-tab="<?php echo $key; ?>"><?php echo $label; ?></a></li>
<?php endforeach; ?>
        </ul>
      </div>
      <div class="content" data-pane="sandbox">
        <p>Paste your schema into the <a href="https://sandbox.sdkgen.app/">Sandbox</a> and generate code in the browser, without installing anything.</p>
      </div>
      <div class="content is-hidden" data-pane="action">
        <p>Generate the code in your GitHub workflow with the <a href="https://github.com/apioo/typeschema-generator-action">TypeSchema generator action</a>.
          Note that the action deletes all files in the output folder before it generates the code.</p>
        <pre><code class="language-yaml"><?php echo htmlspecialchars($action); ?></code></pre>
      </div>
      <div class="content is-hidden" data-pane="docker">
        <p>Run the <a href="https://hub.docker.com/r/apiootech/typeschema-generator">Docker image</a>, the code is written into the same folder.</p>
        <pre><code class="language-bash"><?php echo htmlspecialchars($docker); ?></code></pre>
      </div>
      <div class="content is-hidden" data-pane="cli">
        <p>Download the <a href="https://github.com/apioo/sdkgen-cli">SDKgen CLI</a> from its
          <a href="https://github.com/apioo/sdkgen-cli/releases">release page</a>, put the binary on your <code>PATH</code> and rename it
          to <code>sdkgen</code>. Then run it in the folder of your schema.</p>
        <pre><code class="language-bash"><?php echo htmlspecialchars($cli); ?></code></pre>
        <p>The CLI sends your schema to the <a href="https://sdkgen.app/">SDKgen</a> service. It works without an account, though with a
          stricter rate limit. Use <code>model-</code> followed by the language, e.g. <code>model-java</code>, to generate the types.</p>
      </div>
    </div>
  </div>
</section>

<section class="section site-section">
  <div class="container">
    <h2 class="title is-4">3. Use the types</h2>
    <p class="mb-4 site-narrow">The <a href="<?php echo $router->getAbsolutePath([\App\Controller\Integration::class, 'show']); ?>">integration guides</a> show how to read JSON into the generated types and write it back.</p>
    <div class="buttons">
      <a class="button is-link" href="<?php echo $router->getAbsolutePath([\App\Controller\Specification::class, 'show']); ?>">Read the Specification</a>
      <a class="button" href="<?php echo $router->getAbsolutePath([\App\Controller\TypeMapping::class, 'show']); ?>">Type Mapping</a>
    </div>
    <div class="typeschema-edit">
      <a href="https://github.com/apioo/typeschema/blob/master/www/resources/template/<?php echo pathinfo(__FILE__, PATHINFO_BASENAME); ?>">Edit this page</a>
    </div>
  </div>
</section>

<?php include __DIR__ . '/inc/footer.php'; ?>
