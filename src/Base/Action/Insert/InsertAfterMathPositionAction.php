<?php

namespace Rejuvenate\Base\Action\Insert;

use Rejuvenate\Core\Action\AbstractAction;
use Rejuvenate\Core\FileEditor\FileEditorInterface;
use Rejuvenate\Core\FileEditor\Parser\ParserFileEditorInterface;
use Rejuvenate\Core\Parser\Result\ParserResultInterface;

class InsertAfterMathPositionAction extends AbstractAction
{
    public function __construct(private readonly string $content) { }

    public function execute(FileEditorInterface $editor): void
    {
        /** @var $editor ParserFileEditorInterface */
        $editor->each(function(ParserResultInterface $result) use ($editor) {
            $editor->replace($result->getLine(), str_replace($result->getMatch(), $result->getMatch()." ".$this->content, $result->getContentLine()));
        });
    }
}