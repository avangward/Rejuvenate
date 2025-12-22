<?php declare(strict_types=1);

use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;

return static function (ContainerConfigurator $container): void {
    $services = $container->services();

    $services->defaults()->autowire()->autoconfigure()->public();

    $services->load("Rejuvenate\\Shopware\\Twig\\", __DIR__."/*")->exclude([
        "config.php",
        "**/*AttributeRule.php",
        "**/*Action.php",
        "**/*Matcher.php",
    ]);
};