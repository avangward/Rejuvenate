<?php

namespace Rejuvenate\Core\Exception;

class MatcherValidateException extends \Exception
{
    const string PATTERN = "Matcher: {{ class }} failed argument validation. Please check the rules where this matcher is used and verify that the arguments are correct. You can see the expected arguments in the validateArguments method of the matcher.";
    public function __construct(string $class)
    {
        parent::__construct(str_replace("{{ class }}", $class, self::PATTERN));
    }
}