<?php

namespace App\Http\Traits;

trait RespuestaApi
{
    public function respuesta($data = null, $status = 200, $message = null, $error = null){
        return response()->json([
            'data' => $data,
            'message' => $message,
            'error' => $error
        ], $status)/*->withHeaders([
            'Access-Control-Allow-Origin' => '*',
            'Access-Control-Allow-Methods' => 'GET, POST, PUT, DELETE, OPTIONS',
            'Access-Control-Allow-Headers' => 'Content-Type, Authorization, X-Requested-With',
        ]*/;
    }

}
