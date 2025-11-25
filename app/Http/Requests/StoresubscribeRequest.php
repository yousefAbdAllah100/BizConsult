<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;


class StoresubscribeRequest extends FormRequest
{
    public function authorize()
    {
        return true; // تأكد من السماح بالطلب
    }

    public function rules()
    {
        return [
            'email' => 'required|email|unique:subscribers,email',
        ];
    }
}
