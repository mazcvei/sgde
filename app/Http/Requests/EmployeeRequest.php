<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
class EmployeeRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    
    public function rules()
    {
        $employeeId = $this->route('employee');

        $isUpdate = !is_null($employeeId);

        return [
            'name' => 'required|string|min:3|max:150',
            'lastname' => 'required|string|min:5|max:150',

            'password' => [
                $isUpdate ? 'nullable' : 'required',
                'string',
                'min:8',
                'max:255',
                'confirmed',
            ],

            'email' => [
                'required',
                'email',
                'max:150',
                Rule::unique('users', 'email')->ignore($employeeId),
            ],

            'dni' => [
                'required',
                'string',
                'max:20',
                'regex:/^[XYZ]?\d{5,8}[A-Z]$/',
                Rule::unique('users', 'dni')->ignore($employeeId),
            ],

            'departament_id' => 'required|exists:departaments,id',
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'El nombre es obligatorio',
            'name.min' => 'El nombre debe tener al menos 5 caracteres',

            'lastname.required' => 'Los apellidos son obligatorios',

            'email.required' => 'El email es obligatorio',
            'email.email' => 'Formato de email inválido',
            'email.unique' => 'Este email ya está registrado',

            'dni.required' => 'El DNI/NIE es obligatorio',
            'dni.regex' => 'Formato de DNI/NIE inválido',
            'dni.unique' => 'Este DNI ya existe',

            'departament_id.required' => 'Selecciona un departamento',
            'departament_id.exists' => 'Departamento no válido'
        ];
    }

}
