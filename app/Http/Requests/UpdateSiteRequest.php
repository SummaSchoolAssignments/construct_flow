<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSiteRequest extends FormRequest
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
            'site_code' => 'required|unique:sites|max:255',
            'name' => 'required|max:255',
            'city' => 'required|max:255',
            'country' => 'required|max:2',
        ];
    }

    public function messages(): array
    {
        return [
            'site_code.required' => 'Site code is required.',
            'site_code.unique' => 'Site code must be unique.',
            'site_code.max' => 'Site code must not exceed 255 characters.',
            'name.required' => 'Site name is required.',
            'name.max' => 'Site name must not exceed 255 characters.',
            'city.required' => 'City is required.',
            'city.max' => 'City must not exceed 255 characters.',
            'country.required' => 'Country is required.',
            'country.max' => 'Country must not exceed 2 characters.',
        ];
    }
}
