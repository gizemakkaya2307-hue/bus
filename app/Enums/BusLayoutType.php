<?php

namespace App\Enums;

enum BusLayoutType: string
{
    case TWO_PLUS_ONE = '2+1';
    case TWO_PLUS_TWO = '2+2';

    public function label(): string
    {
        return $this->value;
    }

    public function seatsPerRow(): int
    {
        return match ($this) {
            self::TWO_PLUS_ONE => 3,
            self::TWO_PLUS_TWO => 4,
        };
    }

    /**
     * @return array<int, string>
     */
    public function columns(): array
    {
        return match ($this) {
            self::TWO_PLUS_ONE => ['A', 'B', 'C'],
            self::TWO_PLUS_TWO => ['A', 'B', 'C', 'D'],
        };
    }
}
