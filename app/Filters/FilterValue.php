<?php

namespace App\Filters;

use Carbon\CarbonImmutable;

final readonly class FilterValue
{
    public function __construct(private mixed $value) {}

    public function isEmpty(): bool
    {
        return blank($this->value);
    }

    public function getStringValue(): string
    {
        return (string) $this->value;
    }

    public function getBooleanValue(): bool
    {
        return (bool) $this->value;
    }

    /** @return list<string> */
    public function getArrayValue(): array
    {
        return array_values((array) $this->value);
    }

    public function getDateValue(): CarbonImmutable
    {
        return CarbonImmutable::parse($this->value, 'Europe/Madrid');
    }

    public function getCentsValue(): int
    {
        return (int) round((float) $this->value * 100);
    }
}
