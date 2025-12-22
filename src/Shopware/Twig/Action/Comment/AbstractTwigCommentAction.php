<?php

namespace Rejuvenate\Shopware\Twig\Action\Comment;

use Rejuvenate\Core\Action\ActionInterface;

abstract class AbstractTwigCommentAction implements ActionInterface
{
    protected function header(): string {
        return "{# Rejuvenate Report #}";
    }
    protected function footer(): string {
        return "{# Rejuvenate End Report #}";
    }
}