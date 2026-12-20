<?php

namespace App\Controller;

use PSX\Api\Attribute\Get;
use PSX\Api\Attribute\Path;
use PSX\Framework\Controller\ControllerAbstract;
use PSX\Framework\Loader\ReverseRouter;
use PSX\Http\Environment\HttpResponse;
use PSX\Schema\GeneratorFactory;

class Sitemap extends ControllerAbstract
{
    public function __construct(private ReverseRouter $reverseRouter)
    {
    }

    #[Get]
    #[Path('/sitemap.xml')]
    public function show(): mixed
    {
        $pages = [
            [Index::class, 'show'],
            [GettingStarted::class, 'show'],
            [Specification::class, 'show'],
            [TypeMapping::class, 'show'],
            [Developer::class, 'show'],
            [Integration::class, 'show'],
            [Ecosystem::class, 'show'],
            [Tools::class, 'show'],
            [Tools\Json::class, 'show'],
            [Tools\JsonSchema::class, 'show'],
            [Tools\OpenAPI::class, 'show'],
            [Tools\Changelog::class, 'show'],
            [History::class, 'show'],
        ];

        $urls = [];
        foreach ($pages as $page) {
            $urls[] = $this->reverseRouter->getUrl($page);
        }

        foreach (GeneratorFactory::getPossibleTypes() as $type) {
            $urls[] = $this->reverseRouter->getUrl([Example::class, 'show'], ['type' => $type]);

            // there is only an integration page in case we have the example files
            if (is_file(__DIR__ . '/../../resources/template/integration/' . $type . '_dto.txt')) {
                $urls[] = $this->reverseRouter->getUrl([Integration::class, 'showType'], ['type' => $type]);
            }
        }

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml.= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
        foreach ($urls as $url) {
            $xml.= '  <url><loc>' . htmlspecialchars($url, ENT_XML1) . '</loc></url>' . "\n";
        }
        $xml.= '</urlset>' . "\n";

        return new HttpResponse(200, ['Content-Type' => 'application/xml'], $xml);
    }
}
