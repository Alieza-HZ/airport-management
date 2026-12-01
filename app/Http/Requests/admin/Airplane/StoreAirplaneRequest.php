<?php

namespace App\Http\Requests\admin\Airplane;

use App\Models\Airline;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * اعتبارسنجی درخواست ثبت هواپیمای جدید
 */
class StoreAirplaneRequest extends FormRequest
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
     * قوانین اعتبارسنجی ایجاد هواپیما
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'airline_id' => [
                'required',
                Rule::exists(Airline::class, 'id')->withoutTrashed(),
            ],
            'model' => [
                'required',
                'string',
                'max:128',
            ],
            'total_seats' => [
                'required',
                'integer',
                'min:10',
                'max:1000',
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
            'airline_id' => 'ایرلاین',
            'model' => 'مدل هواپیما',
            'total_seats' => 'ظرفیت کل صندلی',
        ];
    }
}
