<?php

namespace App\Controller;

use PSX\Api\Attribute\Get;
use PSX\Api\Attribute\Path;
use PSX\Framework\Controller\ControllerAbstract;
use PSX\Framework\Http\Writer\Template;
use PSX\Framework\Loader\ReverseRouter;

class TypeMapping extends ControllerAbstract
{
    public function __construct(private ReverseRouter $reverseRouter)
    {
    }

    #[Get]
    #[Path('/type-mapping')]
    public function show(): mixed
    {
        $data = [
            'title' => 'Type Mapping | TypeSchema',
            'description' => 'How every TypeSchema type maps to C#, Go, Java, PHP, Python, Rust and TypeScript in the generated code.',
            'keywords' => 'TypeSchema type mapping, data types, C#, Go, Java, PHP, Python, Rust, TypeScript',
            'method' => explode('::', __METHOD__),
        ];

        $templateFile = __DIR__ . '/../../resources/template/type-mapping.php';
        return new Template($data, $templateFile, $this->reverseRouter);
    }
}
