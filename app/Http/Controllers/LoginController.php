<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\utils\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class LoginController extends Controller
{
    public function login(Request $request): JsonResponse{
        try{
            $validator = Validator::make($request->all(), [
                'email' => 'required|string|email|max:255',
                'password' => 'required|string|min:6',
            ]);

            if($validator->fails()){
                return ApiResponse::error("Error de validacion",400, $validator->errors());
            }

            $usuario = User::where('email',$request->email)->first();

            if(!$usuario || !Hash::check($request->password, $usuario->password)){
                return ApiResponse::error("Credenciales incorrectas",401);
            }

            if ($usuario->deleted_at != null){
                return ApiResponse::error("Usuario inactivo",401);
            }

            return ApiResponse::success(
                "Inicio de sesion exitoso",
                ['token'=>$usuario->createToken('login',['*'],now()->addMinutes(24*60))->plainTextToken]
            );

        }catch (\Exception $e){
            Log::error("Error en login: ".$e->getMessage());
            return ApiResponse::error("Error al intentar iniciar sesion");
        }
    }
}
