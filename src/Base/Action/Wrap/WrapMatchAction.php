<?php

namespace Rejuvenate\Base\Action\Wrap;

use Rejuvenate\Core\Action\AbstractAction;
use Rejuvenate\Core\FileEditor\FileEditorInterface;
use Rejuvenate\Core\FileEditor\Parser\ParserFileEditorInterface;
use Rejuvenate\Core\Parser\Result\ParserResultInterface;

class WrapMatchAction extends AbstractAction
{
    public function __construct(
        private readonly string $before,
        private readonly string $after
    ) { }

    public function execute(FileEditorInterface $editor): void
    {
        /** @var $editor ParserFileEditorInterface */
        $editor->each(function(ParserResultInterface $result) use ($editor) {
            $editor->replace($result->getLine(), str_replace($result->getMatch(), $this->before.$result->getMatch().$this->after, $result->getContentLine()));
        });
    }
}