<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class NoteRequest extends FormRequest
{
    // Si devuelve false, Laravel lanza un error 403
    public function authorize(): bool
    {
        return true;
    }

    // Modificar los datos antes de validar: el checkbox siempre llega como true/false
    protected function prepareForValidation()
    {
        $this->merge([
            'done' => $this->done ? true : false,
        ]);
    }

    // Reglas de validación de las notas
    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'description' => 'required|string|min:10',
            'deadline' => 'required|date',
            'done' => 'nullable|boolean',
        ];
    }
}
