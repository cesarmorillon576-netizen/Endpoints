<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DulceRequest extends FormRequest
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
            'dulce.nombre' => 'required',
            'dulce.sabor' => 'required',
            'dulce.marca' => 'required',
            'dulce.tipo' => 'required',
            'dulce.id_juguete' => 'required',
            'medicina' => 'required'
        ];
    }

    public function messages()
    {
        return [
            'required' => 'El campo :attribute es obligatorio.'
        ];
    }
}
