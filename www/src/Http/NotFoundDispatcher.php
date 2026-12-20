<?php

namespace App\Http;

use PSX\Engine\DispatchInterface;
use PSX\Framework\Http\Writer\Template;
use PSX\Framework\Loader\ReverseRouter;
use PSX\Http\RequestInterface;
use PSX\Http\ResponseInterface;
use PSX\Http\Stream\StringStream;

/**
 * Shows a HTML page instead of the JSON error in case a browser requests an unknown location
 */
class NotFoundDispatcher implements DispatchInterface
{
    public function __construct(private DispatchInterface $dispatcher, private ReverseRouter $reverseRouter)
    {
    }

    public function route(RequestInterface $request, ResponseInterface $response): ResponseInterface
    {
        $response = $this->dispatcher->route($request, $response);

        if ($response->getStatusCode() === 404 && $request->getMethod() === 'GET' && str_contains((string) $request->getHeader('Accept'), 'text/html')) {
            $data = [
                'title' => 'Page not found | TypeSchema',
                'method' => ['', ''],
                'noindex' => true,
            ];

            $response->setHeader('Content-Type', 'text/html; charset=UTF-8');
            $response->setBody(new StringStream());

            $template = new Template($data, __DIR__ . '/../../resources/template/not-found.php', $this->reverseRouter);
            $template->writeTo($response);
        }

        return $response;
    }
}
