<?php

use App\Enums\Filters\OrderFilters;
use App\Models\Order;
use App\Models\User;

beforeEach(function () {
    [$this->user, $this->other] = User::factory()->count(2)->create();
});

test('cada cliente solo ve sus pedidos', function () {
    $order = $this->user->orders()->create(['total' => 1999]);
    $this->other->orders()->create(['total' => 2500]);

    $response = $this->actingAs($this->user)
        ->get("/orders?user_id={$this->other->id}")
        ->assertOk();

    expect($response['orders']->modelKeys())->toBe([$order->id]);
});

test('el día elegido está completo', function (
    string $day, array $dates,
) {
    foreach ($dates as $date) {
        $this->user->orders()->forceCreate([
            'total' => 1999, 'created_at' => $date,
        ]);
    }

    $orders = OrderFilters::apply(
        Order::query(), ['from' => $day, 'to' => $day],
    )->get();

    $shown = $orders->map->created_at->map->toDateTimeString();

    expect($shown->all())->toBe([$dates[1], $dates[2]]);
})->with([
    'en verano' => ['2026-07-31', [
        '2026-07-30 21:59:59', '2026-07-30 22:00:00',
        '2026-07-31 21:59:59', '2026-07-31 22:00:00',
    ]],
    'en invierno' => ['2026-01-31', [
        '2026-01-30 22:59:59', '2026-01-30 23:00:00',
        '2026-01-31 22:59:59', '2026-01-31 23:00:00',
    ]],
    'un día de 23 horas' => ['2026-03-29', [
        '2026-03-28 22:59:59', '2026-03-28 23:00:00',
        '2026-03-29 21:59:59', '2026-03-29 22:00:00',
    ]],
]);
