<?php

namespace Rejuvenate\Base\Action\Wrap;

use Rejuvenate\Core\Action\ActionInterface;
use Rejuvenate\Core\FileEditor\FileEditorInterface;
use Rejuvenate\Core\FileEditor\Parser\ParserFileEditorInterface;
use Rejuvenate\Core\Parser\Result\ParserResultInterface;

class WrapMatchLineAction implements ActionInterface
{
    public function __construct(
        private readonly string $before,
        private readonly string $after
    ) { }

    public function execute(FileEditorInterface $editor): void
    {
        /** @var $editor ParserFileEditorInterface */
        $editor->each(function(ParserResultInterface $match) use ($editor) {
            $editor->replace($match->getLine(), $this->before.$match->getContentLine().$this->after);
        });
    }
}