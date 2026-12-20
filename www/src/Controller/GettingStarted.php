<?php

namespace App\Controller;

use PSX\Api\Attribute\Get;
use PSX\Api\Attribute\Path;
use PSX\Framework\Controller\ControllerAbstract;
use PSX\Framework\Http\Writer\Template;
use PSX\Framework\Loader\ReverseRouter;

class GettingStarted extends ControllerAbstract
{
    public function __construct(private ReverseRouter $reverseRouter)
    {
    }

    #[Get]
    #[Path('/getting-started')]
    public function show(): mixed
    {
        $data = [
            'title' => 'Getting Started | TypeSchema',
            'description' => 'Write your first TypeSchema, generate code through the Sandbox, a GitHub Action, Docker or the SDKgen CLI and use it in your application.',
            'keywords' => 'TypeSchema getting started, tutorial, code generation, GitHub Action, Docker, SDKgen CLI',
            'method' => explode('::', __METHOD__),
        ];

        $templateFile = __DIR__ . '/../../resources/template/getting-started.php';
        return new Template($data, $templateFile, $this->reverseRouter);
    }
}
