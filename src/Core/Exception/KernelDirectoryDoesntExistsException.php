<?php

namespace Rejuvenate\Core\Exception;

class KernelDirectoryDoesntExistsException extends \Exception
{
    const PATTERN = "The working directory '{{ directory }}' does not exist, please specify a correct path to the target directory.";
    public function __construct(string $directory)
    {
        parent::__construct(str_replace("{{ directory }}", $directory, static::PATTERN));
    }
}