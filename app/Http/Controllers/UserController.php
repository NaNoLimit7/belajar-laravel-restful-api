<?php

namespace App\Http\Controllers;

use App\Http\Requests\UserLoginRequest;
use App\Http\Requests\UserRegisterRequest;
use App\Http\Requests\UserUpdateRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserController extends Controller
{
    public function register(UserRegisterRequest $request): JsonResponse
    {
        $data = $request->validated(); // mengambil data yang sudah divalidasi pada UserRegisterRequest

        if (User::where('username', $data['username'])->count() == 1) {
            // cek apakah username inputan ada di database?
            throw new HttpResponseException(response([
                "errors" => [
                    "username" => [
                        "username already registered"
                    ]
                ]
            ], 400));
        }

        $user = new User($data);
        $user->password = Hash::make($data['password']);
        $user->save();

        return (new UserResource($user))->response()->setStatusCode(201); // tipe kembalian menggunakan jsonresponse karena status code 201, sedangkan userresouce defaultnya 200
    }

    public function login(UserLoginRequest $request): UserResource
    {
        $data = $request->validated();

        $user = User::where('username', $data['username'])->first(); // method first digunakan untuk mengambil username yang pertama
        if (!$user || !Hash::check($data['password'], $user->password)) {
            throw new HttpResponseException(response([
                "errors" => [
                    "message" => [
                        "username or password wrong"
                    ]
                ]
            ], 401));
        }

        $user->token = Str::uuid()->toString();
        $user->save(); // agar token tersimpan bersama data user

        return new UserResource($user);
    }

    public function get(Request $request): UserResource
    {
        $user = Auth::user(); // untuk mengambil user yang sedang login sekarang
        return new UserResource($user);
    }

    public function update(UserUpdateRequest $request): UserResource
    {
        $data = $request->validated();

        /** @var User $user */ // type hinting; agar ide mengenali $user adalah model eloquent user
        $user = Auth::user();

        if (isset($data['name'])) { // isset() untuk mengirimkan data yang ada di argumentnya
            $user->name = $data['name'];
        }

        if (isset($data['password'])) {
            $user->password = Hash::make($data['password']);
        }

        $user->save();

        return new UserResource($user);
    }

    public function logout(Request $request): JsonResponse {
        
        /** @var User $user */
        $user = Auth::user();
        $user->token = null;
        $user->save();

        return response()->json([
            'data' => [
                true
            ]
        ])->setStatusCode(200);
    }
}
