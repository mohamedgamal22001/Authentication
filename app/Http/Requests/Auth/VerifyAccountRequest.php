<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;

class VerifyAccountRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'identifier' => ['required', 'string'],
            'otp' => ['required', 'array', 'size:6'],
            'otp.*' => ['required', 'string', 'size:1', 'regex:/^[0-9]$/'],
        ];
    }

 
}
