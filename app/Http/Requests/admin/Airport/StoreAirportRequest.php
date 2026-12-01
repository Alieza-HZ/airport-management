<?php

namespace App\Http\Requests\admin\Airport;

use App\Models\Airport;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * اعتبارسنجی درخواست ایجاد فرودگاه جدید
 */
class StoreAirportRequest extends FormRequest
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
     * تبدیل کد یاتا به حروف بزرگ قبل از اعتبارسنجی
     *
     * @return void
     */
    protected function prepareForValidation(): void
    {
        if ($this->has('iata_code')) {
            $this->merge([
                'iata_code' => strtoupper(trim((string) $this->input('iata_code'))),
            ]);
        }
    }

    /**
     * قوانین اعتبارسنجی ایجاد فرودگاه
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'iata_code' => [
                'required',
                'string',
                'size:3',
                'alpha',
                Rule::unique(Airport::class, 'iata_code')->withoutTrashed(),
            ],
            'name' => [
                'required',
                'string',
                'max:128',
            ],
            'city' => [
                'required',
                'string',
                'max:100',
            ],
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
            'iata_code' => 'کد یاتا (IATA)',
            'name' => 'نام فرودگاه',
            'city' => 'نام شهر',
        ];
    }
}
