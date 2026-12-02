<?php

namespace App\Http\Requests\Property;

class UpdatePropertyRequest extends PropertyRequest
{
    /**
     * Get the validation rules that apply when updating a property listing.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return array_merge($this->commonRules(), [
            'property_image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
        ]);
    }
}
