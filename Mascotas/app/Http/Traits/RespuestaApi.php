<?php

namespace App\Http\Traits;

trait RespuestaApi
{
    public function respuesta($data = null, $status = 200, $message = null, $error = null){
        return response()->json([
            'data' => $data,
            'message' => $message,
            'error' => $error
        ], $status);
    }
}
