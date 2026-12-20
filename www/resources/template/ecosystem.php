<?php include __DIR__ . '/inc/header.php'; ?>
<?php
// name, description, link label, link
$projects = [
    ['TypeHub', 'A service to manage and share TypeSchema specifications', 'Visit TypeHub', 'https://typehub.cloud/'],
    ['TypeAPI', 'An OpenAPI alternative to describe REST APIs for type-safe code generation', 'Visit TypeAPI', 'https://typeapi.org/'],
    ['SDKgen', 'A service to generate client SDKs', 'Visit SDKgen', 'https://sdkgen.app/'],
];

// language, repository, package manager, package
$models = [
    ['C#', 'csharp', 'NuGet', 'https://www.nuget.org/packages/TypeSchema.Model/'],
    ['Go', 'go', null, null],
    ['Java', 'java', 'Maven', 'https://central.sonatype.com/artifact/org.typeschema/model'],
    ['JavaScript', 'javascript', 'NPM', 'https://www.npmjs.com/package/typeschema-model'],
    ['PHP', 'php', 'Packagist', 'https://packagist.org/packages/typeschema/model'],
    ['Python', 'python', 'PyPI', 'https://pypi.org/project/typeschema-model/'],
];

$reflections = [
    ['Java', 'java', 'Maven', 'https://central.sonatype.com/artifact/org.typeschema/reflection'],
    ['PHP', 'php', 'Packagist', 'https://packagist.org/packages/typeschema/reflection'],
];

$libraries = [
    'Models' => [
        'repository' => 'typeschema-model-',
        'description' => 'Auto-generated models of the TypeSchema meta specification which describes itself. These models can be used to parse or generate a TypeSchema specification.',
        'entries' => $models,
    ],
    'Reflection' => [
        'repository' => 'typeschema-reflection-',
        'description' => 'The reflection libraries help to automatically generate a TypeSchema specification based on a class. They use the reflection mechanism of each language to inspect the class and create the fitting specification.',
        'entries' => $reflections,
    ],
];

// name, description, repository, link label, link
$integrations = [
    ['Docker', 'Run the code generator inside a container', 'typeschema-generator', 'Docker Hub', 'https://hub.docker.com/r/apiootech/typeschema-generator'],
    ['GitHub Action', 'Run the code generator inside your GitHub workflow', 'typeschema-generator-action', 'Marketplace', 'https://github.com/marketplace/actions/typeschema-code-generator'],
];
?>

<section class="section hero-site">
  <div class="container">
    <h1 class="title is-2">Ecosystem</h1>
    <p class="subtitle is-5 site-narrow">Libraries, integrations and other projects related to TypeSchema.</p>
  </div>
</section>

<section class="section site-section">
  <div class="container">
    <h2 class="title is-4">Projects</h2>
    <div class="columns">
<?php foreach ($projects as [$name, $description, $label, $link]): ?>
      <div class="column">
        <div class="box entry">
          <h3 class="title is-5 mb-2"><?php echo $name; ?></h3>
          <p class="mb-4"><?php echo $description; ?></p>
          <a href="<?php echo $link; ?>"><?php echo $label; ?> &rarr;</a>
        </div>
      </div>
<?php endforeach; ?>
    </div>
  </div>
</section>

<?php foreach ($libraries as $title => $library): ?>
<section class="section site-section">
  <div class="container">
    <h2 class="title is-4"><?php echo $title; ?></h2>
    <p class="mb-5 site-narrow"><?php echo $library['description']; ?></p>
    <div class="table-container">
      <table class="table is-fullwidth is-hoverable is-equal-columns">
        <thead>
          <tr><th>Language</th><th>Source</th><th>Package</th></tr>
        </thead>
        <tbody>
<?php foreach ($library['entries'] as [$language, $repository, $manager, $package]): ?>
          <tr>
            <td><?php echo $language; ?></td>
            <td><a href="https://github.com/apioo/<?php echo $library['repository'] . $repository; ?>">GitHub</a></td>
            <td><?php if ($package !== null): ?><a href="<?php echo $package; ?>"><?php echo $manager; ?></a><?php else: ?>&ndash;<?php endif; ?></td>
          </tr>
<?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</section>
<?php endforeach; ?>

<section class="section site-section">
  <div class="container">
    <h2 class="title is-4">Integration</h2>
    <p class="mb-5 site-narrow">Options to integrate the code generator. For more advanced integration options you can also take a look at the <a href="https://sdkgen.app/">SDKgen</a> project.</p>
    <div class="columns">
<?php foreach ($integrations as [$name, $description, $repository, $label, $link]): ?>
      <div class="column">
        <div class="box entry">
          <h3 class="title is-5 mb-2"><?php echo $name; ?></h3>
          <p class="mb-4"><?php echo $description; ?></p>
          <p><a href="<?php echo $link; ?>"><?php echo $label; ?> &rarr;</a> <a class="ml-4" href="https://github.com/apioo/<?php echo $repository; ?>">GitHub &rarr;</a></p>
        </div>
      </div>
<?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section site-section">
  <div class="container">
    <h2 class="title is-4">Frontend</h2>
    <div class="columns">
      <div class="column is-half">
        <div class="box entry">
          <h3 class="title is-5 mb-2">ngx-typeschema-editor</h3>
          <p class="mb-4">An Angular component to visually edit a TypeSchema</p>
          <a href="https://www.npmjs.com/package/ngx-typeschema-editor">NPM &rarr;</a>
        </div>
      </div>
    </div>
    <div class="typeschema-edit">
      <a href="https://github.com/apioo/typeschema/blob/master/www/resources/template/<?php echo pathinfo(__FILE__, PATHINFO_BASENAME); ?>">Edit this page</a>
    </div>
  </div>
</section>

<?php include __DIR__ . '/inc/footer.php'; ?>
