<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdatefeatureRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function rules(): array
    {
        return [
            'title'=>'required|string',
            'icons'=>'required|string',
            'description'=>'required|string',
        ];
    }

     public function attributes(): array
    {
        return [
            'title'=>__('keywords.title'),
            'icons'=>__('keywords.icons'),
            'description'=>__('keywords.description'),
        ];
    }
}
