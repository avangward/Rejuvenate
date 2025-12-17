<?php declare(strict_types=1);

namespace Rejuvenate\Core\Parser;

use Rejuvenate\Core\Finder\FinderProviderInterface;
use Rejuvenate\Core\Finder\Structure\File;
use Rejuvenate\Core\Parser\Pattern\Matcher\MatcherInterface;
use Rejuvenate\Core\Parser\Result\ParserResultCollectionInterface;
use Rejuvenate\Core\Rule\Container\RuleContainerInterface;
use Rejuvenate\Core\Rule\RuleInterface;

interface ParserInterface extends FinderProviderInterface
{
    public function getContainerClass(): string;
    public function getContainer(): ?RuleContainerInterface;
    public function setContainer(RuleContainerInterface $container): void;
    /**
     * @return array<string, ParserResultCollectionInterface>
     */
    public function parse(MatcherInterface $matcher): array;
    public function parseOne(string $rex, File $file): ?ParserResultCollectionInterface;
    public function processRule(RuleInterface $rule): void;
    public function processRules(): void;
}