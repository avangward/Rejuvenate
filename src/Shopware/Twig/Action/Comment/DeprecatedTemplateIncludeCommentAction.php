<?php

namespace Rejuvenate\Shopware\Twig\Action\Comment;

use Rejuvenate\Core\FileEditor\FileEditorInterface;
use Rejuvenate\Core\FileEditor\Parser\ParserFileEditorInterface;
use Rejuvenate\Core\Parser\Result\ParserResultInterface;

class DeprecatedTemplateIncludeCommentAction extends AbstractTwigCommentAction
{
    const DEPRECATED_TEMPLATE = "TODO: Has been deprecated! Use {{ newTemplate }} instead.";
    public function __construct(
        private readonly string $newTemplate
    ) { }

    public function execute(FileEditorInterface $editor): void
    {
        /** @var $editor ParserFileEditorInterface */
        $editor->each(function (ParserResultInterface $match) use ($editor) {
            $editor->add($match->getLine() - 1, implode("\n", [
                $match->useMatchSpacing($this->header()),
                $match->useMatchSpacing("{# TODO: Template: ".trim($match->getContentLine())." #}"),
                $match->useMatchSpacing("{# ".str_replace("{{ newTemplate }}", $this->newTemplate, self::DEPRECATED_TEMPLATE)." #}"),
                $match->useMatchSpacing($this->footer())
            ]));
        });
    }
}