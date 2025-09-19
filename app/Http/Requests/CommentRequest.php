<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CommentRequest extends FormRequest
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
            'article_id' => 'required|exists:articles,id',
            'content' => 'required|string|max:1000',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'article_id.required' => 'L\'ID de l\'article est requis.',
            'article_id.exists' => 'L\'article spécifié n\'existe pas.',
            'content.required' => 'Le contenu du commentaire est requis.',
            'content.max' => 'Le commentaire ne peut pas dépasser 1000 caractères.',
        ];
    }
}
