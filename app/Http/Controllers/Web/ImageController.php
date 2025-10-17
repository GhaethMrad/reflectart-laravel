<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Image;
use App\Models\Project;
use Illuminate\Http\Request;

class ImageController extends Controller
{
    public function create($id)
    {
        $project = Project::orderBy('created_at', 'desc')->find($id);
    
        if (!$project) {
            return redirect()->back()->with('error', 'The project is not found.');
        }
    
        return view('tables.projects.create_image', compact('project'));
    }
    

    
    public function store(Request $request, $id)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg',
        ]);

        $project = Project::find($id);

        if (!$project) {
            return redirect()->back()->with('error', 'The project is not found');
        }

        $path = $request->file('image')->store('images', 'public');

        $project->images()->create([
            'path' => $path,
        ]);

        return redirect()->route('projects.show', $id )->with('success', 'added successfully');
    }


    public function destroy(Image $image)
    {
        if (file_exists(storage_path('app/public/' . $image->path))) {
            unlink(storage_path('app/public/' . $image->path));
        }

        $image->delete();

        return redirect()->back()->with('success', 'deleted successfully');
    }
}
