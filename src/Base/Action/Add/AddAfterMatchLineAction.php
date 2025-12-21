<?php declare(strict_types=1);

namespace Rejuvenate\Base\Action\Add;

use Rejuvenate\Core\Action\ActionInterface;
use Rejuvenate\Core\FileEditor\FileEditorInterface;
use Rejuvenate\Core\FileEditor\Parser\ParserFileEditorInterface;
use Rejuvenate\Core\Parser\Result\ParserResultInterface;

class AddAfterMatchLineAction implements ActionInterface
{
    public function __construct(private readonly string $content) { }

    public function execute(FileEditorInterface $editor): void
    {
        /** @var $editor ParserFileEditorInterface */
        $editor->each(function (ParserResultInterface $match) use ($editor) {
            $editor->add($match->getLine(), $match->useMatchSpacing($this->content));
        });
    }
}