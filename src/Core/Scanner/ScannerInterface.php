<?php declare(strict_types=1);

namespace Rejuvenate\Core\Scanner;

use Rejuvenate\Core\Parser\Provider\ParserProviderInterface;

interface ScannerInterface extends ParserProviderInterface
{
    public function getPath(): string;
}