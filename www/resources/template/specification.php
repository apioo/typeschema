<?php include __DIR__ . '/inc/header.php'; ?>
<?php
// renders a JSON syntax example, placeholders like [[Label|anchor]] become links inside the page
$syntax = function (string $code): string {
    $html = preg_replace_callback('/("[^"]*")(\s*:)?|\b(true|false)\b/', function (array $match): string {
        if (isset($match[3])) {
            return '<span class="hljs-literal">' . $match[3] . '</span>';
        }

        $class = isset($match[2]) ? 'hljs-attr' : 'hljs-string';
        return '<span class="' . $class . '">' . $match[1] . '</span>' . ($match[2] ?? '');
    }, htmlspecialchars($code, ENT_NOQUOTES));

    $html = preg_replace('/\[\[([^|\]]+)\|([^\]]+)\]\]/', '<a href="#$2">$1</a>', $html);

    return '<pre><code class="nohighlight">' . $html . '</code></pre>';
};

$contents = [
    'Introduction' => ['1. Introduction', []],
    'Design' => ['2. Design', []],
    'Definition-Types' => ['3. Definition Types', [
        'Definition-Type-Struct' => '3.1 Struct',
        'Definition-Type-Map' => '3.2 Map',
        'Definition-Type-Array' => '3.3 Array',
    ]],
    'Property-Types' => ['4. Property Types', [
        'Property-Type-String' => '4.1 String',
        'Property-Type-Integer' => '4.2 Integer',
        'Property-Type-Number' => '4.3 Number',
        'Property-Type-Boolean' => '4.4 Boolean',
        'Property-Type-Map' => '4.5 Map',
        'Property-Type-Array' => '4.6 Array',
        'Property-Type-Any' => '4.7 Any',
        'Property-Type-Generic' => '4.8 Generic',
        'Property-Type-Reference' => '4.9 Reference',
    ]],
    'Import' => ['5. Import', []],
    'Root' => ['6. Root', []],
    'Version' => ['7. Version History', []],
];
?>

<section class="section">
  <div class="container">
    <div class="columns is-variable is-6">
      <aside class="column is-3">
        <nav class="menu spec-toc" aria-label="Table of contents">
          <p class="menu-label">Contents</p>
          <ul class="menu-list">
<?php foreach ($contents as $anchor => [$label, $children]): ?>
            <li><a href="#<?php echo $anchor; ?>"><?php echo $label; ?></a>
<?php if ($children): ?>
              <ul>
<?php foreach ($children as $childAnchor => $childLabel): ?>
                <li><a href="#<?php echo $childAnchor; ?>"><?php echo $childLabel; ?></a></li>
<?php endforeach; ?>
              </ul>
<?php endif; ?>
            </li>
<?php endforeach; ?>
          </ul>
        </nav>
      </aside>

      <div class="column is-9">
        <article class="content spec">
          <h1 class="title">Specification</h1>
          <p class="subtitle">A JSON specification to describe data models.</p>
          <p class="is-size-7">Version <?php echo $version; ?> &middot; <a href="https://github.com/apioo/typeschema/blob/master/specification/typeschema.json">Machine-readable definition (typeschema.json)</a> &middot;
            <a href="<?php echo $router->getAbsolutePath([\App\Controller\TypeMapping::class, 'show']); ?>">Type mapping</a></p>

          <section id="Introduction">
            <h2>1. Introduction</h2>
            <p>
              This document describes the <a href="https://app.typehub.cloud/d/typehub/typeschema">TypeSchema specification</a>.
              TypeSchema is a JSON format to model data structures. It abstracts common OOP concepts like inheritance, polymorphism and generics
              into a simple and deterministic JSON format which can be transformed into code for many different programming languages.
              The main use case of TypeSchema is to describe data models, it is not designed to validate JSON structures. A data model
              described in TypeSchema can be used as single source of truth, which can be used across many different environments.
            </p>
          </section>

          <section id="Design">
            <h2>2. Design</h2>
            <p>
              TypeSchema distinguishes between two types, a <a href="#Definition-Types">Definition-Type</a> and a <a href="#Property-Types">Property-Type</a>.
              A Definition-Type is an entry under the <code>definitions</code> keyword and a Property-Type can only be used inside such a Definition-Type.
              The following example illustrates how the <a href="#Definition-Types">Definition-Types</a> and <a href="#Property-Types">Property-Types</a> are nested.
            </p>
