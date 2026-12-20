<?php

namespace App\Controller;

use PSX\Api\Attribute\Get;
use PSX\Api\Attribute\Path;
use PSX\Framework\Controller\ControllerAbstract;
use PSX\Http\Exception\PermanentRedirectException;

class Generator extends ControllerAbstract
{
    #[Get]
    #[Path('/generator')]
    public function show(): mixed
    {
        throw new PermanentRedirectException('https://sandbox.sdkgen.app/');
    }

    #[Get]
    #[Path('/generator/:type')]
    public function showType(string $type): mixed
    {
        throw new PermanentRedirectException('https://sandbox.sdkgen.app/');
    }
}
