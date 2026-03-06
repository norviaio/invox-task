<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AnalyzeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'image_path' => ['required', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'image_path.required' => 'image_path は必須です。',
            'image_path.string' => 'image_path は文字列で指定してください。',
            'image_path.max' => 'image_path は255文字以内で指定してください。',
        ];
    }
}
