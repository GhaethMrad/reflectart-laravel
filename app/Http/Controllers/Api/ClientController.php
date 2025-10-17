<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Client;

class ClientController extends Controller
{
    public function index()
    {

        $clients = Client::get();

        if ($clients->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'No clients found',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $clients,
        ], 200);
    }
}
