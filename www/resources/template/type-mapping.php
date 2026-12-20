<?php include __DIR__ . '/inc/header.php'; ?>
<?php
$languages = ['C#', 'Go', 'Java', 'PHP', 'Python', 'Rust', 'TypeScript'];

// types as produced by the code generator, in the order of the languages above
$types = [
    'string' => ['string', 'string', 'String', 'string', 'str', 'String', 'string'],
    'string, date' => ['DateOnly', 'string', 'LocalDate', 'LocalDate', 'datetime.date', 'chrono::NaiveDate', 'string'],
    'string, date-time' => ['DateTime', 'string', 'OffsetDateTime', 'OffsetDateTime', 'datetime.datetime', 'chrono::DateTime<FixedOffset>', 'string'],
    'string, time' => ['TimeOnly', 'string', 'LocalTime', 'LocalTime', 'datetime.time', 'chrono::NaiveTime', 'string'],
    'integer' => ['int', 'int', 'Integer', 'int', 'int', 'i64', 'number'],
    'number' => ['double', 'float64', 'Double', 'float', 'float', 'f64', 'number'],
    'boolean' => ['bool', 'bool', 'Boolean', 'bool', 'bool', 'bool', 'boolean'],
    'array' => ['List<T>', '[]T', 'List<T>', 'array', 'list[T]', 'Vec<T>', 'Array<T>'],
    'map' => ['Dictionary<string, T>', 'map[string]T', 'Map<String, T>', 'PSX\Record\Record', 'dict[str, T]', 'HashMap<String, T>', 'Record<string, T>'],
    'any' => ['object', 'any', 'Object', 'mixed', 'Any', 'serde_json::Value', 'any'],
];
?>

<section class="section hero-site">
  <div class="container">
    <h1 class="title is-2">Type Mapping</h1>
    <p class="subtitle is-5 site-narrow">The native type which the code generator uses for each TypeSchema type.</p>
  </div>
</section>

<section class="section site-section">
  <div class="container">
    <div class="table-container">
      <table class="table is-fullwidth is-hoverable is-size-7">
        <thead>
          <tr>
            <th>TypeSchema</th>
<?php foreach ($languages as $language): ?>
            <th><?php echo $language; ?></th>
<?php endforeach; ?>
          </tr>
        </thead>
        <tbody>
<?php foreach ($types as $type => $mapping): ?>
          <tr>
            <th><?php echo $type; ?></th>
<?php foreach ($mapping as $native): ?>
            <td><code><?php echo htmlspecialchars($native); ?></code></td>
<?php endforeach; ?>
          </tr>
<?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <p class="site-narrow">Namespaces are shortened and <code>T</code> stands for the type of the items. Every <code>struct</code> becomes
      a class, struct or interface of its own, and a <code>reference</code> uses the name of that type. How optional values are
      expressed depends on the language, see the <a href="<?php echo $router->getAbsolutePath([\App\Controller\Example::class, 'show'], ['type' => 'typescript']); ?>">examples</a>.</p>
    <div class="typeschema-edit">
      <a href="https://github.com/apioo/typeschema/blob/master/www/resources/template/<?php echo pathinfo(__FILE__, PATHINFO_BASENAME); ?>">Edit this page</a>
    </div>
  </div>
</section>

<?php include __DIR__ . '/inc/footer.php'; ?>
