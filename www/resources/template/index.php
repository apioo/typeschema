<?php include __DIR__ . '/inc/header.php'; ?>
<?php
$specification = $router->getAbsolutePath([\App\Controller\Specification::class, 'show']);

$schema = <<<'CODE'
{
  "definitions": {
    "Student": {
      "description": "A student with an assigned faculty",
      "type": "struct",
      "properties": {
        "firstName": { "type": "string" },
        "lastName": { "type": "string" },
        "enrolledAt": { "type": "string", "format": "date" },
        "faculty": { "type": "reference", "target": "Faculty" }
      }
    },
    "Faculty": {
      "type": "struct",
      "properties": {
        "name": { "type": "string" }
      }
    }
  },
  "root": "Student"
}
CODE;

// shortened output of the code generator for the Student struct of the schema above
$outputs = [
    'csharp' => ['C#', <<<'CODE'
/// <summary>
/// A student with an assigned faculty
/// </summary>
public class Student
{
    [JsonPropertyName("firstName")]
    public string? FirstName { get; set; }

    [JsonPropertyName("lastName")]
    public string? LastName { get; set; }

    [JsonPropertyName("enrolledAt")]
    public System.DateOnly? EnrolledAt { get; set; }

    [JsonPropertyName("faculty")]
    public Faculty? Faculty { get; set; }
}
CODE],
    'go' => ['Go', <<<'CODE'
// A student with an assigned faculty
type Student struct {
    FirstName *string `json:"firstName,omitempty"`
    LastName *string `json:"lastName,omitempty"`
    EnrolledAt *string `json:"enrolledAt,omitempty"`
    Faculty *Faculty `json:"faculty,omitempty"`
}
CODE],
    'java' => ['Java', <<<'CODE'
@JsonClassDescription("A student with an assigned faculty")
public class Student {
    @JsonProperty("firstName")
    private String firstName;

    @JsonProperty("lastName")
    private String lastName;

    @JsonProperty("enrolledAt")
    private java.time.LocalDate enrolledAt;

    @JsonProperty("faculty")
    private Faculty faculty;

    // getters and setters
}
CODE],
    'php' => ['PHP', <<<'CODE'
#[Description('A student with an assigned faculty')]
class Student implements \JsonSerializable, \PSX\Record\RecordableInterface
{
    protected ?string $firstName = null;
    protected ?string $lastName = null;
    protected ?\PSX\DateTime\LocalDate $enrolledAt = null;
    protected ?Faculty $faculty = null;

    // getters, setters and serialization
}
CODE],
    'python' => ['Python', <<<'CODE'
# A student with an assigned faculty
class Student(BaseModel):
    first_name: str | None = Field(default=None, alias="firstName")
    last_name: str | None = Field(default=None, alias="lastName")
    enrolled_at: datetime.date | None = Field(default=None, alias="enrolledAt")
    faculty: Faculty | None = None
CODE],
    'rust' => ['Rust', <<<'CODE'
/// A student with an assigned faculty
#[derive(Debug, Clone, Default, Serialize, Deserialize)]
#[serde(rename_all = "camelCase")]
pub struct Student {
    #[serde(skip_serializing_if = "Option::is_none")]
    pub first_name: Option<String>,

    #[serde(skip_serializing_if = "Option::is_none")]
    pub last_name: Option<String>,

    #[serde(skip_serializing_if = "Option::is_none")]
    pub enrolled_at: Option<chrono::NaiveDate>,

    #[serde(skip_serializing_if = "Option::is_none")]
    pub faculty: Option<Faculty>,
}
CODE],
    'typescript' => ['TypeScript', <<<'CODE'
/**
 * A student with an assigned faculty
 */
export interface Student {
    firstName?: string
    lastName?: string
    enrolledAt?: string
    faculty?: Faculty
}
CODE],
];

