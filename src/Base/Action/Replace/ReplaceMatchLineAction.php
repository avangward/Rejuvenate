<?php declare(strict_types=1);

namespace Rejuvenate\Base\Action\Replace;

use Rejuvenate\Core\Action\AbstractAction;
use Rejuvenate\Core\FileEditor\FileEditorInterface;
use Rejuvenate\Core\FileEditor\Parser\ParserFileEditorInterface;
use Rejuvenate\Core\Parser\Result\ParserResultInterface;

class ReplaceMatchLineAction extends AbstractAction
{
    public function __construct(private readonly string $replacer) {}

    public function execute(FileEditorInterface $editor): void
    {
        /** @var $editor ParserFileEditorInterface */
        $editor->each(function(ParserResultInterface $result) use($editor) {
            $editor->replace($result->getLine(), $this->useLineSpacing($result->getContentLine(), $this->replacer));
        });
    }
}