<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class isDNI implements ValidationRule
{
    // Comprobar que el DNI tiene 8 dígitos y la letra correcta
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $value = strtoupper($value);

        if (!preg_match('/^\d{8}[A-Z]$/', $value)) {
            $fail('El :attribute no tiene un formato válido.');
            return;
        }

        $numero = substr($value, 0, 8);
        $letra = substr($value, -1);
        $letras = 'TRWAGMYFPDXBNJZSQVHLCKE';
        $letraCorrecta = $letras[$numero % 23];

        if ($letra !== $letraCorrecta) {
            $fail('El :attribute no es un DNI válido.');
        }
    }
}
