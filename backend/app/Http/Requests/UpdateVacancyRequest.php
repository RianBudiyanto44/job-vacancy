<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateVacancyRequest extends FormRequest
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
            'title' => 'sometimes|required|string|max:255',
            'company_name' => 'sometimes|required|string|max:255',
            'location' => 'sometimes|required|string|max:255',
            'employment_type' => 'sometimes|required|string',
            'salary_range' => 'nullable|string',
            'description' => 'sometimes|required|string',
            'position' => 'sometimes|required|string|max:255',
            'candidates_needed' => 'sometimes|required|integer|min:1',
            'active_until' => 'nullable|date|after:today',
            'min_experience' => 'sometimes|required|integer|min:0',
        ];
    }
}
