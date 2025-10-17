<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\Request;

class ProjectsController extends Controller
{
    public function index(Request $request)
    {
        $query = $request->input('search'); 

        $projects = Project::orderBy('created_at', 'desc')->with(['images' => function ($query) {
            $query->limit(3);
        }])
            ->when($query, function ($q) use ($query) {
                $q->where('title', 'LIKE', '%' . $query . '%'); 
            })
            ->get();

        return view('tables.projects.index', compact('projects', 'query'));
    }

    public function show($id)
    {
        $project = Project::with(['images' => function ($query) {
            $query->orderBy('created_at', 'desc'); 
        }])->findOrFail($id);
    
        if (!$project) {
            return redirect()->route('projects.index', $id)->with('error', 'Project not found');
        }
    
        return view('tables.projects.show_images', compact('project'));
    }
    


    public function create()
    {
        return view('tables.projects.create');
    }


    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255|unique:projects,title',
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
        ]);

        $project = Project::create([
            'title' => $request->title,
        ]);

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('images', 'public');
                $project->images()->create([
                    'path' => $path,
                ]);
            }
        }

        return redirect()->route('projects.index')->with('success', 'Added Successfuly');
    }

    public function destroy($id)
    {
        $project = Project::find($id);

        if (!$project) {
            return redirect()->route('projects.index')->with('error', 'Tho projects not found ');
        }

        foreach ($project->images as $image) {
            if (file_exists(storage_path('app/public/' . $image->path))) {
                unlink(storage_path('app/public/' . $image->path));
            }
        }

     
        $project->images()->delete();

      
        $project->delete();


        
        return redirect()->route('projects.index')->with('success', 'Deleted Successfuly');
    }


 
}
