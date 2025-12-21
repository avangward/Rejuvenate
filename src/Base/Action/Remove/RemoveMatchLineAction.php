<?php declare(strict_types=1);

namespace Rejuvenate\Base\Action\Remove;

use Rejuvenate\Core\Action\ActionInterface;
use Rejuvenate\Core\FileEditor\FileEditorInterface;
use Rejuvenate\Core\FileEditor\Parser\ParserFileEditorInterface;
use Rejuvenate\Core\Parser\Result\ParserResultInterface;

class RemoveMatchLineAction implements ActionInterface
{

    public function execute(FileEditorInterface $editor): void
    {
        /** @var $editor ParserFileEditorInterface */
        $editor->each(function (ParserResultInterface $match) use ($editor) {
            $editor->remove($match->getLine());
        });
    }
}