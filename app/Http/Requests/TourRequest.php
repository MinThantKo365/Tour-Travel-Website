<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TourRequest extends FormRequest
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
            'title'    => 'required',
            'description'  => 'required',
            'guide' => 'required',
            'driver' => 'required',
            'hotel' => 'required',
            'duration' => 'required',
            'price' => 'required',
            'cover_img' => 'required',
            'tour_img.*' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:40960',
            'tot' => 'required',
            'available_seats' => 'required',
            'start_date' => 'required',
            'end_date' => 'required',
        ];
    }
}
