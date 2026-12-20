<?php include __DIR__ . '/inc/header.php'; ?>
<?php
$specification = $router->getAbsolutePath([\App\Controller\Specification::class, 'show']);

$contents = [
    'origin' => '1. Origin',
    'evolution' => '2. Evolution',
    'type-safety' => '3. Type safety',
    'design' => '4. Design principles',
    'json-schema' => '5. Relation to JSON Schema',
    'feedback' => '6. Feedback',
];

// period, title, description
$milestones = [
    ['2019', 'A subset of JSON Schema', 'The format started under the name TypeJsonSchema and restricted JSON Schema to keywords with a deterministic meaning. It was soon renamed to TypeSchema, and every TypeSchema document was still a valid JSON Schema.'],
    ['2019 &ndash; 2020', 'Concepts for data models', 'Generics and imports of other documents were added, and JSON Pointer syntax was removed from references. An <code>extends</code> keyword made inheritance explicit.'],
    ['2024', 'An independent type system', 'The specification was redesigned around explicit types such as <code>struct</code>, <code>map</code>, <code>array</code> and <code>reference</code>. Inheritance and polymorphism are expressed through <code>parent</code>, <code>discriminator</code> and <code>mapping</code>. Compatibility with JSON Schema was given up in favour of an unambiguous model, which TypeSchema also uses to describe itself.'],
];
?>

<section class="section">
  <div class="container">
    <div class="columns is-variable is-6">
      <aside class="column is-3">
        <nav class="menu spec-toc" aria-label="Table of contents">
          <p class="menu-label">Contents</p>
          <ul class="menu-list">
<?php foreach ($contents as $anchor => $label): ?>
            <li><a href="#<?php echo $anchor; ?>"><?php echo $label; ?></a></li>
<?php endforeach; ?>
          </ul>
        </nav>
      </aside>

      <div class="column is-9">
        <article class="content spec">
          <h1 class="title">History</h1>
          <p class="subtitle">Why TypeSchema exists and how it has evolved.</p>

          <section id="origin">
            <h2>1. Origin</h2>
            <p>TypeSchema originates from the development of a code generator for Swagger/OpenAPI. This work exposed
              a number of <a href="https://chriskapp.medium.com/discussion-about-json-payloads-and-code-generation-8d60bc8fd94e">problems with JSON payloads</a>
              which a <a href="https://chriskapp.medium.com/the-benefits-of-code-generation-and-the-problems-of-the-openapi-spec-ec8d75669e04">code generator</a>
              has to solve in order to produce clean code.</p>
            <p>Most of these problems are not specific to a single generator. They result from describing data with a
              language which was designed for a different purpose. The solutions therefore grew into a separate
              specification which describes JSON payloads and is optimized for code generation.</p>
          </section>

          <section id="evolution">
            <h2>2. Evolution</h2>
            <p>The specification has moved step by step from constraining JSON documents towards modelling types.</p>
            <table>
              <thead>
                <tr><th>Period</th><th>Development</th></tr>
              </thead>
              <tbody>
<?php foreach ($milestones as [$period, $title, $description]): ?>
                <tr>
                  <td><?php echo $period; ?></td>
                  <td><strong><?php echo $title; ?></strong><br><?php echo $description; ?></td>
                </tr>
<?php endforeach; ?>
              </tbody>
            </table>
          </section>

          <section id="type-safety">
            <h2>3. Type safety</h2>
            <p>Programming languages show a clear trend towards type safety. Java, C# and Go are statically typed by
              design, while dynamic languages have added support for type declarations: PHP, Python and Ruby offer
              type hints or signatures, and <a href="https://www.typescriptlang.org/">TypeScript</a> brings static types to JavaScript.</p>
            <p>The main reason is that typed applications make defects easier to find and to prevent. Code accesses
              explicitly declared properties, so if a schema changes and a property no longer exists, this is reported
              as an error before it reaches production.</p>
            <p>TypeSchema supports this approach by generating clean data transfer objects (DTOs) which represent the
              JSON payloads of an application.</p>
          </section>

          <section id="design">
            <h2>4. Design principles</h2>
            <p>The thought model of TypeSchema fits classical object-oriented languages like Java, C#, PHP or TypeScript.
              Languages with a different approach are supported as well: the code generator translates a concept into
              the means of the target language. Go, for example, has no inheritance, so all inherited properties are
              copied into the structure.</p>
            <ul>
              <li><strong>Data modelling:</strong> TypeSchema is designed to describe data structures.</li>
              <li><strong>Object-oriented concepts:</strong> inheritance, polymorphism and generics are part of the <a href="<?php echo $specification; ?>">specification</a>.</li>
              <li><strong>Code first:</strong> a TypeSchema can be derived from existing classes through reflection, without additional annotations.</li>
              <li><strong>No validation:</strong> there are no keywords to constrain or validate data.</li>
            </ul>
          </section>

          <section id="json-schema">
            <h2>5. Relation to JSON Schema</h2>
            <p>JSON Schema is a <a href="https://modern-json-schema.com/json-schema-is-a-constraint-system">constraint system</a>
              designed to validate JSON data. TypeSchema is a type system designed to model data, from which code can be generated.</p>

            <h3>Types must be known without data</h3>
            <p>JSON Schema requires no keywords at all: <code>{}</code> is a valid schema which allows every value, and
              keywords apply depending on the actual data. A schema can therefore often only be interpreted together
              with that data. A code generator, however, has to determine a concrete type from the schema alone.</p>

            <h3>No validation logic</h3>
            <p>Keywords such as <code>dependencies</code>, <code>not</code> or <code>if/then/else</code> express logic
              which a type declaration does not need, and which makes code generators considerably harder to build.</p>

            <h3>References by name</h3>
            <p>JSON Schema references a type through a JSON Pointer, TypeSchema simply by its name. Types of other
              documents are only available if they are explicitly declared through <code>import</code>.</p>
            <div class="columns">
              <div class="column">
                <figure class="code-file">
                  <figcaption><span>JSON Schema</span></figcaption>
                  <pre><code class="language-json">{
  "$ref": "#/definitions/Student"
}</code></pre>
                </figure>
              </div>
              <div class="column">
                <figure class="code-file">
                  <figcaption><span>TypeSchema</span></figcaption>
                  <pre><code class="language-json">{
  "type": "reference",
  "target": "Student"
}</code></pre>
                </figure>
              </div>
            </div>
          </section>

          <section id="feedback">
            <h2>6. Feedback</h2>
            <p>If you encounter a problem with the generated code, please create an issue in our
              <a href="https://github.com/apioo/typeschema">repository</a>. For questions regarding the project you can
              also <a href="https://www.apioo.de/en/contact">contact us</a> directly.</p>
          </section>
        </article>

        <div class="typeschema-edit">
          <a href="https://github.com/apioo/typeschema/blob/master/www/resources/template/<?php echo pathinfo(__FILE__, PATHINFO_BASENAME); ?>">Edit this page</a>
        </div>
      </div>
    </div>
  </div>
</section>

<?php include __DIR__ . '/inc/footer.php'; ?>
