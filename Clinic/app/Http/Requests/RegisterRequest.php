<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rules\Password;
use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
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
            "name"=>["required","string","min:3","max:20"],
            "email"=>["required","email","unique:users,email"],
            "phone"=>["required","string","min:10","max:15"],
            "image"=>["nullable","image","mimes:jpg,png,gif,webp","max:2048"],
            "password"=>["required","string",Password::defaults(),"confirmed"],
        ];
    }
}
