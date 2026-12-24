<?php

namespace App\Http\Requests;

use App\Models\Tours;
use Illuminate\Foundation\Http\FormRequest;

class BookingRequest extends FormRequest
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
        $today = date('Y-m-d');
        $tour = Tours::find($this->route('id'));
        $tourStart = $tour ? date('Y-m-d', strtotime($tour->start_time)) : $today;

        return [
            'booking_date' => "required|date|after_or_equal:$today|before_or_equal:$tourStart",
            'number_of_people' => 'required|integer|min:1',
            'rooms' => 'required|array',
            'rooms.*' => 'nullable|integer|min:1', // allow empty or 0
        ];
    }
}
