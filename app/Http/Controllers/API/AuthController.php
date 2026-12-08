<?php

// пространство имен, где находится контроллер
namespace App\Http\Controllers\API;

// необходимые классы
use Illuminate\Http\Request;
use App\Models\User;
use Hash;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;

class AuthController extends Controller
{
    public function create(){
    }

    // Регистрация
    public function signUp(Request $request){
        $request->validate([
            'name'=>'required',
            'email'=>'required|email|unique:App\Models\User',
            'password'=>'required|min:6',
        ]);

        $user = User::create([
            'name' => request('name'),
            'email' => request('email'),
            'password' => Hash::make(request('password')),
        ]);
        
        $token = $user -> createToken('myAppToken')->plainTextToken;
        $response = [
            'user' => $user,
            'token' => $token,
        ];
        return response()->json($response, 200);
    }

    public function login(){
    }

    // Авторизация
    public function customLogin(Request $request){
        $request->validate([
            'email'=>'required|email',
            'password'=>'required|min:6',
        ]);

        // вводимые данные
        $credentials = [
            'email'=>request('email'),
            'password'=>request('password'),
        ];

        // проверка вводимого пароя с паролем из бд
        if(!Auth::attempt($credentials)){
            return response()->json(['message' => 'Логин некорректен'], 401);
        }

        $user = User::where('email', request('email'))->first();
        $token = $user -> createToken('myAppToken')->plainTextToken;

        $response = [
            'user' => $user,
            'token' => $token,
        ];

        return response()->json($response, 200);
    }

    // Выход
    public function logout(Request $request){
        $request->user()->currentAccessToken()->delete();
        return response()->json(['message' => 'Выход произошел успешно'], 200);
    }

}
