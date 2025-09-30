<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreateDoctorRequest extends FormRequest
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
         
        'name' => ['required', 'string', 'min:3', 'max:15'],
        'email' => ['required', 'email', 'unique:doctors,email'],
        'phone' => ['required', 'string', 'min:10', 'max:12'],
        'image' => ['nullable', 'image', 'mimes:jpg,png,gif,webp', 'max:2048'],
        'major_id' => ['required', 'exists:majors,id'],
      
  
        ];
    }
}
