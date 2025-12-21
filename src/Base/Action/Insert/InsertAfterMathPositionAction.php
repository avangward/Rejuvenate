<?php

namespace Rejuvenate\Base\Action\Insert;

use Rejuvenate\Core\Action\ActionInterface;
use Rejuvenate\Core\FileEditor\FileEditorInterface;
use Rejuvenate\Core\FileEditor\Parser\ParserFileEditorInterface;
use Rejuvenate\Core\Parser\Result\ParserResultInterface;

class InsertAfterMathPositionAction implements ActionInterface
{
    public function __construct(private readonly string $content) { }

    public function execute(FileEditorInterface $editor): void
    {
        /** @var $editor ParserFileEditorInterface */
        $editor->each(function(ParserResultInterface $match) use ($editor) {
            $editor->replace($match->getLine(), str_replace($match->getMatch(), $match->getMatch()." ".$this->content, $match->getContentLine()));
        });
    }
}