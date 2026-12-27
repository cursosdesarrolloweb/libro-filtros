<?php

namespace App\Filters\Products;

use App\Filters\Shared\DateToFilter;

class AvailableToFilter extends DateToFilter
{
    protected string $column = 'available_from';
}
