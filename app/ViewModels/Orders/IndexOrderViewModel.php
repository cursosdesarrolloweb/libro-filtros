<?php

namespace App\ViewModels\Orders;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\ViewModels\ViewModel;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class IndexOrderViewModel extends ViewModel
{
    /** @param  array<string, mixed>  $filters */
    public function __construct(
        private readonly array $filters,
    ) {}

    public function title(): string
    {
        return 'Mis pedidos';
    }

    /** @return LengthAwarePaginator<int, Order> */
    public function orders(): LengthAwarePaginator
    {
        $filters = $this->filters;

        return Order::where('user_id', $filters['user_id'] ?? null)
            ->when(
                $filters['status'] ?? null,
                fn ($query, $status) => $query
                    ->where('status', $status),
            )
            ->when(
                $filters['from'] ?? null,
                fn ($query, $from) => $query
                    ->where('created_at', '>=', $from),
            )
            ->when(
                $filters['to'] ?? null,
                fn ($query, $to) => $query
                    ->where('created_at', '<=', $to),
            )
            ->latest()
            ->paginate(10);
    }

    /** @return array<string, string> */
    public function statuses(): array
    {
        return OrderStatus::options();
    }
}
