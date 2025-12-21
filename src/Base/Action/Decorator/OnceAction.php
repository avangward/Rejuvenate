<?php declare(strict_types=1);

namespace Rejuvenate\Base\Action\Decorator;

use Rejuvenate\Core\Action\ActionInterface;
use Rejuvenate\Core\FileEditor\FileEditorInterface;

class OnceAction implements ActionInterface
{
    public function __construct(private readonly ActionInterface $decorate) {}

    public function execute(FileEditorInterface $editor): void
    {
        $content = $editor->getFile()->getStringContent();

        $this->decorate->execute($editor);

        $changedContent = $editor->getLastOperation();

        if ($changedContent) {
            if (str_contains($content, $changedContent->getContent())) {
                $editor->getFile()->revert();
            }
        }
    }
}