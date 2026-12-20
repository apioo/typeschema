<?php

use PSX\Framework\Controller\ControllerInterface;
use Symfony\Component\DependencyInjection\Container;
use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;
use Symfony\Component\DependencyInjection\ParameterBag\ContainerBag;
use Symfony\Component\DependencyInjection\ParameterBag\ParameterBagInterface;

return static function (ContainerConfigurator $container) {
    $services = $container->services();
    $services->defaults()
        ->autowire()
        ->autoconfigure();

    $services
        ->instanceof(ControllerInterface::class)
        ->tag('psx.controller');

    $services->load('App\\Controller\\', __DIR__ . '/../src/Controller')
        ->public();

    $services->load('App\\Service\\', __DIR__ . '/../src/Service');

    $services->set(\App\Http\NotFoundDispatcher::class)
        ->decorate(\PSX\Engine\DispatchInterface::class)
        ->args([\Symfony\Component\DependencyInjection\Loader\Configurator\service('.inner'), \Symfony\Component\DependencyInjection\Loader\Configurator\service(\PSX\Framework\Loader\ReverseRouter::class)]);
};
