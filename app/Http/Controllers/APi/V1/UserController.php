<?php

namespace App\Http\Controllers\APi\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use App\Models\User;
use App\Services\UserService;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class UserController extends Controller
{
    use ApiResponse;

    public function __construct(protected UserService $service)
    {
    }

    public function getData()
    {
        $data = $this->service->getUserList(\request('per_page', 10));
        return $this->paginatedResponse(
            data: UserResource::collection($data),
            message: 'User data fetched successfully.'
        );
    }


    public function createUser(Request $request)
    {
        $validatedData = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8'],
        ]);

        try {
            $user = User::create([
                'name' => $validatedData['name'],
                'email' => $validatedData['email'],
                'password' => bcrypt($validatedData['password']),
            ]);
            return $this->successResponse(
                data: new UserResource($user),
                message: 'User created successfully.',
                code: 201
            );
        } catch (\Exception $e) {
            return $this->errorResponse(message: 'Failed to create user.', code: 500, errors: $e->getMessage());
        }

    }

    public function deleteUser(User $user)
    {
        try {
            $user->delete();
            return $this->successResponse(
                message: 'User deleted successfully.'
            );
        } catch (\Exception $e) {
            return $this->errorResponse(message: 'Failed to delete user.', code: 500, errors: $e->getMessage());
        }

    }
}
