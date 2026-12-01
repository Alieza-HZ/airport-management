<?php

namespace App\Http\Requests\front\Auth;

use App\Models\User;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * اعتبارسنجی درخواست ثبت‌نام مسافر جدید
 */
class UserRegisterRequest extends FormRequest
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
     * قوانین اعتبارسنجی ثبت‌نام مسافر با استفاده از قوانین داده‌های ایرانی
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'first_name' => ['required', 'string', 'max:128'],
            'last_name' => ['required', 'string', 'max:128'],
            'national_code' => [
                'required',
                'ir_national_code',
                Rule::unique(User::class, 'national_code')->withoutTrashed(),
            ],
            'mobile' => [
                'required',
                'ir_mobile:zero',
                Rule::unique(User::class, 'mobile')->withoutTrashed(),
            ],
            'username' => [
                'required',
                'string',
                'max:128',
                Rule::unique(User::class, 'username')->withoutTrashed(),
            ],
            'email' => [
                'nullable',
                'email',
                'max:255',
                Rule::unique(User::class, 'email')->withoutTrashed(),
            ],
            'password' => ['required', 'string', 'min:6', 'max:128', 'confirmed'],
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
            'first_name' => 'نام',
            'last_name' => 'نام خانوادگی',
            'national_code' => 'کد ملی',
            'mobile' => 'شماره موبایل',
            'username' => 'نام کاربری',
            'email' => 'ایمیل',
            'password' => 'رمز عبور',
        ];
    }
}
