<?php

namespace App\Http\Requests\admin\Airline;

use App\Models\Airline;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * اعتبارسنجی درخواست ویرایش ایرلاین
 */
class UpdateAirlineRequest extends FormRequest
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
     * تبدیل کد ایرلاین به حروف بزرگ قبل از اعتبارسنجی
     *
     * @return void
     */
    protected function prepareForValidation(): void
    {
        if ($this->has('code')) {
            $this->merge([
                'code' => strtoupper(trim((string) $this->input('code'))),
            ]);
        }
    }

    /**
     * قوانین اعتبارسنجی ویرایش ایرلاین
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        /** @var Airline|int|string|null $airline */
        $airline = $this->route('airline');
        $airlineId = $airline instanceof Airline ? $airline->id : $airline;

        return [
            'code' => [
                'required',
                'string',
                'max:20',
                Rule::unique(Airline::class, 'code')
                    ->ignore($airlineId)
                    ->withoutTrashed(),
            ],
            'name' => [
                'required',
                'string',
                'max:128',
            ],
            'logo_file' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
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
            'code' => 'کد ایرلاین',
            'name' => 'نام ایرلاین',
            'logo_file' => 'لوگوی ایرلاین',
        ];
    }
}
