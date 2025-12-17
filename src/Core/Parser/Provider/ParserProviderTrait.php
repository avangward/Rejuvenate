<?php declare(strict_types=1);

namespace Rejuvenate\Core\Parser\Provider;

use Rejuvenate\Core\Finder\FinderProviderInterface;
use Rejuvenate\Core\Parser\ParserInterface;
use Rejuvenate\Core\Rule\Container\RuleContainerInterface;

use Symfony\Component\DependencyInjection\ContainerInterface;

trait ParserProviderTrait
{
    /** @var array<string, ParserInterface> */
    private array $parsers = [];
    private string $path;
    private ContainerInterface $container;
    public function getParsers(): array
    {
        return $this->parsers;
    }

    public function getParser(string $name): ?ParserInterface
    {
        $parser =  array_find($this->parsers, fn($parser) => $parser instanceof $name);
        if ($parser) return $parser;

        return $this->initParser($name);
    }

    public function initParser(string $parserClass): ?ParserInterface
    {
        $existsParser = array_find($this->parsers, fn($parser) => $parser instanceof $parserClass);

        if ($existsParser) return $existsParser;

        /** @var ParserInterface $parser */
        $parser = new $parserClass();

        $ruleContainerClass = $parser->getContainerClass();
        if (!$this->container->has($ruleContainerClass)) return null;

        /** @var RuleContainerInterface $ruleContainer */
        $ruleContainer = $this->container->get($ruleContainerClass);

        $parser->setContainer($ruleContainer);

        $parser->loadFiles($this->path);

        $this->parsers[] = $parser;

        return $parser;
    }
}