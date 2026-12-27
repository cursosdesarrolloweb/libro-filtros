<?php

use Database\Seeders\DatabaseSeeder;

test('la portada lleva al catálogo', function () {
    $this->seed(DatabaseSeeder::class);

    $this->get('/')->assertRedirect('/products');
    $this->get('/products')->assertOk();
});
