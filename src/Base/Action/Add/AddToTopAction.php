<?php

namespace Rejuvenate\Base\Action\Add;

use Rejuvenate\Core\Action\AbstractAction;
use Rejuvenate\Core\FileEditor\FileEditorInterface;

class AddToTopAction extends AbstractAction
{
    public function __construct(private readonly string $content) { }

    public function execute(FileEditorInterface $editor): void
    {
        $editor->add(0, $this->content);
    }
}