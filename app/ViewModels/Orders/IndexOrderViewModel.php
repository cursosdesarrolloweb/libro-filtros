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
        private readonly int $userId,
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

        return Order::where('user_id', $this->userId)
            ->withStatus($filters['status'] ?? null)
            ->createdFrom($filters['from'] ?? null)
            ->createdUntil($filters['to'] ?? null)
            ->latest()
            ->latest('id')
            ->paginate(10)
            ->withQueryString();
    }

    /** @return array<string, string> */
    public function statuses(): array
    {
        return OrderStatus::options();
    }
}
