<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class Information extends Model
{
   
    protected $fillable = [
        'description_about',
        'description_team',
        'description_service',
        'description_addresse_1',
        'description_addresse_2',
        'lan',
        'tan',
        'account_Fecbook_instgram',
        'email',
        'website_url',
        'phone'
    ];
}
