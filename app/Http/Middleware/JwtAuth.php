<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Tymon\JWTAuth\Facades\JWTAuth;
use Tymon\JWTAuth\Exceptions\JWTException;
use Tymon\JWTAuth\Exceptions\TokenExpiredException;
use Tymon\JWTAuth\Exceptions\TokenInvalidException;

class JwtAuthMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  string|null  $guard
     * @return mixed
     */
    public function handle(Request $request, Closure $next, $guard = null)
    {
        try {
            // Try to get token from header or session (for backward compatibility)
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
                return redirect('/login')->with('error', 'Anda harus login untuk mengakses halaman ini');
            }

            // Set token and authenticate
            JWTAuth::setToken($token);
            $user = JWTAuth::authenticate($token);

            if (!$user) {
                if ($request->expectsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'User tidak ditemukan'
                    ], 401);
                }
                return redirect('/login')->with('error', 'Sesi Anda telah berakhir');
            }

            // Attach user to request
            $request->merge(['user' => $user]);
            auth()->setUser($user);

        } catch (TokenExpiredException $e) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Token telah kadaluarsa'
                ], 401);
            }
            return redirect('/login')->with('error', 'Sesi Anda telah berakhir');
            
        } catch (TokenInvalidException $e) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Token tidak valid'
                ], 401);
            }
            return redirect('/login')->with('error', 'Token tidak valid');
            
        } catch (JWTException $e) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Token error: ' . $e->getMessage()
                ], 401);
            }
            return redirect('/login')->with('error', 'Error autentikasi');
        }

        return $next($request);
    }
}

