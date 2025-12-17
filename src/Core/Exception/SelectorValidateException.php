<?php

namespace Rejuvenate\Core\Exception;

class SelectorValidateException extends \Exception
{
    const PATTERN = "Validation for selector {{ selector }} failed. The passed arguments {{ arguments }} do not match the validate method implemented in this class.";
    public function __construct(array $arguments, string $class) {
        $message = str_replace("{{ selector }}", $class, static::PATTERN);
        $message = str_replace("{{ arguments }}", json_encode($arguments), $message);
        parent::__construct($message);
    }
}