<?php

namespace App\Http\Controllers;

use App\Http\Requests\IndexOrderRequest;
use App\ViewModels\Orders\IndexOrderViewModel;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(IndexOrderRequest $request): View
    {
        return view(
            'orders.index',
            new IndexOrderViewModel(
                $request->user()->id, $request->validated(),
            ),
        );
    }
}
