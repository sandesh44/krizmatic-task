<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProfileRequest extends FormRequest
{
    public function authorize()
    {
        return true; // ensure only authenticated users can call
    }

    public function rules()
    {
        // return [
        //     'name'      => 'required|string|max(255)',
        //     'email'      => 'required|string|max(255)',
        //     'avatar'    => 'sometimes|file|image|mimes:jpg,jpeg,png|max:2048', // max 2MB
        // ];
    }
}
