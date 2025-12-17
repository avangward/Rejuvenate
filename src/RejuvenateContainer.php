<?php declare(strict_types=1);

namespace Rejuvenate;

use Rejuvenate\Core\AbstractContainerBuilder;
use Symfony\Component\DependencyInjection\ParameterBag\ParameterBagInterface;

class RejuvenateContainer extends AbstractContainerBuilder {
    public function __construct(?ParameterBagInterface $parameterBag = null)
    {
        parent::__construct($parameterBag);
    }
}