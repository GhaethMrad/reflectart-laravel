<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CategoriesController extends Controller
{
  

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
        return view('tables.Categories.create');
    }


    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255|unique:categories,title',
            'images.*' => 'required|image|mimes:jpeg,png,jpg,gif,svg',
        ]);


        if (count($request->file('images')) > 3) {
            return redirect()->back()->with('error', 'You can not upload more 3 images ');
        }

        if (count($request->file('images')) < 3) {
            return redirect()->back()->with('error', 'You can not upload less 3 images ');
        }

        $category = Category::create(['title' => $validated['title']]);

        foreach ($request->file('images') as $image) {
            $path = $image->store('images', 'public');
            $category->images()->create(['path' => $path]);
        }

        return redirect()->route('categories.index')->with('success', 'Category created successfully!');
    }




    public function edit($id)
    {
        $category = Category::findOrFail($id);
        return view('tables.Categories.edit', compact('category'));
    }


    public function update(Request $request, $id)
    {
   
        $category = Category::findOrFail($id);


        $validated = $request->validate([
            'title' => 'required|string|max:255|unique:categories,title,' . $id,
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
        ]);

  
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



    public function destroy($id)
    {
        $category = Category::findOrFail($id);
   

        foreach ($category->images as $image) {
            Storage::disk('public')->delete($image->path);
            $image->delete();
        }

        $category->delete();

        return redirect()->route('categories.index')->with('success', 'Category and associated images deleted successfully!');
    }
}
