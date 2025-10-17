<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Brief;
use App\Models\Message;
use App\Models\Project;

class PublicController extends Controller
{
    public function index()
    {
     
        $M_Count = Message::count();
        $P_Count = Project::count();
        $B_Count = Brief::count();
        $messages = Message::orderBy('created_at', 'desc')->where('is_new', true)->get();
        $briefs = Brief::orderBy('created_at', 'desc')->where('is_new', true)->get();

        
        return view('public', compact('messages', 'briefs' ,'M_Count','B_Count','P_Count',));
    }



}
