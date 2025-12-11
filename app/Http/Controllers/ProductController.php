<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
    public function index()
    {
        // Database থেকে সব products আনো
        $products = Product::all();

        // view-এ পাঠাও
        return view('frontend.products', compact('products'));
    }
}
