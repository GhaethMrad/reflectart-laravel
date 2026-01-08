<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;

class CategoriesController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(Category::class, 'category');
    }
  

    public function index(Request $request)
    {
        $query = $request->input('search'); 
    
        $categories = Category::orderBy('created_at', 'desc')->with(['images' => function ($query) {
            $query->limit(3); 
        }])
            ->when($query, function ($q) use ($query) {
                $q->where('title', 'LIKE', '%' . $query . '%'); 
            })
            ->get();
    
        return view('tables.Categories.index', compact('categories', 'query')); 
    }
    


    public function create()
    {
        $this->authorize('create', Category::class);
        return view('tables.Categories.create');
    }


    public function store(StoreCategoryRequest $request)
    {
        $this->authorize('create', Category::class);

        $validated = $request->validated();

        $images = $request->file('images') ?? [];

        if (count($images) > 3) {
            return redirect()->back()->with('error', 'You can not upload more 3 images ');
        }

        if (count($images) < 3) {
            return redirect()->back()->with('error', 'You can not upload less 3 images ');
        }

        $category = Category::create(['title' => $validated['title']]);

        foreach ($images as $image) {
            $path = $image->store('images', 'public');
            $category->images()->create(['path' => $path]);
        }

        return redirect()->route('categories.index')->with('success', 'Category created successfully!');
    }




    public function edit(Category $category)
    {
        return view('tables.Categories.edit', compact('category'));
    }


    public function update(UpdateCategoryRequest $request, Category $category)
    {
        $this->authorize('update', $category);

        $validated = $request->validated();

        $category->update(['title' => $validated['title']]);

        if ($request->hasFile('images')) {
            $newImages = $request->file('images');

            if (count($newImages) !== 3) {
                return redirect()->back()->with('error', 'You must upload exactly 3 images.');
            }

            foreach ($category->images as $image) {
                Storage::disk('public')->delete($image->path);
                $image->delete();
            }

            foreach ($newImages as $image) {
                $path = $image->store('images', 'public');
                $category->images()->create(['path' => $path]);
            }
        }

        return redirect()->route('categories.index')->with('success', 'Category updated successfully!');
    }



    public function destroy(Category $category)
    {
        $this->authorize('delete', $category);

        foreach ($category->images as $image) {
            Storage::disk('public')->delete($image->path);
            $image->delete();
        }

        $category->delete();

        return redirect()->route('categories.index')->with('success', 'Category and associated images deleted successfully!');
    }
}
