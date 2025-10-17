<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Brief extends Model
{
    protected $fillable = [
        'date',
        'client_type',
        'client_name',
        'company_name',
        'phone',
        'email',
        'website_url',
        'company_work',
        'company_brief',
        'project_name',
        'project_type',
        'about_project',
        'logo_type',
        'path_logo',
        'path_logo1',
        'path_logo2',
        'colors_favorite',
        'for_who',
        'special_audience',
        'kind_logo',
        'special_idea',
        'final_deadline',
    ];
}
