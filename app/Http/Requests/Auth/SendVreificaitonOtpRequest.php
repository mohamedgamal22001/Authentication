<?php

namespace App\Http\Requests\Auth;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class SendVreificaitonOtpRequest extends FormRequest
{

    public function authorize(): bool
    {
        return true;
    }


    public function rules(): array
    {
        return [
            'identifier' => ['required', 'string'],
            'method' => ['required', 'string', 'in:email,phone'],
        ];
    }
}
