<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\InstalmentCar;
use Illuminate\Http\Request;

class InstalmentCarController extends Controller
{
    public function getAll(Request $request) {

    $request->headers->set("Accept", "application/json");

        $society = $request->user();

           if (!$society) {
            return response()->json([
                'message' => "Unauthorized User"
            ], 401);
        }

        $cars = InstalmentCar::with("available_month")->get();

        return response()->json([
            "cars" => $cars
        ], 200);

    }


    public function getById(Request $request, $id) {
       $society = $request->user();

           if (!$society) {
            return response()->json([
                'message' => "Unauthorized User"
            ], 401);
        }

        $instalment_car = InstalmentCar::with('available_month')->where('id', $id)->first();

        return response()->json(["instalment" => $instalment_car] , 200 );

    }
}
