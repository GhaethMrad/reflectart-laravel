<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;

class ServicesController extends Controller
{

    public function index()
    {

        $services = Service::get();

        if ($services->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'No services found',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $services,
        ], 200);
    }
}
