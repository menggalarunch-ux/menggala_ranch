<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Tymon\JWTAuth\Facades\JWTAuth;
use Tymon\JWTAuth\Exceptions\TokenExpiredException;
use Tymon\JWTAuth\Exceptions\TokenInvalidException;
use Tymon\JWTAuth\Exceptions\JWTException;

class AdminAuth
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        // Debug: Log all session data
        \Log::info('AdminAuth: Checking session', [
            'has_token' => session('jwt_token') ? true : false,
            'user_type' => session('user_type'),
            'user_id' => session('user_id'),
            'session_id' => session()->getId(),
            'all_session_keys' => array_keys(session()->all())
        ]);
        
        // Cek session terlebih dahulu
        $token = session('jwt_token');
        $userType = session('user_type');
        
        if (!$token || $userType !== 'admin') {
            \Log::warning('AdminAuth: Session check failed', [
                'has_token' => $token ? true : false,
                'user_type' => $userType,
                'user_id' => session('user_id'),
                'session_id' => session()->getId()
            ]);
            return redirect('/admin/login')->with('error', 'Anda harus login sebagai admin untuk mengakses halaman ini');
        }

        // Validasi JWT token
        try {
            $token = session('jwt_token');
            
            if (!$token) {
                \Log::warning('AdminAuth: Token not found in session');
                session()->forget(['jwt_token', 'user_type', 'user_id', 'user_name']);
                return redirect('/admin/login')->with('error', 'Anda harus login sebagai admin untuk mengakses halaman ini');
            }
            
            // Set token dan coba authenticate dengan guard admin
            try {
                // Method 1: Parse token to get user ID (most reliable)
                JWTAuth::setToken($token);
                $payload = JWTAuth::getPayload($token);
                $userId = $payload->get('sub');
                
                \Log::info('AdminAuth: Parsed token payload', [
                    'user_id' => $userId,
                    'token_preview' => substr($token, 0, 20) . '...'
                ]);
                
                // Find admin by ID
                $user = \App\Models\Admin::find($userId);
                
                // If user not found, try authenticate method as fallback
                if (!$user) {
                    \Log::warning('AdminAuth: Admin not found by ID, trying authenticate method', [
                        'user_id' => $userId
                    ]);
                    $user = JWTAuth::authenticate($token);
                }
                
                \Log::info('AdminAuth: User found', [
                    'user_found' => $user ? true : false,
                    'user_type' => $user ? get_class($user) : 'null',
                    'user_id' => $user ? ($user->ID_Admin ?? 'N/A') : 'N/A'
                ]);
                
            } catch (TokenExpiredException $e) {
                // Re-throw to be handled by outer catch block for refresh logic
                throw $e;
            } catch (\Exception $e) {
                // If payload parsing fails, try direct authenticate
                \Log::warning('AdminAuth: Payload parsing failed, trying direct authenticate', [
                    'error' => $e->getMessage(),
                    'error_class' => get_class($e)
                ]);
                try {
                    JWTAuth::setToken($token);
                    $user = JWTAuth::authenticate($token);
                } catch (TokenExpiredException $expiredEx) {
                    throw $expiredEx;
                }
            }
            
            // Check if authentication failed (returns false)
            if ($user === false || $user === null) {
                \Log::warning('AdminAuth: Authentication failed - user is false/null', [
                    'token_preview' => substr($token, 0, 20) . '...'
                ]);
                
                // Clear invalid session
                session()->forget(['jwt_token', 'user_type', 'user_id', 'user_name']);
                return redirect('/admin/login')->with('error', 'Autentikasi gagal. Silakan login kembali.');
            }
            
            // Pastikan user adalah admin
            if (!($user instanceof \App\Models\Admin)) {
                \Log::warning('AdminAuth: User is not admin', [
                    'user_type' => is_object($user) ? get_class($user) : gettype($user),
                    'user_id' => is_object($user) ? ($user->ID_Admin ?? 'N/A') : 'N/A'
                ]);
                
                // Clear invalid session
                session()->forget(['jwt_token', 'user_type', 'user_id', 'user_name']);
                return redirect('/admin/login')->with('error', 'Akses ditolak. Hanya admin yang dapat mengakses.');
            }
            
            // Refresh session untuk memastikan tidak expired
            // Use put() instead of flash to ensure it persists
            session()->put('jwt_token', $token);
            session()->put('user_type', 'admin');
            session()->put('user_id', $user->ID_Admin);
            session()->put('user_name', $user->Nama_Admin);
            
            // Make sure these are NOT flash data (they should persist)
            // Remove from flash if they exist there
            session()->forget('_flash.old.jwt_token');
            session()->forget('_flash.new.jwt_token');
            session()->forget('_flash.old.user_type');
            session()->forget('_flash.new.user_type');
            
            // Save session explicitly
            session()->save();
            
            \Log::info('AdminAuth: Authentication successful, session refreshed', [
                'user_id' => $user->ID_Admin,
                'session_id' => session()->getId(),
                'jwt_token_exists' => session('jwt_token') ? true : false,
                'user_type_exists' => session('user_type') ? true : false
            ]);
            
        } catch (TokenExpiredException $e) {
            \Log::warning('AdminAuth: Token expired, attempting refresh', [
                'user_id' => session('user_id'),
                'error' => $e->getMessage()
            ]);
            
            // Try to refresh token
            try {
                $token = session('jwt_token');
                $newToken = JWTAuth::refresh($token);
                
                // Update session with new token
                session()->put('jwt_token', $newToken);
                
                // Re-authenticate with new token
                JWTAuth::setToken($newToken);
                $user = JWTAuth::authenticate($newToken);
                
                if ($user && $user instanceof \App\Models\Admin) {
                    \Log::info('AdminAuth: Token refreshed successfully', [
                        'user_id' => $user->ID_Admin
                    ]);
                    
                    // Update session
                    session()->put('user_id', $user->ID_Admin);
                    session()->put('user_name', $user->Nama_Admin);
                    
                    // Continue with request
                    return $next($request);
                }
            } catch (\Exception $refreshException) {
                \Log::error('AdminAuth: Token refresh failed', [
                    'user_id' => session('user_id'),
                    'error' => $refreshException->getMessage()
                ]);
            }
            
            // If refresh failed, clear session and redirect
            session()->forget(['jwt_token', 'user_type', 'user_id', 'user_name']);
            return redirect('/admin/login')->with('error', 'Sesi Anda telah berakhir. Silakan login kembali.');
            
        } catch (TokenInvalidException $e) {
            \Log::warning('AdminAuth: Token invalid', [
                'user_id' => session('user_id'),
                'error' => $e->getMessage()
            ]);
            
            // Clear invalid session
            session()->forget(['jwt_token', 'user_type', 'user_id', 'user_name']);
            return redirect('/admin/login')->with('error', 'Token tidak valid. Silakan login kembali.');
            
        } catch (JWTException $e) {
            \Log::error('AdminAuth: JWT Exception', [
                'user_id' => session('user_id'),
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            // Clear session on error
            session()->forget(['jwt_token', 'user_type', 'user_id', 'user_name']);
            return redirect('/admin/login')->with('error', 'Error autentikasi. Silakan login kembali.');
        }

        return $next($request);
    }
}

