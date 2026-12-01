<?php

namespace App\Http\Requests\front\Auth;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

/**
 * اعتبارسنجی درخواست ورود مسافر به سامانه
 */
class UserLoginRequest extends FormRequest
{
    /**
     * بررسی مجوز دسترسی به درخواست
     *
     * @return bool
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * قوانین اعتبارسنجی فرم ورود مسافر
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'username' => ['required', 'string', 'max:128'],
            'password' => ['required', 'string', 'max:128'],
            'remember' => ['nullable', 'boolean'],
        ];
    }

    /**
     * نام فارسی فیلدها
     *
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'username' => 'نام کاربری',
            'password' => 'رمز عبور',
            'remember' => 'مرا به خاطر بسپار',
        ];
    }
}
