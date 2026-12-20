<?php include __DIR__ . '/inc/header.php'; ?>
<?php
// name, description, controller
$groups = [
    'Migration' => [
        'description' => 'Convert existing data or specifications into a TypeSchema.',
        'tools' => [
            ['JSON', 'Generate a schema from existing JSON data', \App\Controller\Tools\Json::class],
            ['JSON Schema', 'Migrate an existing JSON Schema to TypeSchema', \App\Controller\Tools\JsonSchema::class],
            ['OpenAPI', 'Migrate an existing OpenAPI specification to TypeSchema', \App\Controller\Tools\OpenAPI::class],
        ],
    ],
    'Generate' => [
        'description' => 'Derive information from your TypeSchema specifications.',
        'tools' => [
            ['Changelog', 'Generate a changelog between two TypeSchema versions', \App\Controller\Tools\Changelog::class],
        ],
    ],
];
?>

<section class="section hero-site">
  <div class="container">
    <h1 class="title is-2">Tools</h1>
    <p class="subtitle is-5 site-narrow">Online utilities to migrate to TypeSchema and to compare specifications.</p>
  </div>
</section>

<?php foreach ($groups as $title => $group): ?>
<section class="section site-section">
  <div class="container">
    <h2 class="title is-4"><?php echo $title; ?></h2>
    <p class="mb-5 site-narrow"><?php echo $group['description']; ?></p>
    <div class="columns is-multiline">
<?php foreach ($group['tools'] as [$name, $description, $controller]): ?>
      <div class="column is-one-third-tablet">
        <a class="box card-link" href="<?php echo $router->getAbsolutePath([$controller, 'show']); ?>">
          <span class="title is-5 is-block mb-2"><?php echo $name; ?></span>
          <span class="is-block"><?php echo $description; ?></span>
        </a>
      </div>
<?php endforeach; ?>
    </div>
  </div>
</section>
<?php endforeach; ?>

<?php include __DIR__ . '/inc/footer.php'; ?>
