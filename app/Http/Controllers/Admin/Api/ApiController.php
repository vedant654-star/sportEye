<?php

namespace App\Http\Controllers\Admin\Api;

use App\Http\Controllers\Controller;
use App\Models\Admin\Expert;
use Illuminate\Http\Request;

class ApiController extends Controller
{
    public function listExpert() {

        $experts =  Expert::all();

        $experts->transform(function ($expert) {
            $expert->avatar = $expert->avatar
                ? asset('storage/' . $expert->avatar)
                : null;

            return $expert;
        });

        return response()->json([
            'status'  => true,
            'message' => 'Expert list fetched successfully',
            'data'    => $experts,
        ], 200);
    }
}
