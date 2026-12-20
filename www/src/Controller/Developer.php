<?php

namespace App\Controller;

use PSX\Api\Attribute\Get;
use PSX\Api\Attribute\Path;
use PSX\Framework\Controller\ControllerAbstract;
use PSX\Framework\Http\Writer\Template;
use PSX\Framework\Loader\ReverseRouter;

class Developer extends ControllerAbstract
{
    public function __construct(private ReverseRouter $reverseRouter)
    {
    }

    #[Get]
    #[Path('/developer')]
    public function show(): mixed
    {
        $data = [
            'title' => 'Developer | TypeSchema',
            'description' => 'Guidelines for developers on how to build a TypeSchema code generator: parsing, type definitions and references.',
            'keywords' => 'TypeSchema developer, code generator, parser, type definitions, references',
            'method' => explode('::', __METHOD__),
        ];

        $templateFile = __DIR__ . '/../../resources/template/developer.php';
        return new Template($data, $templateFile, $this->reverseRouter);
    }
}
