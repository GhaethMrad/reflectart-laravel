<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Client;
use Illuminate\Support\Str;


class ClientController extends Controller
{
    public function index()
    {
        $clients = Client::orderBy('created_at', 'desc')->get();
        return view('tables.Clients.index', compact('clients'));
    }

    public function create()
    {
        return view('tables.Clients.create');
    }

    public function store(Request $request)
    {

        $request->validate([
            'name' => 'required|string|max:255',
            'image_path' => 'required',
        ], [
            'image.required' => 'The image field is required.',
            'image.image' => 'Please upload a valid image file.',


        ]);


        $slug = Str::slug($request->name, '-');

        $newImgName = uniqid() . '-' . $slug . '.' . $request->image_path->extension();
        $request->image_path->move(public_path('clients'), $newImgName);


        Client::create([
            'name' => $request->input('name'),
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

            Client::whereIn('id', $messageIds)->delete();
            return response()->json(['success' => true, 'message' => 'Client deleted successfully.']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Error deleting Clients.']);
        }
    }
}
