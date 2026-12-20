<?php include __DIR__ . '/inc/header.php'; ?>
<?php
$specification = $router->getAbsolutePath([\App\Controller\Specification::class, 'show']);

$overview = <<<'CODE'
{
  "import": {
    "my_ns": "file:///location.json"
  },
  "definitions": {
    "Human": {
      "type": "struct",
      "base": true,
      "properties": {
        "kind": { "type": "string" },
        "firstName": { "type": "string" },
        "location": { "type": "reference", "target": "my_ns:Location" }
      },
      "discriminator": "kind",
      "mapping": {
        "Student": "student"
      }
    },
    "Student": {
      "type": "struct",
      "parent": { "type": "reference", "target": "Human" },
      "properties": {
        "matricleNumber": { "type": "integer" }
      }
    },
    "Page": {
      "type": "struct",
      "properties": {
        "totalResults": { "type": "integer" },
        "entries": {
          "type": "array",
          "schema": { "type": "generic", "name": "T" }
        }
      }
    },
    "StudentPage": {
      "type": "struct",
      "parent": {
        "type": "reference",
        "target": "Page",
        "template": { "T": "Student" }
      }
    }
  },
  "root": "StudentPage"
}
CODE;
?>

<section class="section">
  <div class="container">
    <article class="content spec site-narrow">
      <h1 class="title">Developer</h1>
      <p class="subtitle">Guidelines on how to build a TypeSchema code generator.</p>

      <section id="principles">
        <h2>Principles</h2>
        <ul>
          <li>Every schema can be assigned to exactly one type, which is determined by the <code>type</code> keyword. A processor
            should create a fitting class for each type and a factory which creates it.</li>
          <li>All reusable types are located under <code>definitions</code>. OpenAPI documents use
            <code>/components/schemas</code> instead, so a processor may offer an option for this location.</li>
          <li>There are no nested objects. Every struct is a definition, so it has a unique name which can be used as class name.</li>
          <li>Types are referenced by name, no JSON Pointer implementation is required.</li>
          <li>Parsing only transforms JSON into objects which represent the types. References are not resolved at this step.</li>
        </ul>
      </section>

      <section id="overview">
        <h2>Overview</h2>
        <p>The following TypeSchema shows most keywords of the <a href="<?php echo $specification; ?>">specification</a>.</p>
        <pre><code class="language-json"><?php echo htmlspecialchars($overview); ?></code></pre>
      </section>

      <section id="parse-definition">
        <h2>Parse a definition type</h2>
        <p>Every entry under <code>definitions</code> is a <a href="<?php echo $specification; ?>#Definition-Types">definition type</a>.</p>
        <table>
          <thead>
            <tr><th><code>type</code></th><th>Parse</th></tr>
          </thead>
          <tbody>
            <tr><td><a href="<?php echo $specification; ?>#Definition-Type-Struct"><code>struct</code></a></td><td>Each entry of <code>properties</code> as property type, <code>parent</code> as reference, and <code>base</code>, <code>discriminator</code> and <code>mapping</code></td></tr>
            <tr><td><a href="<?php echo $specification; ?>#Definition-Type-Map"><code>map</code></a></td><td><code>schema</code> as property type</td></tr>
            <tr><td><a href="<?php echo $specification; ?>#Definition-Type-Array"><code>array</code></a></td><td><code>schema</code> as property type</td></tr>
          </tbody>
        </table>
      </section>

      <section id="parse-property">
        <h2>Parse a property type</h2>
        <p>A <a href="<?php echo $specification; ?>#Property-Types">property type</a> is used inside a definition type.</p>
        <table>
          <thead>
            <tr><th><code>type</code></th><th>Parse</th></tr>
          </thead>
          <tbody>
            <tr><td><code>string</code></td><td><code>format</code> and <code>default</code></td></tr>
            <tr><td><code>integer</code>, <code>number</code>, <code>boolean</code></td><td><code>default</code></td></tr>
            <tr><td><code>map</code>, <code>array</code></td><td><code>schema</code> as property type</td></tr>
            <tr><td><code>any</code></td><td>No additional keywords</td></tr>
            <tr><td><code>generic</code></td><td><code>name</code></td></tr>
            <tr><td><code>reference</code></td><td><code>target</code> and <code>template</code></td></tr>
          </tbody>
        </table>
        <p>Throw an exception for every other value.</p>
      </section>

      <section id="reference-resolution">
        <h2>Reference resolution</h2>
        <ol>
          <li>Read the <code>target</code> of the reference.</li>
          <li>If it contains no colon, return the type with this name from <code>definitions</code>.</li>
          <li>Otherwise split it into <code>namespace:Name</code>, load the document which <code>import</code> declares for the namespace and return the type <code>Name</code> of that document.</li>
          <li>Throw an exception if the namespace or the type does not exist.</li>
        </ol>
      </section>
    </article>

    <div class="typeschema-edit">
      <a href="https://github.com/apioo/typeschema/blob/master/www/resources/template/<?php echo pathinfo(__FILE__, PATHINFO_BASENAME); ?>">Edit this page</a>
    </div>
  </div>
</section>

<?php include __DIR__ . '/inc/footer.php'; ?>
