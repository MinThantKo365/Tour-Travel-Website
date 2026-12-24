<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class HotelRequest extends FormRequest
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
            'name'    => 'required',
            'description'  => 'nullable',
            'address' => 'required',
            'latitude' => 'required',
            'longitude' => 'required',
            'phone' => 'nullable',
            'email' => 'nullable|email',
            'h_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:40960',
        ];
    }
    public function messages(): array
    {
        return [
            'h_image.mimes' => 'Your image  field must be a file of type: jpeg, png, jpg, gif, svg.',
        ];
    }
}