<?php echo $syntax(<<<'CODE'
{
    "definitions": {
        "TypeA": {
            "type": "struct",
            "properties": {
                "PropertyA": { [[Property-Type|Property-Types]] }
            }
        },
        "TypeB": {
            "type": "map",
            "schema": { [[Property-Type|Property-Types]] }
        },
        "TypeC": { [[Definition-Type|Definition-Types]] }
    },
    "root": "TypeA"
}
CODE); ?>
          </section>

          <section id="Definition-Types">
            <h2>3. Definition Types</h2>
            <p>Every definition type can contain the following properties.</p>
            <table>
              <thead>
                <tr><th>Property</th><th>Description</th></tr>
              </thead>
              <tbody>
                <tr><td><code>description</code></td><td>A short text which explains the purpose of this definition.</td></tr>
                <tr><td><code>deprecated</code></td><td>If <code>true</code>, this definition is outdated and should no longer be used.</td></tr>
              </tbody>
            </table>

            <div id="Definition-Type-Struct">
              <h3>3.1 <code>struct</code></h3>
              <p>A struct represents a class/structure with a fixed set of defined properties.</p>
<?php echo $syntax(<<<'CODE'
{
    "type": "struct",
    "parent": { [[Reference-Type|Property-Type-Reference]] },
    "base": true,
    "properties": {
        "PropertyA": { [[Property-Type|Property-Types]] }
    },
    "discriminator": "type",
    "mapping": {
        "CatType": "cat",
        "DogType": "dog"
    }
}
CODE); ?>
              <table>
                <thead>
                  <tr><th>Property</th><th>Description</th></tr>
                </thead>
                <tbody>
                  <tr>
                    <td><code>parent</code></td>
                    <td>Defines a parent type for this structure. Some programming languages like Go do not support the concept of an <code>extends</code>, in this case the code
                      generator simply copies all properties into this structure.</td>
                  </tr>
                  <tr>
                    <td><code>base</code></td>
                    <td>Indicates whether this is a base structure, default is <code>false</code>. If <code>true</code> the structure is used as a base type, this means it is not possible
                      to create an instance from this structure.</td>
                  </tr>
                  <tr>
                    <td><code>properties</code></td>
                    <td>Contains a map where the key is the property name and the value must be a <a href="#Property-Types">Property-Type</a>.</td>
                  </tr>
                  <tr>
                    <td><code>discriminator</code></td>
                    <td>Optional the property name of a discriminator property. This should be only used in case this is also a base structure.</td>
                  </tr>
                  <tr>
                    <td><code>mapping</code></td>
                    <td>In case a discriminator is configured it is required to configure a mapping. The mapping is a map where the key is the type name and the value the actual discriminator type value.</td>
                  </tr>
                </tbody>
              </table>
            </div>

            <div id="Definition-Type-Map">
              <h3>3.2 <code>map</code></h3>
              <p>A map represents a map/dictionary with variable key/value entries of the same type.</p>
<?php echo $syntax(<<<'CODE'
{
    "type": "map",
    "schema": { [[Property-Type|Property-Types]] }
}
CODE); ?>
              <table>
                <thead>
                  <tr><th>Property</th><th>Description</th></tr>
                </thead>
                <tbody>
                  <tr>
                    <td><code>schema</code></td>
                    <td>The <a href="#Property-Types">Property-Type</a> which defines the value of the map.</td>
                  </tr>
                </tbody>
              </table>
            </div>

            <div id="Definition-Type-Array">
              <h3>3.3 <code>array</code></h3>
              <p>An array represents an array/list with variable entries of the same type.</p>
