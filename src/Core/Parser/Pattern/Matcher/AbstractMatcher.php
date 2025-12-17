<?php

namespace Rejuvenate\Core\Parser\Pattern\Matcher;

use Rejuvenate\Core\Exception\InvalidRegexException;

abstract class AbstractMatcher implements MatcherInterface
{
    public function validateRegex(array|string $regex): bool
    {
        if (!is_array($regex)) {
            if (!is_string($regex) || @preg_match($regex, "") === false) {
                throw new InvalidRegexException($regex);
            }
        } else {
            foreach ($regex as $argument) {
                if (!is_string($argument) || @preg_match($argument, "") === false) {
                    throw new InvalidRegexException($argument);
                }
            }
        }

        return true;
    }
}