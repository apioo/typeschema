# TypeSchema

TypeSchema is a JSON format to describe data models. It is designed for code generation: every schema maps to clean,
typed classes in your programming language, so you can define your core data models once and use them everywhere.

[Website](https://typeschema.org) &middot;
[Getting Started](https://typeschema.org/getting-started) &middot;
[Specification](https://typeschema.org/specification) &middot;
[Type Mapping](https://typeschema.org/type-mapping)

The current version of the specification is **0.1.4**.

## Example

```json
{
  "definitions": {
    "Student": {
      "type": "struct",
      "properties": {
        "firstName": { "type": "string" },
        "age": { "type": "integer" },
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
```

The code generator turns this into, for example, TypeScript:

```typescript
export interface Student {
    firstName?: string
    age?: number
    faculty?: Faculty
}
```

## Features

* A small specification which is optimized for code generation
* Code generators for C#, Go, Java, PHP, Python, Rust and TypeScript
* Inheritance, polymorphism and generics
* Import types from other TypeSchema documents
* Reflection libraries which create a schema from your existing classes (Java and PHP)

## Generate code

The easiest way is the [Sandbox](https://sandbox.sdkgen.app/), which generates code in your browser.

### CLI

Download the [SDKgen CLI](https://github.com/apioo/sdkgen-cli/releases), rename the binary to `sdkgen` and use a
`model-` type to generate your models:

```bash
sdkgen generate model-typescript typeschema.json ./output
```

The CLI sends your schema to the [SDKgen](https://sdkgen.app/) service. It works without an account, though with a
stricter rate limit.

### GitHub Action

```yaml
- uses: actions/checkout@v4
- uses: apioo/typeschema-generator-action@v1
  with:
    format: 'typescript'
    source: './typeschema.json'
    output: './output'
```

Note that the action deletes all files in the output folder before it generates the code.

### Docker

The [TypeSchema generator](https://github.com/apioo/typeschema-generator) is also available as
[Docker image](https://hub.docker.com/r/apiootech/typeschema-generator). Place your `typeschema.json` in the `output/`
folder, add the following `docker-compose.yml` and run `docker compose up`. The code is written into the same folder.

```yaml
services:
  generator:
    image: apiootech/typeschema-generator:0.6
    environment:
      # possible formats: csharp, go, java, php, python, rust, typescript
      FORMAT: "java"
      NAMESPACE: "org.acme"
      SOURCE: "typeschema.json"
    volumes:
      - ./output:/usr/src/typeschema/output
```

## Use the generated code

The [integration guides](https://typeschema.org/integration) show how to read JSON into the generated models and write
it back. The generated code builds on the standard or a well-known library of each language.

## Models

These models describe the specification itself. Use them if you want to read or write TypeSchema documents, i.e. to
build your own code generator.

| Language   | Source                                                         | Package                                                             |
|------------|----------------------------------------------------------------|---------------------------------------------------------------------|
| C#         | [GitHub](https://github.com/apioo/typeschema-model-csharp)     | [NuGet](https://www.nuget.org/packages/TypeSchema.Model/)           |
| Go         | [GitHub](https://github.com/apioo/typeschema-model-go)         |                                                                     |
| Java       | [GitHub](https://github.com/apioo/typeschema-model-java)       | [Maven](https://central.sonatype.com/artifact/org.typeschema/model) |
| JavaScript | [GitHub](https://github.com/apioo/typeschema-model-javascript) | [NPM](https://www.npmjs.com/package/typeschema-model)               |
| PHP        | [GitHub](https://github.com/apioo/typeschema-model-php)        | [Packagist](https://packagist.org/packages/typeschema/model)        |
| Python     | [GitHub](https://github.com/apioo/typeschema-model-python)     | [PyPI](https://pypi.org/project/typeschema-model/)                  |

## Reflection

These libraries inspect your classes and create the matching TypeSchema document.

| Language | Source                                                        | Package                                                                  |
|----------|---------------------------------------------------------------|--------------------------------------------------------------------------|
| Java     | [GitHub](https://github.com/apioo/typeschema-reflection-java) | [Maven](https://central.sonatype.com/artifact/org.typeschema/reflection) |
| PHP      | [GitHub](https://github.com/apioo/typeschema-reflection-php)  | [Packagist](https://packagist.org/packages/typeschema/reflection)        |

## Repository

* [specification/typeschema.json](./specification/typeschema.json) is the meta specification, which describes TypeSchema
  in TypeSchema. It is automatically pushed to [TypeHub](https://app.typehub.cloud/d/typehub/typeschema), where you can
  view a rendered version.
* [www](./www) contains the source of [typeschema.org](https://typeschema.org). Run `php build.php` in this folder
  after you have changed the CSS or JavaScript files.

## Related projects

* [TypeAPI](https://typeapi.org/) describes REST APIs and uses TypeSchema for its data models
* [SDKgen](https://sdkgen.app/) generates client SDKs and server stubs
* [TypeHub](https://typehub.cloud/) lets you design and share schemas

## License

TypeSchema is released under the [MIT License](./LICENSE).
