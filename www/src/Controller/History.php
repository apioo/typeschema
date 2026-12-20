<?php

namespace App\Controller;

use PSX\Api\Attribute\Get;
use PSX\Api\Attribute\Path;
use PSX\Framework\Controller\ControllerAbstract;
use PSX\Framework\Http\Writer\Template;
use PSX\Framework\Loader\ReverseRouter;

class History extends ControllerAbstract
{
    public function __construct(private ReverseRouter $reverseRouter)
    {
    }

    #[Get]
    #[Path('/history')]
    public function show(): mixed
    {
        $data = [
            'title' => 'History | TypeSchema',
            'description' => 'Why TypeSchema was created, how it evolved from a JSON Schema subset into its own type system and how it differs from JSON Schema.',
            'keywords' => 'TypeSchema history, JSON Schema difference, type safety, design principles, code generation',
            'method' => explode('::', __METHOD__),
        ];

        $templateFile = __DIR__ . '/../../resources/template/history.php';
        return new Template($data, $templateFile, $this->reverseRouter);
    }
}
