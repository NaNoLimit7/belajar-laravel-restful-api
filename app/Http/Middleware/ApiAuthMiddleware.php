<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class ApiAuthMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $token = $request->header('Authorization');
        $authenticate = true;

        if (!$token) {
            $authenticate = false;
        }

        $user = User::where('token', $token)->first();
        if (!$user) {
            $authenticate = false;
        }else {
            Auth::login($user); // memasukkan user ke auth::login atau meloginkan $user yang sudah diambil
            // Auth::user(); digunakan untuk mengambil user yang sedang login sekarang untuk melakukan request selanjutnya
        }

        if ($authenticate) {
            return $next($request);
        }else {
            return response()->json([
                'errors' => [
                    'message' => [
                        'unauthorized' //pesan error yang akan muncul ketika token salah pada saat testing
                    ]
                ]
            ])->setStatusCode(401);
        }
        
    }
}
