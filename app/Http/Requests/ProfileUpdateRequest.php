<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProfileUpdateRequest extends FormRequest
{
    /**
     * Reglas de validación que aplican a esta solicitud.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'lowercase',
                'email',
                'max:255',
                // Ignora el propio usuario al validar unicidad, si no,
                // siempre fallaría porque su email ya existe (es el suyo).
                Rule::unique(User::class)->ignore($this->user()->id),
            ],
            // Datos de contacto y envío: opcionales, el usuario los completa
            // cuando quiera desde su perfil.
            'phone' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:255'],
        ];
    }
}