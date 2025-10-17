<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Information;

class InformationController extends Controller
{
    public function index(){
        $informations = Information::get();

        if ($informations->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'No informations found',
            ], 404);
        }
    
        return response()->json([
            'success' => true,
            'data' => $informations,
        ], 200);
    }
}

