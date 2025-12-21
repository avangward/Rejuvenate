<?php

namespace Rejuvenate\Base\Action\Decorator;

use Rejuvenate\Core\Action\ActionInterface;
use Rejuvenate\Core\FileEditor\FileEditorInterface;
use Rejuvenate\Core\FileEditor\Parser\ParserFileEditorInterface;

class DebugAction implements ActionInterface
{
    public function __construct(
        private readonly AbstractAction|null $decorator = null,
        private readonly bool $showOperation = false,
        private readonly bool $showFile = false,
        private readonly bool $showMatches = false
    ) { }

    public function execute(FileEditorInterface $editor): void
    {
        $this->showOperation($editor);
        $this->showFile($editor);
        $this->showMatches($editor);
    }

    private function showOperation(FileEditorInterface $editor): void {
        if ($this->decorator && $this->showOperation) {
            $this->decorator->execute($editor);
            $editor->getFile()->revert();
            var_dump($editor->getLastOperation());
        }
    }

    public function showFile(FileEditorInterface $editor): void
    {
        if ($this->showFile) {
            var_dump($editor->getFile());
        }
    }

    public function showMatches(FileEditorInterface $editor): void
    {
        /** @var $editor ParserFileEditorInterface */
        if ($this->showMatches) {
            var_dump($editor->getParserResultCollection());
        }
    }
}