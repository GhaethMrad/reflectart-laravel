<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\Request;
use App\Http\Requests\StoreProjectRequest;
use App\Http\Requests\UpdateProjectRequest;
use Illuminate\Support\Facades\Storage;

class ProjectsController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(Project::class, 'project');
    }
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

    public function show(Project $project)
    {
        $project->load(['images' => function ($query) {
            $query->orderBy('created_at', 'desc');
        }]);

        return view('tables.projects.show_images', compact('project'));
    }
    


    public function create()
    {
        $this->authorize('create', Project::class);
        return view('tables.projects.create');
    }


    public function store(StoreProjectRequest $request)
    {
        $this->authorize('create', Project::class);

        $validated = $request->validated();

        $project = Project::create([
            'title' => $validated['title'],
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

    public function destroy(Project $project)
    {
        $this->authorize('delete', $project);

        foreach ($project->images as $image) {
            if (Storage::disk('public')->exists($image->path)) {
                Storage::disk('public')->delete($image->path);
            }
        }

        $project->images()->delete();
        $project->delete();

        return redirect()->route('projects.index')->with('success', 'Deleted Successfuly');
    }


 
}
