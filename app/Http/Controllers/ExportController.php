<?php

namespace App\Http\Controllers;

use App\Exports\ProductsExport;
use App\Jobs\ExportProductsJob;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class ExportController extends Controller
{
    public function export() {
        return Excel::download(new ProductsExport, 'products.xlsx');
    }

    public function exportProductsQueue() {
        ExportProductsJob::dispatch();
        return response()->json(['message' => 'Export job dispatched.']);
    }
}
