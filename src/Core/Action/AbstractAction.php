<?php

namespace Rejuvenate\Core\Action;

abstract class AbstractAction implements ActionInterface
{
    public function useLineSpacing(string $content, string $output): string
    {
        $spacing = strspn($content, " ");
        return str_repeat(" ", $spacing).$output;
    }
}