<?php

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

pest()->extend(TestCase::class)
    ->use(RefreshDatabase::class)
    ->in('Feature');

/** @return list<string> */
function catalog(string $query = ''): array
{
    $response = test()->get("/products?{$query}")->assertOk();

    return $response['products']->pluck('name')->all();
}
