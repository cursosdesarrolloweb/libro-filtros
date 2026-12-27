<?php

namespace App\Models;

use App\Enums\OrderStatus;
use App\Enums\ProductStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    use HasFactory;

    private const SORTABLE = [
        'name', 'price', 'created_at', 'units_sold',
    ];

    protected $fillable = [
        'category_id', 'name', 'price', 'description', 'status',
        'available_from', 'is_available',
    ];

    protected $attributes = [
        'status' => 'draft',
        'is_available' => false,
    ];

    protected function casts(): array
    {
        return [
            'status' => ProductStatus::class,
            'available_from' => 'immutable_datetime',
            'is_available' => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function scopeVisible(Builder $query): void
    {
        $query->where('status', ProductStatus::Published)
            ->where(fn (Builder $query) => $query
                ->whereNull('available_from')
                ->orWhere('available_from', '<=', now()));
    }

    public function scopeAvailable(
        Builder $query, ?bool $available,
    ): void {
        $query->when(
            $available !== null,
            fn (Builder $query) => $query
                ->where('is_available', $available),
        );
    }

    public function scopeSearchText(
        Builder $query, ?string $text,
    ): void {
        $like = '%'.preg_replace('/[!%_]/', '!$0', $text ?? '').'%';

        $query->when($text !== null, fn (Builder $query) => $query
            ->whereRaw("name like ? escape '!'", [$like])
            ->orWhereRaw("description like ? escape '!'", [$like]));
    }

    /** @param  list<string>  $slugs */
    public function scopeInCategories(
        Builder $query, array $slugs,
    ): void {
        $query->when($slugs !== [], fn (Builder $query) => $query
            ->whereHas('category', fn (Builder $query) => $query
                ->whereIn('slug', $slugs)));
    }

    public function scopeMinPrice(
        Builder $query, ?string $price,
    ): void {
        $query->when($price !== null, fn (Builder $query) => $query
            ->where('price', '>=', (int) round($price * 100)));
    }

    public function scopeMaxPrice(
        Builder $query, ?string $price,
    ): void {
        $query->when($price !== null, fn (Builder $query) => $query
            ->where('price', '<=', (int) round($price * 100)));
    }

    public function scopeSortedBy(Builder $query, string $sort): void
    {
        $column = ltrim($sort, '-');
        $direction = str_starts_with($sort, '-') ? 'desc' : 'asc';

        if ($column === 'units_sold') {
            $sold = fn (Builder $query) => $query->whereIn('status', [
                OrderStatus::Paid, OrderStatus::Shipped,
            ]);

            $query->withSum([
                'orderItems as units_sold' => fn ($query) => $query
                    ->whereHas('order', $sold),
            ], 'quantity');
        }

        if (in_array($column, self::SORTABLE, true)) {
            $query->orderBy($column, $direction);
        }

        $query->orderBy('id');
    }
}
