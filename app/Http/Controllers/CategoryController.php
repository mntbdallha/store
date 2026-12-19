<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Admin\Category;
class CategoryController extends Controller
{
    public function index(){
        $categories = Category::all();
        return view('admin.categories.index',compact('categories'));
    }

     /**
     * Show the form for creating a new resource.
     * 
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.categories.create');
    }

    /**
     * Store a newly created resource in storage.
     * 
     * @param \Illuminate\Http\Request $request.
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $categories=new category;

        $categories->name=$request->name;

        $categories->save();
        return redirect()->back();

    }



    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $category = Category::find($id);
        return view('admin.categories.edit',compact('category'));
    }

    /**
     * Update the specified resource in storage.
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\Admin\Category $category
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, string $id)
    {
        $category = Category::find($id);

        $category->name=$request->name;
    
        $category->save();
        return redirect('categories');
    }

    /**
     * Remove the specified resource from storage.
     * @param \App\Models\Admin\category $category
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
       $category= Category::find($id);
        if (! $category) {
            return redirect()->back();
        }

        $category->delete();

        return redirect()->back();
}
}