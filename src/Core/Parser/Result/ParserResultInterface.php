<?php declare(strict_types=1);

namespace Rejuvenate\Core\Parser\Result;

interface ParserResultInterface
{
    public function getLine(): int;
    public function getContentLine(): string;
    public function getTrimContentLine(): string;
    public function getMatch(): string;
    public function getRegex(): string;
    public function useMatchSpacing(string $for): string;
}