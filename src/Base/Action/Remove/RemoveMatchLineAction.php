<?php declare(strict_types=1);

namespace Rejuvenate\Base\Action\Remove;

use Rejuvenate\Core\Action\AbstractAction;
use Rejuvenate\Core\FileEditor\FileEditorInterface;
use Rejuvenate\Core\FileEditor\Parser\ParserFileEditorInterface;
use Rejuvenate\Core\Parser\Result\ParserResultInterface;

class RemoveMatchLineAction extends AbstractAction
{

    public function execute(FileEditorInterface $editor): void
    {
        /** @var $editor ParserFileEditorInterface */
        $editor->each(function (ParserResultInterface $result) use ($editor) {
            $editor->remove($result->getLine());
        });
    }
}