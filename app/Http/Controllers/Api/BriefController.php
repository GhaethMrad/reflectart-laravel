<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Brief;
use Illuminate\Http\Request;
use App\Http\Requests\StoreBriefRequest;
use Illuminate\Support\Facades\Storage;

class BriefController extends Controller
{
    public function store(StoreBriefRequest $request)
    {
        $validatedData = $request->validated();

        // handle file uploads via Storage to keep paths consistent
        if ($request->hasFile('path_logo')) {
            $validatedData['path_logo'] = $request->file('path_logo')->store('uploads/logos', 'public');
        }

        if ($request->hasFile('path_logo1')) {
            $validatedData['path_logo1'] = $request->file('path_logo1')->store('uploads/logos', 'public');
        }

        if ($request->hasFile('path_logo2')) {
            $validatedData['path_logo2'] = $request->file('path_logo2')->store('uploads/logos', 'public');
        }

        $brief = Brief::create($validatedData);

        return response()->json([
            'success' => true,
            'message' => 'Brief created successfully.',
            'data' => $brief
        ], 201);
    }
}
