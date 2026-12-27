<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    private int $hours = 0;

    public function run(): void
    {
        $first = User::factory()->create(['name' => 'Cliente 1', 'email' => 'cliente1@example.com']);
        $second = User::factory()->create(['name' => 'Cliente 2', 'email' => 'cliente2@example.com']);

        [$shirts, $caps, $trousers, $hoodies] = collect(['Camisetas', 'Gorras', 'Pantalones', 'Sudaderas'])
            ->map(fn (string $name) => Category::create(['name' => $name, 'slug' => strtolower($name)])->id);

        // nombre, precio, precio del proveedor, categoría, disponible, descripción, estado, fecha de publicación en UTC
        $this->product('Camiseta 100% algodón', 1999, 850, $shirts, true);
        $this->product('Camiseta con 100 estrellas', 2500, 900, $shirts, true);
        $this->product('Taza', 950, 300, null, false, 'Una taza de 100 ml');
        $this->product('Calcetines', 500, 120, null, true, 'Son 100% algodón');
        $this->product('Pegatina', 0, 10, null, true, 'De regalo con cualquier pedido');
        $this->product('Gorra gris', 1500, 600, $caps, false);
        $this->product('Bolsa de tela', 950, 300, null, true, 'De algodón, con asas largas');
        $this->product('Camiseta de verano', 1999, 850, $shirts, true, null, 'published', '2030-07-01 08:00:00');

        foreach (['blanca', 'negra', 'verde', 'roja', 'amarilla', 'morada', 'naranja', 'marrón', 'rosa', 'beige'] as $index => $color) {
            $status = $index % 5 === 4 ? 'draft' : 'published';
            $available = $status === 'published' && $index % 5 !== 1;

            $this->product("Camiseta {$color}", 1999, 850, $shirts, $available, 'Algodón orgánico', $status);
            $this->product("Gorra {$color}", 1500, 600, $caps, $available, null, $status);
            $this->product("Sudadera {$color}", 3990, 1900, $hoodies, $available, 'Con capucha', $status);
        }

        foreach (['vaquero', 'corto', 'de lino', 'de pana', 'deportivo'] as $type) {
            $this->product("Pantalón {$type}", 3490, 1600, $trousers, true);
        }

        // cliente, estado, fecha en UTC, producto y cantidad
        $this->order($first, 'paid', '2026-06-30 22:30:00', 1, 3);
        $this->order($first, 'shipped', '2026-07-15 10:00:00', 1, 2);
        $this->order($first, 'cancelled', '2026-07-20 09:15:00', 2, 10);
        $this->order($first, 'paid', '2026-07-31 16:00:00', 7, 1);
        $this->order($first, 'paid', '2026-07-31 21:30:00', 4, 2);
        $this->order($first, 'pending', '2026-07-31 22:30:00', 4, 4);
        $this->order($second, 'paid', '2026-07-08 11:00:00', 3, 1);
        $this->order($second, 'shipped', '2026-08-02 17:40:00', 7, 2);
        $this->order($second, 'pending', '2026-09-12 08:20:00', 2, 1);
    }

    private function product(string $name, int $price, int $cost, ?int $categoryId, bool $isAvailable, ?string $description = null, string $status = 'published', ?string $availableFrom = null): void
    {
        $date = now()->subDay()->subHours($this->hours++);

        Product::forceCreate([
            'name' => $name, 'price' => $price, 'cost_price' => $cost, 'category_id' => $categoryId,
            'status' => $status, 'available_from' => $availableFrom, 'is_available' => $isAvailable,
            'description' => $description, 'created_at' => $date, 'updated_at' => $date,
        ]);
    }

    private function order(User $user, string $status, string $date, int $productId, int $quantity): void
    {
        $order = $user->orders()->forceCreate([
            'status' => $status, 'total' => Product::find($productId)->price * $quantity,
            'created_at' => $date, 'updated_at' => $date,
        ]);

        $order->items()->create(['product_id' => $productId, 'quantity' => $quantity]);
    }
}
