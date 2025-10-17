<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Information;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class InformationController extends Controller
{
    public function index()
    {
        return view('public_information.information')
         ->with('information', Information::get());
    }



    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'description_about' => 'required|string',
            'description_team' => 'required|string',
            'description_service' => 'required|string',
            'description_addresse_1' => 'required|string',
            'description_addresse_2' => 'required|string',
            'email' =>    'required|email|max:255',
            'website_url' => 'required|url',
            'account_Fecbook_instgram' => 'required|string',
            'phone' => 'required|string'
        ]);

        
        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        Information::where('id', $id)->update([
            'description_about'=>$request->input('description_about'),
            'description_team'=>$request->input('description_team'),
            'description_service'=>$request->input('description_service'),
            'description_addresse_1'=>$request->input('description_addresse_1'),
            'description_addresse_2'=>$request->input('description_addresse_2'),
            'email'=>$request->input('email'),
            'website_url'=>$request->input('website_url'),
            'account_Fecbook_instgram'=>$request->input('account_Fecbook_instgram'),
            'phone'=>$request->input('phone')
        ]);

       return redirect()->route('public_information.index')->with('success','Done Edit');

    }
}
