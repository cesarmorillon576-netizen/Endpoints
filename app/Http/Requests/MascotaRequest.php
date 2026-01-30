<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class MascotaRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'mascotas.nombre' => 'required|string|max:50',
            'mascotas.edad' => 'required|integer|min:0',
            'mascotas.animal' => 'required|string|max:50',
            'mascotas.sexo' => 'required|string',
            'mascotas.imagen' => 'nullable|string|max:1000',
            //'idjuguete' => 'required',
            'juguetes' => 'array',
            'dulces' => 'array',
            'medicinas' => 'array',
            'mascotas' => 'array'
        ];
    }

    
}
