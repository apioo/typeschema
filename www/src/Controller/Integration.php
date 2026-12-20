<?php

namespace App\Controller;

use App\Service\TypeName;
use PSX\Api\Attribute\Get;
use PSX\Api\Attribute\Path;
use PSX\Framework\Controller\ControllerAbstract;
use PSX\Framework\Http\Writer\Template;
use PSX\Framework\Loader\ReverseRouter;
use PSX\Http\Exception\BadRequestException;
use PSX\Schema\GeneratorFactory;

class Integration extends ControllerAbstract
{
    public function __construct(private ReverseRouter $reverseRouter)
    {
    }

    #[Get]
    #[Path('/integration')]
    public function show(): mixed
    {
        $data = [
            'title' => 'Integration | TypeSchema',
            'description' => 'How to read and write JSON with the DTOs generated from TypeSchema in C#, Go, Java, PHP, Python, Rust, TypeScript and Visual Basic.',
            'keywords' => 'TypeSchema integration, DTO, JSON serialization, C#, Go, Java, PHP, Python, Rust, TypeScript, Visual Basic',
            'method' => explode('::', __METHOD__),
            'types' => $this->getTypes(),
        ];

        $templateFile = __DIR__ . '/../../resources/template/integration.php';
        return new Template($data, $templateFile, $this->reverseRouter);
    }

    #[Get]
    #[Path('/integration/:type')]
    public function showType(string $type): mixed
    {
        if (!in_array($type, GeneratorFactory::getPossibleTypes())) {
            throw new BadRequestException('Provided an invalid type');
        }

        $dtoFile = __DIR__ . '/../../resources/template/integration/' . $type . '_dto.txt';
        $integrationFile = __DIR__ . '/../../resources/template/integration/' . $type . '_integration.txt';
        $descriptionFile = __DIR__ . '/../../resources/template/integration/' . $type . '_description.html';

        if (!is_file($dtoFile) || !is_file($integrationFile)) {
            throw new BadRequestException('No integration available for the provided type');
        }

        $data = [
            'title' => TypeName::getDisplayName($type) . ' Integration | TypeSchema',
            'description' => 'Read raw JSON into a generated ' . TypeName::getDisplayName($type) . ' DTO and transform it back into JSON with TypeSchema.',
            'keywords' => 'TypeSchema, ' . TypeName::getDisplayName($type) . ', integration, DTO, JSON serialization, deserialization',
            'method' => explode('::', __METHOD__),
            'parameters' => ['type' => $type],
            'dto' => file_get_contents($dtoFile),
            'integration' => file_get_contents($integrationFile),
            'intro' => is_file($descriptionFile) ? file_get_contents($descriptionFile) : '',
            'type' => $type,
            'typeName' => TypeName::getDisplayName($type),
            'types' => $this->getTypes(),
        ];

        $templateFile = __DIR__ . '/../../resources/template/integration/detail.php';
        return new Template($data, $templateFile, $this->reverseRouter);
    }

    private function getTypes(): array
    {
        $types = [];
        foreach (GeneratorFactory::getPossibleTypes() as $type) {
            $dtoFile = __DIR__ . '/../../resources/template/integration/' . $type . '_dto.txt';
            $integrationFile = __DIR__ . '/../../resources/template/integration/' . $type . '_integration.txt';

            if (!is_file($dtoFile) || !is_file($integrationFile)) {
                continue;
            }

            $types[$type] = TypeName::getDisplayName($type);
        }

        return $types;
    }
}
