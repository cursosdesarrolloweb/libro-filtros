<?php

namespace App\Http\Controllers;

use App\Http\Requests\CatalogProductRequest;
use App\ViewModels\Products\CatalogProductViewModel;
use App\ViewModels\Products\ExportProductViewModel;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ProductController extends Controller
{
    public function index(CatalogProductRequest $request): View
    {
        return view(
            'products.index',
            new CatalogProductViewModel($request->validated()),
        );
    }

    public function export(
        CatalogProductRequest $request,
    ): StreamedResponse {
        $export = new ExportProductViewModel($request->validated());

        return response()->streamDownload(function () use ($export) {
            $file = fopen('php://output', 'w');
            fwrite($file, "\u{FEFF}");
            fputcsv($file, $export->headings(), ';', escape: '');

            foreach ($export->rows() as $row) {
                fputcsv($file, $row, ';', escape: '');
            }
        }, 'catalogo.csv', ['Content-Type' => 'text/csv']);
    }
}
