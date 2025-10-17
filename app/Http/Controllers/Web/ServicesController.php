<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ServicesController extends Controller
{
    public function index()
    {
        return view('tables.Services.index')->with('services', Service::all());
    }

    public function create()
    {
        return view('tables.Services.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);


        $slug = Str::slug($validated['title'], '-');
        $newImgName = uniqid() . '-' . $slug . '.' . $request->image->extension();


        $imagePath = $request->file('image')->storeAs('images', $newImgName, 'public');


        Service::create([
            'title' => $validated['title'],
            'description' => $validated['description'],
            'image_path' => $imagePath, 
        ]);

        return redirect()->route('services.index')->with('success', 'Created Successfully');
    }

    public function edit($id)
    {
        $service = Service::findOrFail($id);
        return view('tables.Services.edit', compact('service'));
    }

    public function update(Request $request, $id)
    {
        $service = Service::findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

      
        $service->update([
            'title' => $validated['title'],
            'description' => $validated['description'],
        ]);


        if ($request->hasFile('image')) {
            $slug = Str::slug($validated['title'], '-');
            $newImgName = uniqid() . '-' . $slug . '.' . $request->image->extension();

   
            if ($service->image_path) {
                Storage::disk('public')->delete($service->image_path);
            }


            $imagePath = $request->file('image')->storeAs('images', $newImgName, 'public');

          
            $service->image_path = $imagePath;
            $service->save();
        }

        return redirect()->route('services.index')->with('success', 'updated Successfully');
    }
}

