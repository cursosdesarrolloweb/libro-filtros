<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Http\Requests\IndexProductRequest;
use App\ViewModels\Products\IndexProductViewModel;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(IndexProductRequest $request): View
    {
        return view(
            'panel.products.index',
            new IndexProductViewModel($request->validated()),
        );
    }
}
