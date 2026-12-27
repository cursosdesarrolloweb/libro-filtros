<?php

namespace App\Models;

use App\Enums\OrderStatus;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'status', 'total'];

    protected function casts(): array
    {
        return ['status' => OrderStatus::class];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function scopeWithStatus(
        Builder $query, ?string $status,
    ): void {
        $query->when($status !== null, fn (Builder $query) => $query
            ->where('status', $status));
    }

    public function scopeCreatedFrom(
        Builder $query, ?string $date,
    ): void {
        $query->when($date !== null, fn (Builder $query) => $query
            ->where('created_at', '>=', CarbonImmutable::parse(
                $date, 'Europe/Madrid',
            )->startOfDay()->setTimezone(config('app.timezone'))));
    }

    public function scopeCreatedUntil(
        Builder $query, ?string $date,
    ): void {
        $query->when($date !== null, fn (Builder $query) => $query
            ->where('created_at', '<=', CarbonImmutable::parse(
                $date, 'Europe/Madrid',
            )->endOfDay()->setTimezone(config('app.timezone'))));
    }
}
