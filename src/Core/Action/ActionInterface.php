<?php

namespace Rejuvenate\Core\Action;

use Rejuvenate\Core\FileEditor\FileEditorInterface;

interface ActionInterface
{
    public function execute(FileEditorInterface $editor): void;
}