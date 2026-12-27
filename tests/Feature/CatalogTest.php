<?php

use App\Models\Category;
use App\Models\Product;

beforeEach(function () {
    $shirts = Category::factory()->create();
    $caps = Category::factory()->create([
        'name' => 'Gorras', 'slug' => 'gorras',
    ]);

    foreach ([
        ['name' => 'Camiseta 100% lino', 'category_id' => $shirts->id],
        [
            'name' => 'Camiseta roja', 'category_id' => $shirts->id,
            'price' => 2500, 'is_available' => false,
        ],
        [
            'name' => 'Gorra con 100 estrellas', 'price' => 950,
            'category_id' => $caps->id, 'is_available' => false,
        ],
        ['name' => 'Pegatina', 'price' => 0, 'description' => 'Vinilo'],
        [
            'name' => 'Camiseta sin publicar', 'status' => 'draft',
            'description' => 'Con letras de vinilo',
        ],
    ] as $product) {
        Product::factory()->create($product);
    }
});

test('cada filtro muestra sus productos', function (
    string $query, array $names,
) {
    expect(catalog($query))->toBe($names);
})->with([
    'el nombre' => ['q=roja', ['Camiseta roja']],
    'la descripción' => ['q=vinilo', ['Pegatina']],
    'el símbolo %' => ['q=100%25', ['Camiseta 100% lino']],
    '2 categorías' => ['category[]=camisetas&category[]=gorras', [
        'Camiseta 100% lino', 'Camiseta roja',
        'Gorra con 100 estrellas',
    ]],
    'precio mínimo' => ['min_price=20', ['Camiseta roja']],
    'precio máximo' => ['max_price=19,99', [
        'Camiseta 100% lino', 'Gorra con 100 estrellas',
        'Pegatina',
    ]],
    'los gratuitos' => ['max_price=0', ['Pegatina']],
    'no disponibles' => ['available=0', [
        'Camiseta roja', 'Gorra con 100 estrellas',
    ]],
    'los más caros' => ['q=camiseta&sort=-price', [
        'Camiseta roja', 'Camiseta 100% lino',
    ]],
]);

test('2 filtros se aplican a la vez', function () {
    expect(catalog('category[]=camisetas&available=0'))
        ->toBe(['Camiseta roja'])
        ->and(catalog('q=camiseta&max_price=20'))
        ->toBe(['Camiseta 100% lino']);
});

test('un filtro no válido vuelve al catálogo', function (
    string $query, string $field,
) {
    $this->get("/products?{$query}")
        ->assertRedirect('/products')
        ->assertSessionHasErrors($field);

    $this->get('/products')->assertOk();
})->with([
    'un array' => ['q[]=a', 'q'],
    'un texto' => ['min_price=abc', 'min_price'],
    'al revés' => ['min_price=30&max_price=20', 'max_price'],
    'otra columna' => ['sort=cost_price', 'sort'],
    'todo el catálogo' => ['per_page=100000', 'per_page'],
]);

test('la página 2 conserva los filtros', function () {
    $response = $this->get('/products?available=0&per_page=1');

    $this->get($response['products']->nextPageUrl())
        ->assertOk()
        ->assertSee('Gorra con 100 estrellas');
});

test('la exportación tiene los mismos productos', function () {
    $file = $this->get('/products/export?category=camisetas')
        ->assertOk()
        ->streamedContent();

    expect($file)->toContain('Camiseta roja')
        ->toContain('19,99')
        ->not->toContain('Gorra')
        ->not->toContain('Camiseta sin publicar');
});

test('los enlaces que ya existen siguen funcionando', function (
    string $query, array $names,
) {
    expect(catalog($query))->toBe($names);
})->with([
    'una categoría' => ['category=camisetas', [
        'Camiseta 100% lino', 'Camiseta roja',
    ]],
    'los más baratos' => ['sort=price', [
        'Pegatina', 'Gorra con 100 estrellas',
        'Camiseta 100% lino', 'Camiseta roja',
    ]],
    'los disponibles' => ['available=1', [
        'Camiseta 100% lino', 'Pegatina',
    ]],
    'el formulario vacío' => [
        'q=&category=&min_price=&max_price=&sort=name', [
            'Camiseta 100% lino', 'Camiseta roja',
            'Gorra con 100 estrellas', 'Pegatina',
        ],
    ],
]);
