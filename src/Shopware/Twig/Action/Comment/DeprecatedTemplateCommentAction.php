<?php

namespace Rejuvenate\Shopware\Twig\Action\Comment;

use Rejuvenate\Core\FileEditor\FileEditorInterface;
use Rejuvenate\Core\FileEditor\Parser\ParserFileEditorInterface;
use Rejuvenate\Core\Parser\Result\ParserResultInterface;

class DeprecatedTemplateCommentAction extends AbstractTwigCommentAction
{
    const DEPRECATED_TEMPLATE = "TODO: Has been deprecated! it's now located in {{ newTemplate }}.";
    public function __construct(
        private readonly string $newTemplate
    ) { }

    public function execute(FileEditorInterface $editor): void
    {
        /** @var $editor ParserFileEditorInterface */
        /** @var $matchResult ParserResultInterface */
        $matchResult = $editor->getParserResultCollection()->first();
        $editor->add(0, implode("\n", [
            $this->header(),
            "{# TODO: Template: ".$matchResult->getContentLine()." #}",
            "{# ".str_replace("{{ newTemplate }}", $this->newTemplate, self::DEPRECATED_TEMPLATE)." #}",
            $this->footer()."\n"
        ]));
    }
}