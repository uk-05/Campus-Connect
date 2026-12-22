<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreComplaintRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null && $this->user()->isStudent();
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'min:5', 'max:200'],
            'category_id' => ['required', 'integer', 'exists:complaint_categories,id'],
            'description' => ['required', 'string', 'min:15', 'max:5000'],
            'attachment' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,pdf,doc,docx', 'max:5120'],
        ];
    }

    public function messages(): array
    {
        return [
            'category_id.required' => 'Please select a complaint category so we can automatically route it to the correct department.',
            'attachment.mimes' => 'Only JPG, PNG, WEBP, PDF, DOC, and DOCX files are allowed.',
            'attachment.max' => 'The attachment must not exceed 5 MB.',
        ];
    }
}
