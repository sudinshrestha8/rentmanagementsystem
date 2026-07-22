<?php

namespace App\Http\Requests\Property;

use App\Enums\PropertyStatus;
use App\Enums\PropertyType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePropertyRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Fine-grained authorization is handled by PropertyPolicy in the controller.
        return $this->user() !== null;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'property_name' => ['required', 'string', 'max:100'],
            'property_type' => ['required', 'string', Rule::in(PropertyType::values())],
            'description' => ['nullable', 'string', 'max:1000'],
            'address' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:120'],
            'state' => ['nullable', 'string', 'max:120'],
            'country' => ['nullable', 'string', 'max:120'],
            'postal_code' => ['nullable', 'string', 'max:20'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'total_units' => ['nullable', 'integer', 'min:0', 'max:10000'],
            'status' => ['required', 'string', Rule::in(PropertyStatus::values())],
        ];
    }

    /**
     * Reject unknown / unexpected fields (mass-assignment defense).
     */
    protected function prepareForValidation(): void
    {
        $allowed = [
            'property_name', 'property_type', 'description', 'address', 'city',
            'state', 'country', 'postal_code', 'latitude', 'longitude',
            'total_units', 'status',
        ];

        $input = $this->only($allowed);

        foreach (['property_name', 'description', 'address', 'city', 'state', 'country', 'postal_code'] as $field) {
            if (isset($input[$field]) && is_string($input[$field])) {
                $input[$field] = trim($input[$field]);
            }
        }

        if (! array_key_exists('country', $input) || blank($input['country'] ?? null)) {
            $input['country'] = 'Nepal';
        }

        if (! array_key_exists('status', $input) || blank($input['status'] ?? null)) {
            $input['status'] = PropertyStatus::Active->value;
        }

        if (! array_key_exists('total_units', $input) || $input['total_units'] === '' || $input['total_units'] === null) {
            $input['total_units'] = 0;
        }

        $this->replace($input);
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'property_name.required' => 'Please enter a property name.',
            'property_name.max' => 'Property name may not exceed 100 characters.',
            'property_type.required' => 'Please select a property type.',
            'property_type.in' => 'The selected property type is invalid.',
            'description.max' => 'Description may not exceed 1000 characters.',
            'address.required' => 'Please enter the property address.',
            'city.required' => 'Please enter the city.',
            'latitude.between' => 'Latitude must be between -90 and 90.',
            'longitude.between' => 'Longitude must be between -180 and 180.',
            'status.required' => 'Please select a status.',
            'status.in' => 'The selected status is invalid.',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'property_name' => 'property name',
            'property_type' => 'property type',
            'postal_code' => 'postal code',
            'total_units' => 'total units',
        ];
    }
}
