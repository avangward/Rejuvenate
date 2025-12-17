<?php

namespace Rejuvenate\Core\Exception;

class InvalidRegexException extends \Exception
{
    const PATTERN = "The regular expression {{ regex }} is not valid. The regular expression must have a delimiter at the beginning and at the end. Please try using one of the following delimiters: /, ~, ,";
    public function __construct(string $regex)
    {
        parent::__construct(str_replace("{{ regex }}", $regex, self::PATTERN));
    }
}