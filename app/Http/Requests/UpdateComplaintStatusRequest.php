<?php

namespace App\Http\Requests;

use App\Models\Complaint;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateComplaintStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        $complaint = $this->route('complaint');

        return $this->user() !== null
            && $complaint instanceof Complaint
            && $this->user()->can('updateStatus', $complaint);
    }

    public function rules(): array
    {
        return [
            'status' => ['required', 'string', Rule::in(Complaint::STATUSES)],
            'response' => ['nullable', 'string', 'max:3000'],
            'rejection_reason' => ['required_if:status,Rejected', 'nullable', 'string', 'min:10', 'max:2000'],
        ];
    }

    public function messages(): array
    {
        return [
            'rejection_reason.required_if' => 'A rejection reason is mandatory when marking a complaint as Rejected.',
            'rejection_reason.min' => 'Please provide a clear rejection reason (at least 10 characters).',
        ];
    }
}