$features = [
    'Built for code generation' => 'Every schema maps to exactly one type, so a generator can produce clean and simple <abbr title="Data Transfer Objects">DTOs</abbr> without guessing.',
    'Language neutral' => 'A portable format to share data models across programming languages and to keep a single source of truth.',
    'Modelling, not validation' => 'TypeSchema describes the structure of your data. It is not designed to validate arbitrary JSON documents.',
    'Simple to implement' => 'A small set of keywords and no nested objects make it straightforward to write your own code generator.',
];

$typeSystem = [
    'Definition types' => [
        'Definition-Type-Struct' => ['struct', 'A class or structure with a fixed set of properties'],
        'Definition-Type-Map' => ['map', 'Variable key/value entries of the same type'],
        'Definition-Type-Array' => ['array', 'A list of entries of the same type'],
    ],
    'Property types' => [
        'Property-Type-String' => ['string', 'Text, optionally with a date, date-time or time format'],
        'Property-Type-Integer' => ['integer', 'Whole numbers'],
        'Property-Type-Number' => ['number', 'Floating point numbers'],
        'Property-Type-Boolean' => ['boolean', 'True or false'],
        'Property-Type-Map' => ['map', 'The native map or dictionary of the language'],
        'Property-Type-Array' => ['array', 'The native array or list of the language'],
        'Property-Type-Any' => ['any', 'An arbitrary value'],
        'Property-Type-Generic' => ['generic', 'A placeholder which is replaced on usage'],
        'Property-Type-Reference' => ['reference', 'Points to a type under definitions'],
    ],
];

$concepts = [
    [
        'title' => 'Inheritance',
        'description' => 'A struct can extend another struct through the <code>parent</code> keyword.',
        'code' => <<<'CODE'
{
  "Student": {
    "type": "struct",
    "parent": {
      "type": "reference",
      "target": "Human"
    },
    "properties": {
      "studentId": {
        "type": "string"
      }
    }
  }
}
CODE,
    ],
    [
        'title' => 'Polymorphism',
        'description' => 'A <code>discriminator</code> property and a <code>mapping</code> select the concrete type.',
        'code' => <<<'CODE'
{
  "Location": {
    "type": "struct",
    "base": true,
    "properties": {
      "type": {
        "type": "string"
      }
    },
    "discriminator": "type",
    "mapping": {
      "Web": "web",
      "World": "world"
    }
  }
}
CODE,
    ],
    [
        'title' => 'Generics',
        'description' => 'A <code>generic</code> placeholder is bound to a concrete type through <code>template</code>.',
        'code' => <<<'CODE'
{
  "StudentMap": {
    "type": "struct",
    "parent": {
      "type": "reference",
      "target": "Map",
      "template": {
        "T": "Student"
      }
    }
  }
}
CODE,
    ],
];
?>

<section class="section hero-site">
  <div class="container">
    <div class="columns is-variable is-8 is-vcentered">
      <div class="column">
        <h1 class="title is-2">TypeSchema &ndash; A JSON specification to describe data models.</h1>
        <p class="subtitle is-5 mt-2">Define your types once and generate clean, type-safe code for many programming languages.</p>
        <div class="buttons">
          <a class="button is-link" href="<?php echo $specification; ?>">Read the Specification</a>
          <a class="button" href="<?php echo $router->getAbsolutePath([\App\Controller\GettingStarted::class, 'show']); ?>">Getting Started</a>
          <a class="button" href="https://sandbox.sdkgen.app/">Open Sandbox</a>
        </div>
        <p class="is-size-7 has-text-grey">Version <?php echo $version; ?></p>
      </div>
      <div class="column">
        <figure class="code-file is-auto">
          <figcaption><span>typeschema.json</span><span>Specification</span></figcaption>
          <pre><code class="language-json"><?php echo htmlspecialchars($schema); ?></code></pre>
        </figure>
      </div>
    </div>
  </div>
</section>

