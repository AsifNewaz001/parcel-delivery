<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Tymon\JWTAuth\Facades\JWTAuth;
use Tymon\JWTAuth\Exceptions\JWTException;

class CheckJWT
{
    public function handle(Request $request, Closure $next)
    {
        try {
            $token = $request->bearerToken();
            if (!$token) {
                $token = $request->query('token') ?: session('jwt_token');
            }

            if ($token) {
                $user = JWTAuth::setToken($token)->authenticate();
                if ($user) {
                    auth()->setUser($user);
                    return $next($request);
                }
            }

            return redirect('/auth');
        } catch (JWTException $e) {
            return redirect('/auth');
        }
    }
}


