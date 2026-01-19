<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Validation;
use Illuminate\Container\Attributes\Auth;
use Illuminate\Http\Request;

class ValidationController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'job' => 'required',
            'job_description' => 'required',
            'income' => 'required',
            'reason_accepted' => "required"
        ]);

        $society = $request->user();

        if (!$society) {
            return response()->json([
                'message' => "Unauthorized User"
            ], 401);
        }

        $validation = Validation::where('society_id', $society->id)->first();

        if (!$validation) {
            Validation::create([
                'society_id' => $society->id,
                'job' => $request->job,
                'job_description' => $request->job_description,
                'income' => $request->income,
                'reason_accepted' => $request->reason_accepted,
            ]);
        } else {
            Validation::where('society_id', $society->id)->update([
                'society_id' => $society->id,
                'job' => $request->job,
                'job_description' => $request->job_description,
                'income' => $request->income,
                'reason_accepted' => $request->reason_accepted,
            ]);
        }


        return response()->json([
            "message" => "Request data validation sent successful"
        ], 200);
    }



    public function get(Request $request)
    {
        $society = $request->user();

        if (!$society) {
            return response()->json([
                "message" => "Unauthorized User"
            ]);
        }

        $validation = Validation::where('society_id', $society->id)->first();

        return response()->json([
            "validation" => $validation
        ], 200);
    }
}
