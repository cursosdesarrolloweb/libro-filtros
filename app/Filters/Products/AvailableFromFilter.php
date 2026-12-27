<?php

namespace App\Filters\Products;

use App\Filters\Shared\DateFromFilter;

class AvailableFromFilter extends DateFromFilter
{
    protected string $column = 'available_from';
}
