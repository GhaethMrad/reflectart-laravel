<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Brief;
use Illuminate\Http\Request;

class BriefController extends Controller
{
    public function store(Request $request){

          $validatedData = $request->validate([
            'date' => 'required|date',
            'client_type' => 'required|in:new,curret',
            'client_name' => 'required|string|max:255',
            'company_name' => 'required|string|max:255',
            'phone' => 'required|string|max:15',
            'email' => 'required|email',
            'website_url' => 'required|url',
            'company_work' => 'required|string',
            'company_brief' => 'required|string',
            'project_name' => 'required|string|max:255',
            'project_type' => 'required|string|max:255',
            'about_project' => 'required|string',
            'logo_type' => 'required|in:iconic,typeface,letter,compoanion,characters,arabic_calligraphy',
            'path_logo' => 'file|mimes:jpg,jpeg,png|nullable',
            'path_logo1' => 'file|mimes:jpg,jpeg,png|nullable',
            'path_logo2' => 'file|mimes:jpg,jpeg,png|nullable',
            'colors_favorite' => 'required|string',
            'for_who' => 'required|in:MEN,KIDS,YOUTH,WOMEN,All',
            'special_audience' => 'nullable|string',
            'kind_logo' => 'required|in:FUN,ADVENTURE,CONSISTENCY,POWER,QUALITY',
            'special_idea' => 'nullable|string',
            'final_deadline' => 'required|date',
        ]);

        if ($request->hasFile('path_logo')) {
            $file = $request->file('path_logo');
            
            $filename = time() . '_' . preg_replace('/[^a-zA-Z0-9_.]/', '_', $file->getClientOriginalName());           
            $destinationPath = public_path('uploads/logos');            
            $file->move($destinationPath, $filename);
            $validatedData['path_logo'] = 'uploads/logos/' . $filename;
        }  
        
        if ($request->hasFile('path_logo1')) {
            $file1 = $request->file('path_logo1');
            
            $filename1 = time() . '_' . preg_replace('/[^a-zA-Z0-9_.]/', '_', $file1->getClientOriginalName());           
            $destinationPath1 = public_path('uploads/logos');            
            $file1->move($destinationPath1, $filename1);
            $validatedData['path_logo1'] = 'uploads/logos/' . $filename1;
        }  
        
        if ($request->hasFile('path_logo2')) {
            $file2 = $request->file('path_logo2');
            
            $filename2 = time() . '_' . preg_replace('/[^a-zA-Z0-9_.]/', '_', $file->getClientOriginalName());           
            $destinationPath2 = public_path('uploads/logos');            
            $file2->move($destinationPath2, $filename2);
            $validatedData['path_logo2'] = 'uploads/logos/' . $filename2;
        }
        
        

        // Create the brief in the database
        $brief = Brief::create($validatedData);

        // Return a JSON response
        return response()->json([
            'success' => true,
            'message' => 'Brief created successfully.',
            'data' => $brief
        ], 201);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed.',
                'errors' => $validator->errors()
            ], 422);
        }
        
    }
}
