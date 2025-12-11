<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Category;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Str;

class CategoriesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories = Category::with('parent')->get();

        // dd($categories);
        

         

        return view('categories.index', compact('categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // $parents = Category::all();
        $parents = Category::whereNull('parent_id')->get();
        $category = new Category();

        return view('categories.create', compact('parents', 'category'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|unique:categories,name|max:255',
            'parent_id' => 'nullable|exists:categories,id',
        ]);

         $request->merge([
                'slug' => Str::slug($request->post('name'))
            ]);

        $category = category::create($request->all());

        // dd($request->all());
        
        return Redirect::route('categories.index')
        // return back()
            ->with('success', 'Category created!');

    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $category = Category::findOrFail($id);

        return view ('categories.show', compact('category') );
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $category = Category::findOrFail($id);

        $parents = Category::where('id', '<>', $id)
            ->where(function($query) use ($id) {
                $query->whereNull('parent_id')
                    ->orWhere('parent_id', '<>', $id);
            }
        )->get();

        return view ('categories.edit', compact ('category', 'parents'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
       $category = Category::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|unique:categories,name|max:255',
            'parent_id' => 'nullable|exists:categories,id',
            'slug' => 'unique:categories,slug'
        ]);

        $data = $request->all();
        $category->update($data);

        return Redirect::route('categories.index')
            ->with('success', 'Category updated!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $category = Category::findOrFail($id);
        $category->delete();

        return Redirect::route('categories.index')
            ->with('success', 'Category deleted!');
    }
}
