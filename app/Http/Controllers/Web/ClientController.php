<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Client;
use Illuminate\Support\Str;
use App\Http\Requests\StoreClientRequest;
use App\Http\Requests\UpdateClientRequest;
use Illuminate\Support\Facades\Storage;


class ClientController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(Client::class, 'client');
    }
    public function index()
    {
        $clients = Client::orderBy('created_at', 'desc')->get();
        return view('tables.Clients.index', compact('clients'));
    }

    public function create()
    {
        $this->authorize('create', Client::class);
        return view('tables.Clients.create');
    }

    public function store(StoreClientRequest $request)
    {
        $this->authorize('create', Client::class);

        $validated = $request->validated();

        $slug = Str::slug($validated['name'], '-');
        $newImgName = uniqid() . '-' . $slug . '.' . $request->image_path->extension();

        $request->image_path->move(public_path('clients'), $newImgName);

        Client::create([
            'name' => $validated['name'],
            'image_path' => $newImgName,
        ]);

        return redirect()->route('clients.index')->with('success', 'Done Create');
    }




    public function destroy(Request $request)
    {
        try {
            $messageIds = $request->input('client_ids', []);

            if (empty($messageIds)) {
                return response()->json(['success' => false, 'message' => 'No Client selected.']);
            }

            $clients = Client::whereIn('id', $messageIds)->get();

            foreach ($clients as $client) {
                if ($client->image_path && file_exists(public_path('clients/' . $client->image_path))) {
                    unlink(public_path('clients/' . $client->image_path));
                }
            }

            Client::whereIn('id', $messageIds)->delete();

            return response()->json(['success' => true, 'message' => 'Client deleted successfully.']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Error deleting Clients.']);
        }
    }
}
