<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Database\QueryException;

class HomeController extends Controller
{
    public function index()
    {
        $products = collect();
        $databaseReady = true;
        try {
            $products = Product::available()->orderByDesc('ID_Product')->limit(6)->get();
        } catch (QueryException $e) {
            // La interfaz se puede revisar aunque la base aún no se haya importado.
            report($e);
            $databaseReady = false;
        }

        return view('index', compact('products', 'databaseReady'));
    }
}
