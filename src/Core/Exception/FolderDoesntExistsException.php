<?php

namespace Rejuvenate\Core\Exception;

class FolderDoesntExistsException extends \Exception
{
    const PATTERN = "The directory at the path {{ fullPath }} was not found, please check the correct name of the specified directory.";

    public function __construct(string $fullPath)
    {
        parent::__construct(str_replace("{{ fullPath }}", $fullPath, static::PATTERN));
    }
}