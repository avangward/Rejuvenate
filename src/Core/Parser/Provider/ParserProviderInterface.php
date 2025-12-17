<?php declare(strict_types=1);

namespace Rejuvenate\Core\Parser\Provider;

use Rejuvenate\Core\Parser\ParserInterface;

interface ParserProviderInterface
{
    /**
     * @return array<string, ParserInterface>
     */
    public function getParsers(): array;
    public function getParser(string $name): ?ParserInterface;
    public function initParser(string $parserClass): ?ParserInterface;
}