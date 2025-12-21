<?php declare(strict_types=1);

namespace Rejuvenate\Base\Action\Replace;

use Rejuvenate\Core\Action\ActionInterface;
use Rejuvenate\Core\FileEditor\FileEditorInterface;
use Rejuvenate\Core\FileEditor\Parser\ParserFileEditorInterface;
use Rejuvenate\Core\Parser\Result\ParserResultInterface;

class ReplaceInMatchAction implements ActionInterface
{
    public function __construct(
        private readonly string $replacer,
        private readonly string|null $search = null
    ) {}

    public function execute(FileEditorInterface $editor): void
    {
        /** @var $editor ParserFileEditorInterface */
        $editor->each(function (ParserResultInterface $match) use ($editor) {
            $editor->replace($match->getLine(), str_replace($this->search ?? $match->getMatch(), $this->replacer, $match->getContentLine()));
        });
    }
}