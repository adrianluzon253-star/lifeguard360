<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreEmergencyRequest extends FormRequest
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
            'title' => [
                'required',
                'string',
                'max:255',
                'min:5',
            ],
            'type' => [
                'required',
                'in:fire,flood,crime,medical,gas_leak,hostage,accident,earthquake',
            ],
            'severity' => [
                'required',
                'in:low,medium,high,critical',
            ],
            'status' => [
                'required',
                'in:active,pending,resolved',
            ],
            'location' => [
                'required',
                'string',
                'max:255',
                'min:3',
            ],
            'description' => [
                'required',
                'string',
                'max:2000',
                'min:10',
            ],
            'latitude' => [
                'nullable',
                'numeric',
                'min:-90',
                'max:90',
            ],
            'longitude' => [
                'nullable',
                'numeric',
                'min:-180',
                'max:180',
            ],
            'images' => [
                'nullable',
                'array',
                'max:5',
            ],
            'images.*' => [
                'nullable',
                'image',
                'mimes:jpeg,png,gif,webp',
                'max:5120', // 5MB
            ],
            'responder_ids' => [
                'nullable',
                'array',
            ],
            'responder_ids.*' => [
                'exists:responders,id',
            ],
        ];
    }

    /**
     * Get the error messages for the defined validation rules.
     */
    public function messages(): array
    {
        return [
            'title.required' => 'Please provide a title for the emergency.',
            'title.max' => 'The title cannot exceed 255 characters.',
            'title.min' => 'The title must be at least 5 characters.',
            'type.required' => 'Please select an emergency type.',
            'type.in' => 'The selected emergency type is invalid.',
            'severity.required' => 'Please select a severity level.',
            'severity.in' => 'The selected severity level is invalid.',
            'status.required' => 'Please select an initial status.',
            'status.in' => 'The selected status is invalid.',
            'location.required' => 'Please provide the emergency location.',
            'location.max' => 'The location cannot exceed 255 characters.',
            'location.min' => 'The location must be at least 3 characters.',
            'description.required' => 'Please provide a detailed description.',
            'description.max' => 'The description cannot exceed 2000 characters.',
            'description.min' => 'The description must be at least 10 characters.',
            'latitude.numeric' => 'Latitude must be a valid number.',
            'latitude.min' => 'Latitude must be between -90 and 90.',
            'latitude.max' => 'Latitude must be between -90 and 90.',
            'longitude.numeric' => 'Longitude must be a valid number.',
            'longitude.min' => 'Longitude must be between -180 and 180.',
            'longitude.max' => 'Longitude must be between -180 and 180.',
            'images.array' => 'Images must be an array.',
            'images.max' => 'You can upload a maximum of 5 images.',
            'images.*.image' => 'Each file must be a valid image.',
            'images.*.mimes' => 'Images must be in JPEG, PNG, GIF, or WebP format.',
            'images.*.max' => 'Each image cannot exceed 5MB in size.',
            'responder_ids.array' => 'Responder IDs must be an array.',
            'responder_ids.*.exists' => 'One or more selected responders do not exist.',
        ];
    }

    /**
     * Get custom attributes for validator errors.
     */
    public function attributes(): array
    {
        return [
            'title' => 'emergency title',
            'type' => 'emergency type',
            'severity' => 'severity level',
            'status' => 'initial status',
            'location' => 'emergency location',
            'description' => 'incident description',
            'latitude' => 'latitude coordinate',
            'longitude' => 'longitude coordinate',
            'images' => 'images',
            'images.*' => 'image',
            'responder_ids' => 'responders',
            'responder_ids.*' => 'responder',
        ];
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        // Convert empty strings to null for numeric fields
        if ($this->has('latitude') && $this->latitude === '') {
            $this->merge(['latitude' => null]);
        }

        if ($this->has('longitude') && $this->longitude === '') {
            $this->merge(['longitude' => null]);
        }

        // Ensure responder_ids is an array
        if ($this->has('responder_ids') && !is_array($this->responder_ids)) {
            $this->merge(['responder_ids' => []]);
        }
    }
}
