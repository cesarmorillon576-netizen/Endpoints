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

    public function index()
    {
        $dulces = Dulce::all();

        return $this->respuesta(
            $dulces,
            200,
            'Dulces obtenidos correctamente',
            null
        );
    }

    public function store(DulceRequest $request)
    {
        $dulce = Dulce::create($request->all());
        Http::fake([
            'http://localhost:8000/api/v1/dulces' => Http::response([
                'success' => true,
                'message' => 'Simulación medicina salio bien',
                'data' => [
                    'id' => 999,
                    'nombre' => 'Medicina simuladaaaa'
                ],
                'error' => null
            ], 200)
        ]);
        $respuestaExterna = $this->microServicio('store', $dulce->id);
        return $this->respuesta(
            [
                'dulce' => $dulce,
                'medicina' => $respuestaExterna
            ],
            200,
            'Dulce creado correctamente y enviado',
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
        $dulce->update($request->all());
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
            $respuesta = match ($metodo) {
                'index' => Http::get('http://localhost:8000/api/v1/dulces'),
                'store' => Http::post('http://localhost:8000/api/v1/dulces', $data),
                'show' => Http::get('http://localhost:8000/api/v1/dulces/' . $data),
                'update' => Http::put('http://localhost:8000/api/v1/dulces/' . $data),
                'destroy' => Http::delete('http://localhost:8000/apiv1//dulces/' . $data)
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
}
