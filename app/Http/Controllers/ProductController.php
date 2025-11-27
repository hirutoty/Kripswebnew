<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function search(Request $request)
    {
        $query = $request->input('search');
        $products = Product::where('name', 'like', "%{$query}%")->get();

        return view('welcome', ['products' => $products]);
    }
}
