<?php

namespace App\Http\Controllers;

use App\Http\Requests\CatalogProductRequest;
use App\ViewModels\Products\CatalogProductViewModel;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(CatalogProductRequest $request): View
    {
        return view(
            'products.index',
            new CatalogProductViewModel($request->validated()),
        );
    }
}
