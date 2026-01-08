<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Image;
use App\Models\Project;
use Illuminate\Http\Request;
use App\Http\Requests\StoreImageRequest;
use Illuminate\Support\Facades\Storage;

class ImageController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(Image::class, 'image');
    }

    public function create(Project $project)
    {
        $this->authorize('create', Image::class);

        return view('tables.projects.create_image', compact('project'));
    }
    

    
    public function store(StoreImageRequest $request, Project $project)
    {
        $this->authorize('create', Image::class);

        $path = $request->file('image')->store('images', 'public');

        $project->images()->create([
            'path' => $path,
        ]);

        return redirect()->route('projects.show', $project->id)->with('success', 'added successfully');
    }


    public function destroy(Image $image)
    {
        $this->authorize('delete', $image);

        if (Storage::disk('public')->exists($image->path)) {
            Storage::disk('public')->delete($image->path);
        }

        $image->delete();

        return redirect()->back()->with('success', 'deleted successfully');
    }
}
