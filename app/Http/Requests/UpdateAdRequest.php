<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateAdRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

 public function rules()
{
    return [
        'title' => 'required|string|max:255',
        'description' => 'nullable|string',
        'price' => 'required|numeric|min:0',
        'category_id' => 'required|exists:categories,id',
        'city_id' => 'required|exists:cities,id',
        'images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048', // السماح بملفات صور متعددة
    ];
}

}
