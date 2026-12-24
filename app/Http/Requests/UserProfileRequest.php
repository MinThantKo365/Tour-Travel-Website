<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UserProfileRequest extends FormRequest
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
     * /**
 * @property string $name
 * @property string $email
 * @property string|null $address
 * @property string|null $phone_number
 */

    public function rules(): array
    {
        return [
            'name'         => 'required|max:18',
            'email'        => 'required|email',
            'address'      => 'nullable',
            'phone_number' => 'nullable|regex:/^[+0-9\s]{1,20}$/',
            'profile_img'  => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ];
    }

    public function messages(): array
    {
        return [
            'phone_number.regex' => 'Your phone number must be ',
        ];
    }
}
