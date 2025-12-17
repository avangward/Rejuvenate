<?php declare(strict_types=1);

namespace Rejuvenate\Base\Action\Add;

use Rejuvenate\Core\Action\AbstractAction;
use Rejuvenate\Core\FileEditor\FileEditorInterface;
use Rejuvenate\Core\FileEditor\Parser\ParserFileEditorInterface;
use Rejuvenate\Core\Parser\Result\ParserResultInterface;

class AddBeforeMatchLineAction extends AbstractAction
{
    public function __construct(private readonly string $content) { }

    public function execute(FileEditorInterface $editor): void
    {
        /** @var $editor ParserFileEditorInterface */
        $editor->each(function (ParserResultInterface $result) use ($editor) {
            $editor->add($result->getLine() - 1, $this->useLineSpacing($result->getContentLine(), $this->content));
        });
    }
}