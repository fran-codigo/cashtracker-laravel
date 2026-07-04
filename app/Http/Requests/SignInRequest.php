<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class SignInRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            "email" => ["required", "email", "exists:users,email"],
            "password" => ["required"],
        ];
    }

    public function messages(): array
    {
        return [
            "email.required" => "EL correo es obligatorio",
            "email.email" => "EL correo no es válido",
            "email.exists" => "No encontramos una cuenta con ese correo",
            "password.required" => "La contraseña es obligatoria",
        ];
    }
}
