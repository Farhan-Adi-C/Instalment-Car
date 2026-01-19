<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Aplication;
use App\Models\InstalmentCar;
use App\Models\Validation;
use Illuminate\Http\Request;

class ApplyingController extends Controller
{
    public function applyInstalment(Request $request){

     $society = $request->user();

           if (!$society) {
            return response()->json([
                'message' => "Unauthorized User"
            ], 401);
        }


        $request->validate([
            "instalment_id" => "required",
            "month" => "required",
            "notes" => "required"
        ]);

        $validation = Validation::where("society_id", $society->id)->first();
        $instalment_car = InstalmentCar::where("id", $request->instalment_id)->first();

        if($validation->status == "pending" || $validation->status == "declined") {
            return response()->json([
                "message" => "Your data validator must be accepted by validator before"
            ], 401);
        }

        if(Aplication::where("society_id", $society->id)->first()){
            return response()->json([
                "message" => "Application for a instalment can only be once"
            ], 401);
        }

        Aplication::create([
            "society_id" => $society->id,
            "car_id" => $request->instalment_id,
            "month" => $request->month,
            "nominal" => $instalment_car->price / $request->month,
            "notes" => $request->notes
        ]);

        return response()->json([
            "message" => "Applying for Instalment successfull"
        ], 200);
    }

    public function getApplicationSociety(Request $request) {
           $society = $request->user();

           if (!$society) {
            return response()->json([
                'message' => "Unauthorized User"
            ], 401);
        }

        $application = Aplication::where("society_id", $society->id)->first();
        $instalment_car = InstalmentCar::with("application")->where("id", $application->car_id)->first();

        return response()->json([
            "instalments" => $instalment_car
        ], 200);

    }
}
