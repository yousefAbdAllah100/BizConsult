<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdatesettingRequest extends FormRequest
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
            'address'=>'required|max:15',
            'twitter'=>"required|url",
            'linkedin'=>'required|url',
            'youtube'=>'required|url',
            'facebook'=>'required|url',
            'phone'=>'required|max:11',
            'email'=>'required|email'

        ];
    }
     public function attributes(): array
    {
        return [
            'address'=>__('keywords.address'),
            'twitter'=>__('keywords.address'),
            'linkedin'=>__('keywords.address'),
            'youtube'=>__('keywords.address'),
            'facebook'=>__('keywords.address'),
            'phone'=>__('keywords.address'),
            'email'=>__('keywords.address')

        ];
    }
}
