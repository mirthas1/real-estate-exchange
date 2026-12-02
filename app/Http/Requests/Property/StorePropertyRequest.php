<?php

namespace App\Http\Requests\Property;

class StorePropertyRequest extends PropertyRequest
{
    /**
     * Get the validation rules that apply when creating a property listing.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return array_merge($this->commonRules(), [
            'property_image' => ['required', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
        ]);
    }
}
