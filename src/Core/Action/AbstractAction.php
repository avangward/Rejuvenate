<?php

namespace Rejuvenate\Core\Action;

use Rejuvenate\Core\FileEditor\FileEditorInterface;

abstract class AbstractAction implements ActionInterface
{
    public function useLineSpacing(string $content, string $output): string
    {
        $spacing = strspn($content, " ");
        return str_repeat(" ", $spacing).$output;
    }
}