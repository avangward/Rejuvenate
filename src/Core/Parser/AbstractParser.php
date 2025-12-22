<?php

namespace Rejuvenate\Core\Parser;

use Rejuvenate\Core\FileEditor\Parser\ParserFileEditor;
use Rejuvenate\Core\Finder\FinderProviderInterface;
use Rejuvenate\Core\Finder\FinderProviderTrait;
use Rejuvenate\Core\Finder\Structure\File;
use Rejuvenate\Core\Parser\Pattern\Matcher\Matcher;
use Rejuvenate\Core\Parser\Pattern\Matcher\MatcherInterface;
use Rejuvenate\Core\Parser\Result\ParserResult;
use Rejuvenate\Core\Parser\Result\ParserResultCollection;
use Rejuvenate\Core\Parser\Result\ParserResultCollectionInterface;
use Rejuvenate\Core\Rule\Container\RuleContainerInterface;
use Rejuvenate\Core\Rule\RuleInterface;

abstract class AbstractParser implements ParserInterface
{
    use FinderProviderTrait;
    private ?RuleContainerInterface $container = null;
    /**
     * @return array<string, ParserResultCollectionInterface>
     */
    public function parse(MatcherInterface $matcher): array
    {
        $results = [];

        foreach ($this->getFiles() as $file) {
            $newCollection = new ParserResultCollection($file, $matcher);
            foreach ($matcher->arguments() as $argument) {
                $collection = $this->parseOne($argument, $file);
                if (!$collection) continue;

                foreach($collection as $result) {
                    $newCollection->add($result);
                }
            }

            if (count($newCollection) == 0) continue;
            $results[] = $newCollection;
        }

        return $results;
    }

    public function parseOne(string $rex, File $file): ?ParserResultCollectionInterface
    {
        $resultCollection = new ParserResultCollection($file, new Matcher($rex));
        foreach ($file->getContent() as $line => $fileLine) {
            preg_match_all($rex, $fileLine, $matches, PREG_OFFSET_CAPTURE );
            if (empty($matches[0])) continue;

            foreach ($matches[0] as $match) {
                if (isset($match[0]) && $match[0] != "") {
                    $resultCollection->add(new ParserResult((array)$match, $file, $rex, $line + 1));
                }
            }
        }

        if ($resultCollection->count() == 0) return null;

        return $resultCollection;
    }

    public function getContainer(): ?RuleContainerInterface
    {
        return $this->container;
    }

    public function setContainer(RuleContainerInterface $container): void
    {
        $this->container = $container;
    }

    public function processRule(RuleInterface $rule): void
    {
        foreach ($rule->patterns() as $pattern) {
            /** @var  $matcher MatcherInterface */
            foreach ($pattern->getActions() as $action) {
                $matcher = $pattern->getMatcher();
                foreach ($this->parse($matcher) as $collection) {
                    if (!$matcher->match($collection)) continue;
                    $fileEditor = new ParserFileEditor($collection);
                    $action->execute($fileEditor);
                    $fileEditor->save();
                }
            }
        }
    }

    /**
     * @throws \Exception
     */
    public function processRules(): void
    {
        foreach ($this->container as $rule) {
            $this->processRule($rule);
        }
    }
}