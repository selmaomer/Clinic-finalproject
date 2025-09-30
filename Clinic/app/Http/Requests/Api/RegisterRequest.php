<?php

namespace App\Http\Requests\Api;


use App\Traits\ApiResponseTrait;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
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
              "name"     => ["required", "string", "min:3", "max:20"],
            "email"    => ["required", "email", "unique:users,email"],
            "phone"    => ["nullable", "string", "min:8", "max:15"],
            "image"    => ["nullable", "image", "mimes:jpg,png,gif,webp", "max:2048"],
            "password" => ["required", "string","min:8","max:20" ,"confirmed"],
        ];
            }

            public function failedValidation(Validator $validator){
                return ApiResponseTrait::errorResponse("Validation Error!",422,$validator->errors()->toArray());
                throw new \Illuminate\validation\ValidationException($validator,$response);
            }
}
