<?php

namespace App\Services;

use App\Models\User;
use App\Support\ApiResponse;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class LegacyAuth
{
    public static function issueToken(User $user, int $ttlSeconds = 86400): string
    {
        $payload = [
            'user_id' => $user->getKey(),
            'username' => $user->username,
            'role' => $user->role,
            'exp' => now()->addSeconds($ttlSeconds)->timestamp,
        ];

        return base64_encode(json_encode($payload));
    }

    public static function decode(?string $token): ?array
    {
        if (blank($token)) {
            return null;
        }

        $decoded = json_decode(base64_decode($token), true);

        if (!is_array($decoded) || ($decoded['exp'] ?? 0) < time()) {
            return null;
        }

        return $decoded;
    }

    public static function userFromRequest(Request $request): ?User
    {
        $token = self::extractToken($request);
        $payload = self::decode($token);

        if (!$payload) {
            return null;
        }

        return User::whereKey($payload['user_id'] ?? null)->first();
    }

    public static function requireRole(Request $request, array $roles = ['customer']): User
    {
        $user = self::userFromRequest($request);

        if (!$user) {
            throw new HttpResponseException(ApiResponse::error('Token không hợp lệ', 401));
        }

        if ($user->status !== 'active') {
            throw new HttpResponseException(ApiResponse::error('Tài khoản đã bị khóa', 403));
        }

        if (!in_array($user->role, $roles, true)) {
            throw new HttpResponseException(ApiResponse::error('Bạn không có quyền truy cập', 403));
        }

        return $user;
    }

    public static function requireAdmin(Request $request): User
    {
        return self::requireRole($request, ['admin']);
    }

    public static function requireStaff(Request $request): User
    {
        return self::requireRole($request, ['staff', 'admin']);
    }

    public static function verifyPassword(User $user, string $password): bool
    {
        return Hash::check($password, $user->password_hash);
    }

    private static function extractToken(Request $request): ?string
    {
        $header = $request->header('Authorization');

        if ($header && str_starts_with($header, 'Bearer ')) {
            return substr($header, 7);
        }

        return $request->bearerToken();
    }
}

