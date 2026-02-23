<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $category = Category::all();
        return view('category.index', compact('category'));
    }

 

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
         $category = Category::create($request->all());
        $success = "Category Telah Ditambahkan";
        return redirect()->route('category.index')->with('success', $success);
    }



    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Category $category)
    {
        $category->update($request->all());
        $success = "Category Telah Diupdate";
        return redirect()->route('category.index')->with('success', $success);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Category $category)
    {
        $category->delete();
        $success = "Category Telah Dihapus";
        return redirect()->route('category.index')->with('success', $success);
    }
}
