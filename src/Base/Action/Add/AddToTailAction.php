<?php

namespace Rejuvenate\Base\Action\Add;

use Rejuvenate\Core\Action\ActionInterface;
use Rejuvenate\Core\FileEditor\FileEditorInterface;

class AddToTailAction implements ActionInterface
{
    public function __construct(private readonly string $content) { }

    public function execute(FileEditorInterface $editor): void
    {
        $editor->add(count($editor->getFile()->getContent()), $this->content);
    }
}