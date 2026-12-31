<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Admin\Category;
use App\Models\Product;
use App\Models\ServiceRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FrontController extends Controller
{
    final public function index()
    {
        $categories = Category::withCount('products')->get();
        $products   = Product::with('category')->latest()->paginate(6);

        return view('home.index', compact('categories', 'products'));
    }

    public function submitServiceRequest(Request $request)
    {
        $data = $request->validate([
            'customer_name' => 'required|string|max:120',
            'email'         => 'required|email|max:150',
            'phone'         => 'nullable|string|max:30',
            'service_type'  => 'required|string|max:120',
            'product_id'    => 'nullable|exists:products,id',
            'notes'         => 'nullable|string|max:1000',
        ]);

        $data['user_id'] = Auth::id();

        ServiceRequest::create($data);

        return back()->with('success', 'تم إرسال طلب الخدمة بنجاح.');
    }
}