<?php declare(strict_types=1);

namespace Rejuvenate\Core\Scanner;

use Rejuvenate\Core\Parser\Provider\ParserProviderTrait;
use Symfony\Component\DependencyInjection\ContainerInterface;

class Scanner implements ScannerInterface
{
    use ParserProviderTrait;

    public function __construct(string $path, ContainerInterface $container) {
        $this->path = $path;
        $this->container = $container;
    }
    public function getPath(): string
    {
        return $this->path;
    }
}