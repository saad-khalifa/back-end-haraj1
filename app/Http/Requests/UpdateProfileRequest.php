<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProfileRequest extends FormRequest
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
    public function rules()
{
    $userId = optional($this->user())->id;

    return [
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email,' . $userId,
        'password' => 'nullable|string|min:6|confirmed',
        'profile_image' => 'nullable|image|max:2048',
    ];
}

}
