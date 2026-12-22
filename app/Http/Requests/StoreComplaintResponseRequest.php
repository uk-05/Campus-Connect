<?php

namespace App\Http\Requests;

use App\Models\Complaint;
use Illuminate\Foundation\Http\FormRequest;

class StoreComplaintResponseRequest extends FormRequest
{
    public function authorize(): bool
    {
        $complaint = $this->route('complaint');

        return $this->user() !== null
            && $complaint instanceof Complaint
            && $this->user()->can('respond', $complaint);
    }

    public function rules(): array
    {
        return [
            'response' => ['required', 'string', 'min:5', 'max:3000'],
        ];
    }
}
