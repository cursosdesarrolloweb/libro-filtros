<?php

namespace App\Enums;

enum ProductSort: string
{
    case Name = 'name';
    case Cheapest = 'price';
    case MostExpensive = '-price';
    case Newest = '-created_at';
    case BestSelling = '-units_sold';

    public function label(): string
    {
        return match ($this) {
            self::Name => 'Por nombre',
            self::Cheapest => 'Más baratos',
            self::MostExpensive => 'Más caros',
            self::Newest => 'Más recientes',
            self::BestSelling => 'Más vendidos',
        };
    }

    /** @return array<string, string> */
    public static function options(): array
    {
        return collect(self::cases())
            ->mapWithKeys(fn (self $sort) => [
                $sort->value => $sort->label(),
            ])
            ->all();
    }
}
