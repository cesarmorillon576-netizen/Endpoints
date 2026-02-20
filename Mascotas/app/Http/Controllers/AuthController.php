<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Http\Traits\RespuestaApi;

class AuthController extends Controller
{
    use RespuestaApi;

    public function login(Request $request){
        
        // Manejar preflight de CORS
        /*if ($request->isMethod('OPTIONS')) {
            return response()->json([], 200)->withHeaders([
                'Access-Control-Allow-Origin' => '*',
                'Access-Control-Allow-Methods' => 'POST, OPTIONS',
                'Access-Control-Allow-Headers' => 'Content-Type, Authorization, X-Requested-With',
            ]);
        }*/

        $user = User::where('email', $request->email)->first();
        
        if(!$user){
            return $this->respuesta(null, 401, 'Usuario no encontrado', 'error');
        }
        
        if(Hash::check($request->password, $user->password)){
            $token = $user->createToken($request->email)->plainTextToken;
            return $this->respuesta(
                ['token' => $token],
                200,
                'Login exitoso',
                null
            );
        }

        return $this->respuesta(null, 401, 'Credenciales incorrectas', 'error');
    }

}
