<?php

namespace App\Http\Controllers;

use App\ViewModels\Orders\IndexOrderViewModel;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        return view(
            'orders.index',
            new IndexOrderViewModel($request->query()),
        );
    }
}
