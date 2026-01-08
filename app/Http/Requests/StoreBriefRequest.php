<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBriefRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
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
        ];
    }
}