<?php echo $syntax(<<<'CODE'
{
    "type": "array",
    "schema": { [[Property-Type|Property-Types]] }
}
CODE); ?>
              <table>
                <thead>
                  <tr><th>Property</th><th>Description</th></tr>
                </thead>
                <tbody>
                  <tr>
                    <td><code>schema</code></td>
                    <td>The <a href="#Property-Types">Property-Type</a> which defines the entry of the array.</td>
                  </tr>
                </tbody>
              </table>
            </div>
          </section>

          <section id="Property-Types">
            <h2>4. Property Types</h2>
            <p>Every property type can contain the following properties.</p>
            <table>
              <thead>
                <tr><th>Property</th><th>Description</th></tr>
              </thead>
              <tbody>
                <tr><td><code>description</code></td><td>A short text which explains the purpose of this property.</td></tr>
                <tr><td><code>deprecated</code></td><td>If <code>true</code>, this property is outdated and should no longer be used.</td></tr>
                <tr><td><code>nullable</code></td><td>If <code>true</code>, the value of this property can also be <code>null</code>.</td></tr>
                <tr><td><code>default</code></td><td>The value to use if the property is not provided. Only available for <code>string</code>, <code>integer</code>, <code>number</code> and <code>boolean</code>.</td></tr>
              </tbody>
            </table>

            <div id="Property-Type-String">
              <h3>4.1 <code>string</code></h3>
<?php echo $syntax(<<<'CODE'
{
    "type": "string",
    "format": "date-time"
}
CODE); ?>
              <table>
                <thead>
                  <tr><th>Property</th><th>Description</th></tr>
                </thead>
                <tbody>
                  <tr>
                    <td><code>format</code></td>
                    <td>Optional describes the format of the string. Supported are the following types: <code>date</code>, <code>date-time</code> and <code>time</code>.
                      A code generator may use a fitting data type to represent such a format, if not supported it should fall back to a string.</td>
                  </tr>
                </tbody>
              </table>
            </div>

            <div id="Property-Type-Integer">
              <h3>4.2 <code>integer</code></h3>
<?php echo $syntax(<<<'CODE'
{
    "type": "integer"
}
CODE); ?>
            </div>

            <div id="Property-Type-Number">
              <h3>4.3 <code>number</code></h3>
<?php echo $syntax(<<<'CODE'
{
    "type": "number"
}
CODE); ?>
            </div>

            <div id="Property-Type-Boolean">
              <h3>4.4 <code>boolean</code></h3>
<?php echo $syntax(<<<'CODE'
{
    "type": "boolean"
}
CODE); ?>
            </div>

            <div id="Property-Type-Map">
              <h3>4.5 <code>map</code></h3>
              <p>A map represents a map/dictionary with variable key/value entries of the same type.
                The code generator uses the native map/dictionary type of the programming language.</p>
<?php echo $syntax(<<<'CODE'
{
    "type": "map",
    "schema": { [[Property-Type|Property-Types]] }
}
CODE); ?>
              <table>
                <thead>
                  <tr><th>Property</th><th>Description</th></tr>
                </thead>
                <tbody>
                  <tr>
                    <td><code>schema</code></td>
                    <td>The <a href="#Property-Types">Property-Type</a> which defines the value of the map.</td>
                  </tr>
                </tbody>
              </table>
            </div>

            <div id="Property-Type-Array">
              <h3>4.6 <code>array</code></h3>
              <p>An array represents an array/list with variable entries of the same type.
                The code generator uses the native array/list type of the programming language.</p>
<?php echo $syntax(<<<'CODE'
{
    "type": "array",
    "schema": { [[Property-Type|Property-Types]] }
}
CODE); ?>
              <table>
                <thead>
                  <tr><th>Property</th><th>Description</th></tr>
                </thead>
                <tbody>
                  <tr>
                    <td><code>schema</code></td>
                    <td>The <a href="#Property-Types">Property-Type</a> which defines the entry of the array.</td>
                  </tr>
                </tbody>
              </table>
            </div>

            <div id="Property-Type-Any">
              <h3>4.7 <code>any</code></h3>
