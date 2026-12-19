<?php

namespace App\Http\Controllers;

use App\Models\Admin\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function __construct()
    {
        $this->middleware("auth");
    }
    /**
     * Display a listing of the resource.
     * 
     *  @return \Illuminate\Http\Response
     */
    public function index()
    {
        $products = Product::paginate(3);
        $categories = Category::all();
        return view('admin.products.index', compact('products','categories'));
    }

    /**
     * Show the form for creating a new resource.
     * 
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $categories=Category::all();
        return view('admin.products.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     * 
     * @param \Illuminate\Http\Request $request.
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $product=new Product;

        $product->name=$request->name;
        $product->quantity=$request->quantity;
        $product->price=$request->price;
        $product->category_id=$request->category;
        $product->description=$request->description;

        $product->save();
        return redirect('products');

    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
      public function edit(string $id)
     {
         $product = Product::find($id);
         $categories = Category::all();
         $category_name = Category::find($product->category_id)?->name;
         return view('admin.products.edit', compact('product', 'categories','category_name'));
     }
    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
    $product = Product::findOrFail($id);

    $product->name = $request->name;
    $product->quantity = $request->quantity;
    $product->price = $request->price;
    $product->category_id = $request->category;
    $product->description = $request->description;
    $product->save();

    return redirect('/products');
     }

    /**
     * Remove the specified resource from storage.
     * @param \App\Models\Admin\Product $product
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        Product::find($id)->delete();
        return redirect()->back();
    }
}
