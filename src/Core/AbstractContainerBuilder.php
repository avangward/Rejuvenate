<?php

namespace Rejuvenate\Core;

use Symfony\Component\Config\FileLocator;
use Symfony\Component\Config\Loader\FileLoader;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Loader\PhpFileLoader;
use Symfony\Component\DependencyInjection\Loader\YamlFileLoader;

class AbstractContainerBuilder extends ContainerBuilder implements ContainerBuilderInterface
{
    public function addExtension(string $location, string $config, string $compilerPassClass, string $fileFormat = "php"): void
    {
        $loader = $this->getLoader($location, $fileFormat);
        $loader->load($config);

        $this->addCompilerPass(new $compilerPassClass());
    }

    private function getLoader(string $location, string $fileFormat): FileLoader {
        if ($fileFormat === "php") {
            return new PhpFileLoader($this, new FileLocator($location));
        }

        if ($fileFormat === "yml" || $fileFormat === "yaml") {
            return new YamlFileLoader($this, new FileLocator($location));
        }

        return new PhpFileLoader($this, new FileLocator($location));
    }
}