<?php echo $syntax(<<<'CODE'
{
    "type": "any"
}
CODE); ?>
            </div>

            <div id="Property-Type-Generic">
              <h3>4.8 <code>generic</code></h3>
<?php echo $syntax(<<<'CODE'
{
    "type": "generic",
    "name": "T"
}
CODE); ?>
              <table>
                <thead>
                  <tr><th>Property</th><th>Description</th></tr>
                </thead>
                <tbody>
                  <tr>
                    <td><code>name</code></td>
                    <td>The name of the generic, it is recommended to use common generic names like <code>T</code> or <code>TValue</code>. These generics
                      can then be replaced on usage with a concrete type through the <code>template</code> property at a <a href="#Property-Type-Reference">reference</a>.</td>
                  </tr>
                </tbody>
              </table>
            </div>

            <div id="Property-Type-Reference">
              <h3>4.9 <code>reference</code></h3>
<?php echo $syntax(<<<'CODE'
{
    "type": "reference",
    "target": "TypeB",
    "template": {
        "T": "TypeC"
    }
}
CODE); ?>
              <table>
                <thead>
                  <tr><th>Property</th><th>Description</th></tr>
                </thead>
                <tbody>
                  <tr>
                    <td><code>target</code></td>
                    <td>The target type, this must be a key which is available under the <code>definitions</code> keyword.</td>
                  </tr>
                  <tr>
                    <td><code>template</code></td>
                    <td>A map where the key is the name of the generic and the value must point to a key under the <code>definitions</code> keyword.
                      This can be used in case the target points to a type which contains generics, then it is possible to replace those generics
                      with a concrete type.</td>
                  </tr>
                </tbody>
              </table>
            </div>
          </section>

          <section id="Import">
            <h2>5. Import</h2>
            <p>Optionally it is possible to import other TypeSchema documents through the <code>import</code> keyword. It contains a map
              where the key is the namespace and the value points to a remote document. The value is a URL and a code generator should
              support at least the following schemes: <code>file</code>, <code>http</code>, <code>https</code>.</p>
<?php echo $syntax(<<<'CODE'
{
    "import": {
        "MyNamespace": "file:///my_schema.json"
    }
}
CODE); ?>
            <p>Inside a reference it is then possible to reuse all types under the namespace which are defined at the remote document i.e.:</p>
<?php echo $syntax(<<<'CODE'
{
    "type": "reference",
    "target": "MyNamespace:MyType"
}
CODE); ?>
          </section>

          <section id="Root">
            <h2>6. Root</h2>
            <p>In some circumstances a parser needs to know the root type of your specification, through the <code>root</code>
              keyword it is possible to define such a root type.</p>
<?php echo $syntax(<<<'CODE'
{
    "definitions": {
        "TypeA": { ... }
    },
    "root": "TypeA"
}
CODE); ?>
          </section>

          <section id="Version">
            <h2>7. Version History</h2>
            <p>The current version of the specification is <strong><?php echo $version; ?></strong>. TypeSchema describes itself in
              <a href="https://github.com/apioo/typeschema/blob/master/specification/typeschema.json">typeschema.json</a>, the
              <a href="https://github.com/apioo/typeschema/commits/master/specification/typeschema.json">complete list of changes</a> is available on GitHub.</p>
            <table>
              <thead>
                <tr><th>Date</th><th>Change</th></tr>
              </thead>
              <tbody>
                <tr><td>December 2026</td><td>Improved descriptions of the types and properties.</td></tr>
                <tr><td>October 2026</td><td>Added <code>default</code> to <code>integer</code>, <code>number</code> and <code>boolean</code> properties.</td></tr>
                <tr><td>October 2025</td><td>Added <code>default</code> to <code>string</code> properties.</td></tr>
                <tr><td>October 2024</td><td>First description of the current type system with definition types and property types.</td></tr>
              </tbody>
            </table>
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
