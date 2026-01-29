<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mascota;
use App\Http\Requests\MascotaRequest;
use Illuminate\Support\Facades\Http;

class MascotasController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $mascotas = Mascota::all();
        return response()->json($mascotas);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(MascotaRequest $request)
    {
        $mascota = Mascota::create($request->validated());
        return response()->json($mascota, 201);
    }

    public function microServices() {
        //$dulce = Http::get('https://marshlike-lanita-unstumbling.ngrok-free.dev/api/medicine');
        //$jugetes = Http::get('https://tisa-unrespected-nathaly.ngrok-free.dev/api/juguetes');

        return response()->json([
            'message' => 'Si funcionnoooooooooo',
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $mascota = Mascota::findOrFail($id);
        return response()->json($mascota);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $mascota = Mascota::findOrFail($id);
        $mascota->update($request->all());
        return response()->json($mascota);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $mascota = Mascota::findOrFail($id);
        $mascota->delete();
        return response()->json(null, 204);
    }
}
