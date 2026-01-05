<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCommentRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; // Public endpoint
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $rules = [
            'content' => 'required|string|min:3|max:5000',
            'parent_id' => 'nullable|exists:comments,id',
        ];

        // If user is not authenticated, require name and email
        if (!$this->user()) {
            $rules['name'] = 'required|string|max:255';
            $rules['email'] = 'required|email|max:255';
        }

        return $rules;
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'content.required' => 'O conteúdo do comentário é obrigatório.',
            'content.min' => 'O comentário deve ter pelo menos 3 caracteres.',
            'content.max' => 'O comentário não pode exceder 5000 caracteres.',
            'name.required' => 'O nome é obrigatório para visitantes.',
            'email.required' => 'O email é obrigatório para visitantes.',
            'email.email' => 'O email deve ser válido.',
            'parent_id.exists' => 'O comentário pai não existe.',
        ];
    }
}

