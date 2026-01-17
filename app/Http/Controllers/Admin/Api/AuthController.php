<?php

namespace App\Http\Controllers\Admin\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;

class AuthController extends Controller
{
    /* =========================
       REGISTER STEP 1
       ========================= */
    public function registerStep1(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'mobile_number' => 'required|unique:users',
            'email' => 'nullable|email|unique:users',
            'gender' => 'required',
            'dob' => 'required|date',
            'city' => 'required',
            'state' => 'required',
            'country' => 'required'
        ]);

        $otp = rand(100000, 999999);

        $user = User::create([
            'name' => $request->name,
            'mobile_number' => $request->mobile_number,
            'email' => $request->email,
            'gender' => $request->gender,
            'dob' => $request->dob,
            'city' => $request->city,
            'state' => $request->state,
            'country' => $request->country,
            'otp' => $otp
        ]);

        return response()->json([
            'message' => 'OTP sent successfully',
            'user_id' => $user->id,
            'otp' => $otp // remove in production
        ]);
    }

    /* =========================
       REGISTER STEP 2
       ========================= */
    public function registerStep2(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'gender' => 'required',
            'dob' => 'required|date'
        ]);

        $user = User::find($request->user_id);
        $user->update([
            'gender' => $request->gender,
            'dob' => $request->dob
        ]);

        return response()->json(['message' => 'Step 2 completed']);
    }

    /* =========================
       REGISTER STEP 3
       ========================= */
    public function registerStep3(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'city' => 'required',
            'state' => 'required',
            'country' => 'required'
        ]);

        $user = User::find($request->user_id);
        $user->update([
            'city' => $request->city,
            'state' => $request->state,
            'country' => $request->country
        ]);

        return response()->json(['message' => 'Registration completed']);
    }

    /* =========================
       LOGIN (MOBILE + OTP)
       ========================= */
    public function login(Request $request)
    {
        $request->validate([
            'mobile_number' => 'required|exists:users,mobile_number'
        ]);

        $otp = rand(100000, 999999);

        $user = User::where('mobile_number', $request->mobile_number)->first();
        $user->update(['otp' => $otp]);

        return response()->json([
            'message' => 'OTP sent',
            'otp' => $otp // remove in production
        ]);
    }

    /* =========================
       VERIFY OTP
       ========================= */
    public function verifyOtp(Request $request)
    {
        $request->validate([
            'mobile_number' => 'required',
            'otp' => 'required'
        ]);

        $user = User::where('mobile_number', $request->mobile_number)
                    ->where('otp', $request->otp)
                    ->first();

        if (!$user) {
            return response()->json(['message' => 'Invalid OTP'], 401);
        }

        $user->update([
            'otp' => null,
            'is_verified' => true
        ]);

        return response()->json([
            'message' => 'Login successful',
            'user' => $user
        ]);
    }

    /* =========================
       EDIT PROFILE
       ========================= */
    public function editProfile(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id'
        ]);

        $user = User::find($request->user_id);

        $user->update($request->only([
            'name',
            'email',
            'gender',
            'dob',
            'city',
            'state',
            'country'
        ]));

        return response()->json([
            'message' => 'Profile updated',
            'user' => $user
        ]);
    }
}

