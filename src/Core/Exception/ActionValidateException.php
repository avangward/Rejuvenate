<?php

namespace Rejuvenate\Core\Exception;

class ActionValidateException extends \Exception
{
    const PATTERN = "These arguments {{ arguments }} did not pass validation for the action: {{ class }}";
    public function __construct(mixed $arguments, string $class)
    {
        parent::__construct(str_replace(["{{ arguments }}", "{{ class }}"], [json_encode($arguments), $class], static::PATTERN));
    }
}