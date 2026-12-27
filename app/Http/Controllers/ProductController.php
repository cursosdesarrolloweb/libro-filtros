<?php

namespace App\Http\Controllers;

use App\ViewModels\Products\CatalogProductViewModel;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        return view(
            'products.index',
            new CatalogProductViewModel($request->query()),
        );
    }
}
