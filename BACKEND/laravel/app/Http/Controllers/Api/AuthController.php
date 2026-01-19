<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Regional;
use App\Models\Society;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(Request $request)
    {

        $request->validate([
            'id_card_number' => 'required',
            'password' => 'required'
        ]);

        $society = Society::where('id_card_number', $request->id_card_number)->first();

        if (!$society || !Hash::check($request->password, $society->password)) {

            return response()->json([
                "message" => "ID card number or password incorrect"
            ], 401);
        }

        $token = $society->createToken('society-token')->plainTextToken;

        return response()->json([
            "name" => $society->name,
            "born_date" => $society->born_date,
            "gender" => $society->gender,
            "address" => $society->address,
            "token" => $token,
            "regional" => $society->regional
        ], 200) ;
    }

    public function logout(Request $request) {

        if(!$request->user()){
            return response()->json([
            "message" => "Invalid token"
        ], 401);
        }

        $request->user()->currentAccessToken()->delete();


        return response()->json([
            "message" => "Logout success"
        ], 200);

    }
}
