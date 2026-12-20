<?php

namespace App\Controller\Tools;

use App\Model\Generate;
use PSX\Api\Attribute\Get;
use PSX\Api\Attribute\Incoming;
use PSX\Api\Attribute\Path;
use PSX\Api\Attribute\Post;
use PSX\Api\Model\Passthru;
use PSX\Framework\Controller\ControllerAbstract;
use PSX\Framework\Http\Writer\Template;
use PSX\Framework\Loader\ReverseRouter;

class JsonSchema extends ControllerAbstract
{
    public function __construct(private ReverseRouter $reverseRouter)
    {
    }

    #[Get]
    #[Path('/tools/jsonschema')]
    public function show(): mixed
    {
        $data = [
            'title' => 'JSON Schema migration | TypeSchema',
            'description' => 'Migrate an existing JSON Schema to TypeSchema and use it for clean code generation.',
            'keywords' => 'JSON Schema to TypeSchema, JSON Schema migration, schema converter, code generation',
            'method' => explode('::', __METHOD__),
            'schema' => $this->getSchema()
        ];

        $templateFile = __DIR__ . '/../../../resources/template/tools/jsonschema.php';
        return new Template($data, $templateFile, $this->reverseRouter);
    }

    #[Post]
    #[Path('/tools/jsonschema')]
    public function migrate(Generate $generate): mixed
    {
        $schema = $generate->getSchema() ?? throw new \RuntimeException('Provided no schema');
        $input = $schema;
        $output = null;
        $error = null;

        try {
            $output = (new \PSX\Schema\Transformer\JsonSchema())->transform(json_decode($schema, flags: JSON_THROW_ON_ERROR));
        } catch (\Throwable $e) {
            $error = $e->getMessage();
        }

        $data = [
            'title' => 'JSON Schema migration | TypeSchema',
            'description' => 'Migrate an existing JSON Schema to TypeSchema and use it for clean code generation.',
            'keywords' => 'JSON Schema to TypeSchema, JSON Schema migration, schema converter, code generation',
            'method' => explode('::', __METHOD__),
            'schema' => $input,
            'output' => $error === null ? json_encode($output, JSON_PRETTY_PRINT) : null,
            'error' => $error
        ];

        $templateFile = __DIR__ . '/../../../resources/template/tools/jsonschema.php';
        return new Template($data, $templateFile, $this->reverseRouter);
    }

    private function getSchema(): string
    {
        return <<<'JSON'
{
  "$schema": "https://json-schema.org/draft/2020-12/schema",
  "$id": "https://example.com/product.schema.json",
  "title": "Product",
  "description": "A product from Acme's catalog",
  "type": "object",
  "properties": {
    "productId": {
      "description": "The unique identifier for a product",
      "type": "integer"
    },
    "productName": {
      "description": "Name of the product",
      "type": "string"
    },
    "price": {
      "description": "The price of the product",
      "type": "number",
      "exclusiveMinimum": 0
    },
    "tags": {
      "description": "Tags for the product",
      "type": "array",
      "items": {
        "type": "string"
      },
      "minItems": 1,
      "uniqueItems": true
    },
    "dimensions": {
      "type": "object",
      "properties": {
        "length": {
          "type": "number"
        },
        "width": {
          "type": "number"
        },
        "height": {
          "type": "number"
        }
      },
      "required": [ "length", "width", "height" ]
    }
  },
  "required": [ "productId", "productName", "price" ]
}
JSON;
    }
}