<section class="section site-section">
  <div class="container">
    <div class="columns is-multiline is-variable is-5">
<?php foreach ($features as $title => $description): ?>
      <div class="column is-half-tablet is-one-quarter-desktop">
        <div class="feature">
          <h2 class="title is-6 mb-2"><?php echo $title; ?></h2>
          <p><?php echo $description; ?></p>
        </div>
      </div>
<?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section site-section">
  <div class="container">
    <h2 class="title is-4">One schema, many languages</h2>
    <p class="mb-5 site-narrow">This is what the code generator produces for the <code>Student</code> struct of the schema above, shortened to the relevant parts.</p>
    <div data-tabs>
      <div class="tabs">
        <ul>
<?php foreach ($outputs as $key => [$label, $code]): ?>
          <li<?php echo $key === array_key_first($outputs) ? ' class="is-active"' : ''; ?>><a href="#" data-tab="<?php echo $key; ?>"><?php echo $label; ?></a></li>
<?php endforeach; ?>
        </ul>
      </div>
<?php foreach ($outputs as $key => [$label, $code]): ?>
      <div data-pane="<?php echo $key; ?>"<?php echo $key === array_key_first($outputs) ? '' : ' class="is-hidden"'; ?>>
        <figure class="code-file is-auto">
          <figcaption><span>Student</span><span><?php echo $label; ?></span></figcaption>
          <pre><code class="language-<?php echo $key; ?>"><?php echo htmlspecialchars($code); ?></code></pre>
        </figure>
      </div>
<?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section site-section">
  <div class="container">
    <h2 class="title is-4">Type system</h2>
    <p class="mb-5 site-narrow">A definition type is an entry under the <code>definitions</code> keyword, a property type is used inside such a definition type.</p>
    <div class="columns is-variable is-6">
<?php foreach ($typeSystem as $group => $entries): ?>
      <div class="column">
        <h3 class="title is-6"><?php echo $group; ?></h3>
        <div class="table-container">
          <table class="table is-fullwidth is-hoverable">
            <tbody>
<?php foreach ($entries as $anchor => [$name, $description]): ?>
              <tr>
                <td><a href="<?php echo $specification; ?>#<?php echo $anchor; ?>"><code><?php echo $name; ?></code></a></td>
                <td><?php echo $description; ?></td>
              </tr>
<?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
<?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section site-section">
  <div class="container">
    <h2 class="title is-4">Advanced concepts</h2>
    <p class="mb-5 site-narrow">Common object-oriented concepts are expressed in a simple and deterministic way.</p>
    <div class="columns is-desktop">
<?php foreach ($concepts as $concept): ?>
      <div class="column">
        <div>
          <h3 class="title is-5 mb-2"><?php echo $concept['title']; ?></h3>
          <p class="mb-4"><?php echo $concept['description']; ?></p>
          <figure class="code-file is-auto">
            <figcaption><span>definitions</span><span>JSON</span></figcaption>
            <pre><code class="language-json"><?php echo htmlspecialchars($concept['code']); ?></code></pre>
          </figure>
        </div>
      </div>
<?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section site-section">
  <div class="container">
    <h2 class="title is-4">Examples</h2>
    <p class="mb-5 site-narrow">Take a look at the generated output for each supported target.</p>
    <div class="buttons">
<?php foreach ($types as $type => $typeTitle): ?>
      <a class="button is-small" href="<?php echo $router->getAbsolutePath([\App\Controller\Example::class, 'show'], ['type' => $type]); ?>"><?php echo $typeTitle; ?></a>
<?php endforeach; ?>
    </div>
    <div class="typeschema-edit">
      <a href="https://github.com/apioo/typeschema/blob/master/www/resources/template/<?php echo pathinfo(__FILE__, PATHINFO_BASENAME); ?>">Edit this page</a>
    </div>
  </div>
</section>

<?php include __DIR__ . '/inc/footer.php'; ?>
