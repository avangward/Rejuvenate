<?php declare(strict_types=1);

namespace Rejuvenate\Base\Action\Decorator;

use Rejuvenate\Core\Action\AbstractAction;
use Rejuvenate\Core\FileEditor\FileEditorInterface;

class OnceAction extends AbstractAction
{
    public function __construct(private readonly AbstractAction $decorator) {}

    public function execute(FileEditorInterface $editor): void
    {
        $content = $editor->getFile()->getStringContent();
        $contentArray = $editor->getFile()->getContent();

        $this->decorator->execute($editor);

        $changedContent = $editor->getLastOperation();

        if ($changedContent) {
            if (str_contains($content, $changedContent->getContent())) {
                $editor->getFile()->setContent($contentArray);
            }
        }
    }
}