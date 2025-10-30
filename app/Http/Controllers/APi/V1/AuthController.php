<?php

namespace App\Http\Controllers\APi\V1;

use App\Http\Controllers\Controller;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    use ApiResponse;

    public function login(Request $request)
    {
        $request->validate([
            'username' => ['required', 'email'],
            'password' => ['required', 'min:8'],
        ]);

        if (!Auth::attempt(['email' => $request->username, 'password' => $request->password])) {
            return response()->json(['message' => 'Invalid credentials'], 400);
        }

        $user = Auth::user();
        $token = $user->createToken('frontend')->plainTextToken;

        return $this->successResponse(data: [
            'token' => $token,
            'user' => $user
        ], message: 'Login successful');
    }

    public function logout(Request $request)
    {
        try {
            $request->user()->currentAccessToken()->delete();
            return $this->successResponse(message: 'Logged out successfully');
        } catch (\Exception $e) {
            return $this->errorResponse(message: 'Failed to logout', code: $e->getCode());
        }
    }

    public function getAuthUser(Request $request)
    {
        return $this->successResponse([
            'user' => $request->user(),
        ]);
    }
}
