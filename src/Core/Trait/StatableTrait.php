<?php declare(strict_types=1);

namespace Rejuvenate\Core\Trait;

trait StatableTrait
{
    private mixed $state = null;

    private function changeState(mixed $newState): mixed
    {
        $pastState = $this->state;
        $this->state = $newState;
        return $pastState;
    }
}