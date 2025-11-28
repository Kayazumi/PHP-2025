<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\LegacyAuth;
use App\Support\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $user = User::where('username', $credentials['username'])
            ->orWhere('email', $credentials['username'])
            ->first();

        if (!$user || !LegacyAuth::verifyPassword($user, $credentials['password'])) {
            return ApiResponse::error('Thông tin đăng nhập không chính xác', 401);
        }

        if ($user->status !== 'active') {
            return ApiResponse::error('Tài khoản đã bị khóa', 403);
        }

        $user->forceFill(['last_login' => now()])->save();
        $token = LegacyAuth::issueToken($user);

        return ApiResponse::success([
            'user' => $this->formatUser($user),
            'token' => $token,
        ], 'Đăng nhập thành công');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'username' => ['required', 'string', 'max:50', 'unique:users,username'],
            'email' => ['required', 'email', 'max:100', 'unique:users,email'],
            'password' => ['required', Password::min(6)],
            'full_name' => ['required', 'string', 'max:100'],
            'phone' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:255'],
        ]);

        $user = User::create([
            'username' => $data['username'],
            'email' => $data['email'],
            'password_hash' => Hash::make($data['password']),
            'full_name' => $data['full_name'],
            'phone' => $data['phone'] ?? null,
            'address' => $data['address'] ?? null,
            'role' => 'customer',
            'status' => 'active',
        ]);

        $token = LegacyAuth::issueToken($user);

        return ApiResponse::success([
            'user' => $this->formatUser($user),
            'token' => $token,
        ], 'Đăng ký thành công', 201);
    }

    public function forgotPassword(Request $request)
    {
        $data = $request->validate([
            'username' => ['required_without:email', 'string'],
            'email' => ['required_without:username', 'email'],
        ]);

        $user = User::when(isset($data['username']), fn ($query) => $query
            ->where('username', $data['username']))
            ->when(isset($data['email']), fn ($query) => $query
                ->orWhere('email', $data['email']))
            ->first();

        if (!$user) {
            return ApiResponse::error('Không tìm thấy tài khoản', 404);
        }

        if ($user->status !== 'active') {
            return ApiResponse::error('Tài khoản đã bị khóa', 403);
        }

        $user->update(['password_hash' => Hash::make('123456')]);

        return ApiResponse::success([
            'user' => $this->formatUser($user),
            'new_password' => '123456',
        ], 'Đã đặt lại mật khẩu thành công');
    }

    private function formatUser(User $user): array
    {
        return [
            'id' => $user->getKey(),
            'username' => $user->username,
            'email' => $user->email,
            'full_name' => $user->full_name,
            'phone' => $user->phone,
            'address' => $user->address,
            'role' => $user->role,
            'status' => $user->status,
            'last_login' => optional($user->last_login)->toDateTimeString(),
        ];
    }
}
