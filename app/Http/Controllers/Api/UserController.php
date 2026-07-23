<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    use ApiResponse;

    public function user(Request $request)
    {
        return $this->success([
            'user' => $request->user(),
        ], 'User retrieved successfully');
    }

    public function update(Request $request)
    {
        $user = $request->user();

        $validator = Validator::make($request->all(), [
            'name'  => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
        ]);

        if ($validator->fails()) {
            return $this->error(
                'Validation failed',
                422,
                $validator->errors()
            );
        }

        $user->update($validator->validated());

        return $this->success([
            'user' => $user,
        ], 'User updated successfully');
    }

    public function changePassword(Request $request)
    {
        $user = $request->user();

        $validator = Validator::make($request->all(), [
            'old_password' => 'required|string|min:6',
            'password' => 'required|string|min:6|confirmed',
        ]);

        if ($validator->fails()) {
            return $this->error(
                'Validation failed',
                422,
                $validator->errors()
            );
        }

        if (!Hash::check($validator->validated()['old_password'], $user->password)) {
            return $this->error(
                'Old password is incorrect',
                400
            );
        }

        $user->update([
            'password' => Hash::make($validator->validated()['password']),
        ]);

        return $this->success([
            'user' => $user,
        ], 'Password changed successfully');
    }
}