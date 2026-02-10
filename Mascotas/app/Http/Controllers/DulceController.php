<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Dulce;
use App\Http\Requests\DulceRequest;
use App\Http\Traits\RespuestaApi;
use Http;

class DulceController extends Controller
{
    use RespuestaApi;

    public function funciona(){
        return $this->respuesta(null, 200, 'me quiero matar', null);
    }

    public function index()
    {
        $dulces = Dulce::all();
        
        //$datos = $this->microServicio('index');
        return $this->respuesta(
            [
                'dulces' => $dulces/*,
                'medicina' => $datos*/
            ],
            200,
            'Dulces obtenidos correctamente',
            error: null
        );
    }

    public function store(DulceRequest $request)
    {
        $datos = $request->validated()['dulce'];
        $datos['id_juguete'] = $request->validated()['id_juguete'];
        $dulce = Dulce::create($datos);
        
        $response = $this->microServicio('store', 
            [
                'dulce_id' =>$dulce->id,
                "medicinas"=> $request->validated()['medicina']
                ]);

        return $this->respuesta(
            [
                'dulce' => $dulce,
                'respuesta' => $response
            ],
            200,
            'Dulce creado correctamente',
            null
        );
    }

    public function show(Dulce $dulce)
    {
        return $this->respuesta(
            $dulce,
            200,
            'Dulce obtenido correctamente',
            null
        );
    }

    public function update(DulceRequest $request, Dulce $dulce)
    {
        $dulce->update($request->validated()['dulces']);
        return $this->respuesta(
            $dulce,
            200,
            'Dulce actualizado correctamente',
            null
        );
    }

    public function destroy(Dulce $dulce)
    {
        $dulce->delete();
        return $this->respuesta(
            null,
            200,
            'Dulce eliminado correctamente',
            null
        );
    }

    private function microServicio($metodo = 'index', $data = null)
    {
        try {
            // Obtener token del microservicio de medicina
            $token = $this->obtenerTokenMedicina();
            
            $respuesta = match ($metodo) {
                'index' => Http::acceptJson()
                    ->withToken($token)
                    ->get('https://marshlike-lanita-unstumbling.ngrok-free.dev/api/medicines'),
                'store' => Http::acceptJson()
                    ->withToken($token)
                    ->post('http://localhost:8001/api/prueba', $data),
                'show' => Http::acceptJson()
                    ->withToken($token)
                    ->get('http://localhost:8000/api/v1/dulces/' . $data),
                'update' => Http::acceptJson()
                    ->withToken($token)
                    ->put('http://localhost:8000/api/v1/dulces/' . $data),
                'destroy' => Http::acceptJson()
                    ->withToken($token)
                    ->delete('http://localhost:8000/apiv1/dulces/' . $data)
            };
            if ($respuesta->successful()) {
                return $respuesta->json();
            }
            throw new \Exception('Error en microservicio: ' . $respuesta->body());
        } catch (\Exception $e) {
            return [
                'error' => $e->getMessage()
            ];
        }
    }

    private function obtenerTokenMedicina()
    {
        try {
            $loginResponse = Http::acceptJson()->post('http://localhost:8001/api/login', [
                'email' => 'test@test.com',
                'password' => 'password'
            ]);

            if ($loginResponse->successful()) {
                return $loginResponse->json()['data']['token'];
            }
            throw new \Exception('Error al obtener token del microservicio');
        } catch (\Exception $e) {
            throw new \Exception('Error en login microservicio: ' . $e->getMessage());
        }
    }
    
}

