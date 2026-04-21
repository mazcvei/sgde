<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreDocumentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check(); // cualquier usuario autenticado
    }

    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:2000',
            'category_id' => 'required|exists:categories,id',

            'filepond' => 'required|string',
        ];
    }

    public function attributes(): array
    {
        return [
            'title' => 'título',
            'description' => 'descripción',
            'category_id' => 'categoría',
            'filepond' => 'archivo',
        ];
    }

   public function messages(): array
    {
        return [
            // Title
            'title.required' => 'El título es obligatorio.',
            'title.string' => 'El título debe ser texto válido.',
            'title.max' => 'El título no puede superar los 255 caracteres.',

            // Description
            'description.string' => 'La descripción debe ser texto válido.',
            'description.max' => 'La descripción no puede superar los 2000 caracteres.',

            // Category
            'category_id.required' => 'Debes seleccionar una categoría.',
            'category_id.exists' => 'La categoría seleccionada no es válida.',

            // FilePond básico
            'filepond.required' => 'Debes subir un archivo.',
            'filepond.string' => 'El archivo enviado no es válido.',
        ];
    }

    /**
     * Validación extra del JSON de FilePond
     */
    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            if (!$this->filepond) {
                return;
            }

            $data = json_decode($this->filepond, true);

            if (!$data) {
                $validator->errors()->add('filepond', 'El archivo no es válido.');
                return;
            }

            // Validar estructura esperada
            if (!isset($data['data'], $data['name'], $data['size'], $data['type'])) {
                $validator->errors()->add('filepond', 'El archivo está corrupto.');
                return;
            }

            // Validar tamaño (5MB)
            if ($data['size'] > 5 * 1024 * 1024) {
                $validator->errors()->add('filepond', 'El archivo supera el tamaño máximo permitido (5MB).');
            }

            // Validar mime types permitidos
            $allowed = [
                'image/jpeg',
                'image/png',
                'application/pdf',
                'application/zip',
                'application/x-zip-compressed',
                'text/plain',
                'application/msword',
                'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            ];

            if (!in_array($data['type'], $allowed)) {
                $validator->errors()->add('filepond', 'Tipo de archivo no permitido.');
            }
        });
    }
}