<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Http\Requests\StoreServiceRequest;
use App\Http\Requests\UpdateServiceRequest;

class ServicesController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(Service::class, 'service');
    }
    public function index()
    {
        return view('tables.Services.index')->with('services', Service::all());
    }

    public function create()
    {
        return view('tables.Services.create');
    }

    public function store(StoreServiceRequest $request)
    {
        $this->authorize('create', Service::class);

        $validated = $request->validated();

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

    public function edit(Service $service)
    {
        return view('tables.Services.edit', compact('service'));
    }

    public function update(UpdateServiceRequest $request, Service $service)
    {
        $this->authorize('update', $service);

        $validated = $request->validated();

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

