<?php

namespace App\Http\Controllers;

use App\Models\Minuman;
use App\Models\Category;
use Illuminate\Http\Request;

class MinumanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $minuman = Minuman::all();
        $category = Category::all();
        return view('minuman.index', compact('minuman', 'category'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $category = Category::all();
        return view('minuman.create', compact('category'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $minuman = Minuman::create($request->all());
        return redirect()->route('minuman.index');

    }

  

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Minuman $minuman)
    {
        $category = Category::all();
        return view('minuman.edit', compact('minuman', 'category'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Minuman $minuman)
    {
        $minuman->update($request->all());
        return redirect()->route('minuman.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Minuman $minuman)
    {
        $minuman->delete();
        return redirect()->route('minuman.index');
    }
}
