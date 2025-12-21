<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Tymon\JWTAuth\Facades\JWTAuth;
use Tymon\JWTAuth\Exceptions\JWTException;

class JwtAdmin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        try {
            // Try to get token from header or session
            $token = $request->bearerToken() ?? $request->header('Authorization') ?? session('jwt_token');
            
            // Remove 'Bearer ' prefix if present
            if ($token && strpos($token, 'Bearer ') === 0) {
                $token = substr($token, 7);
            }
            
            if (!$token) {
                if ($request->expectsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Token tidak ditemukan'
                    ], 401);
                }
                return redirect('/login')->with('error', 'Anda harus login sebagai admin');
            }

            // Authenticate using admin guard
            JWTAuth::setToken($token);
            
            // Parse token to get payload
            $payload = JWTAuth::getPayload();
            $userId = $payload->get('sub');
            $userType = $payload->get('type');
            
            // Verify user type is admin
            if ($userType !== 'admin') {
                if ($request->expectsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Akses ditolak. Token bukan untuk admin.'
                    ], 403);
                }
                return redirect('/login')->with('error', 'Akses ditolak');
            }
            
            // Find admin by ID
            $user = \App\Models\Admin::find($userId);

            if (!$user) {
                if ($request->expectsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'User tidak ditemukan'
                    ], 401);
                }
                return redirect('/login')->with('error', 'Sesi Anda telah berakhir');
            }

            // Check if user is admin
            if (!($user instanceof \App\Models\Admin)) {
                if ($request->expectsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Akses ditolak. Hanya admin yang dapat mengakses.'
                    ], 403);
                }
                return redirect('/login')->with('error', 'Akses ditolak');
            }

            // Attach user to request
            $request->merge(['user' => $user]);
            auth('admin')->setUser($user);

        } catch (JWTException $e) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Error autentikasi: ' . $e->getMessage()
                ], 401);
            }
            return redirect('/login')->with('error', 'Error autentikasi');
        }

        return $next($request);
    }
}

