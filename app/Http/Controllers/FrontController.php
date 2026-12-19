<?php

namespace App\Http\Controllers;
use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class FrontController extends Controller
{
    final public function index()
    {
        $products = Product::all();
        return view('home.index', compact('products'));
    }
}
