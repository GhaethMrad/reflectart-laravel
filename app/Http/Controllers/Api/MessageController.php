<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Message;
use App\Http\Requests\StoreMessageRequest;


class MessageController extends Controller
{
    public function send(StoreMessageRequest $request)
    {
        $validated = $request->validated();

        $message = Message::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Contact request sent successfully!',
            'data' => $message
        ], 201);
    }
}
