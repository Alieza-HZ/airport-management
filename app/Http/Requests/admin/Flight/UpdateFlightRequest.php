<?php

namespace App\Http\Requests\admin\Flight;

use App\Enums\FlightStatus;
use App\Models\Airline;
use App\Models\Airplane;
use App\Models\Airport;
use App\Models\Flight;
use Exception;
use Hekmatinasser\Verta\Verta;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Enum;
use Illuminate\Validation\Validator;

/**
 * اعتبارسنجی درخواست ویرایش پرواز همراه با کنترل Overlap (با نادیده گرفتن خود پرواز فعلی)
 */
class UpdateFlightRequest extends FormRequest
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
     * تبدیل شماره پرواز و تاریخ‌های شمسی به میلادی پیش از اعتبارسنجی
     *
     * @return void
     */
    protected function prepareForValidation(): void
    {
        $merged = [];

        if ($this->has('flight_number')) {
            $merged['flight_number'] = strtoupper(trim((string) $this->input('flight_number')));
        }

        if ($this->filled('departure_time_jalali')) {
            $merged['departure_time'] = $this->convertJalaliToGregorian((string) $this->input('departure_time_jalali'));
        }

        if ($this->filled('arrival_time_jalali')) {
            $merged['arrival_time'] = $this->convertJalaliToGregorian((string) $this->input('arrival_time_jalali'));
        }

        $this->merge($merged);
    }

    /**
     * قوانین اعتبارسنجی ویرایش پرواز
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        /** @var Flight|int|string|null $flight */
        $flight = $this->route('flight');
        $flightId = $flight instanceof Flight ? $flight->id : $flight;

        return [
            'flight_number' => [
                'required',
                'string',
                'max:50',
                Rule::unique(Flight::class, 'flight_number')
                    ->where(fn ($query) => $query->where('departure_time', $this->input('departure_time')))
                    ->ignore($flightId)
                    ->withoutTrashed(),
            ],
            'airline_id' => [
                'required',
                Rule::exists(Airline::class, 'id')->withoutTrashed(),
            ],
            'airplane_id' => [
                'required',
                Rule::exists(Airplane::class, 'id')->withoutTrashed(),
            ],
            'origin_airport_id' => [
                'required',
                Rule::exists(Airport::class, 'id')->withoutTrashed(),
            ],
            'destination_airport_id' => [
                'required',
                'different:origin_airport_id',
                Rule::exists(Airport::class, 'id')->withoutTrashed(),
            ],
            'departure_time_jalali' => ['required', 'string'],
            'arrival_time_jalali' => ['required', 'string'],
            'departure_time' => ['required', 'date'],
            'arrival_time' => ['required', 'date', 'after:departure_time'],
            'base_price' => ['required', 'integer', 'min:100000'],
            'status' => ['required', new Enum(FlightStatus::class)],
        ];
    }

    /**
     * اعتبارسنجی منطقی: تطابق هواپیما با ایرلاین و عدم تداخل زمانی با سایر پروازها
     *
     * @param Validator $validator
     * @return void
     */
    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            if ($validator->errors()->isNotEmpty()) {
                return;
            }

            /** @var Flight|int|string|null $flight */
            $flight = $this->route('flight');
            $flightId = $flight instanceof Flight ? $flight->id : $flight;

            $airplane = Airplane::query()->find($this->input('airplane_id'));
            if ($airplane && (int) $airplane->airline_id !== (int) $this->input('airline_id')) {
                $validator->errors()->add('airplane_id', 'هواپیمای انتخاب‌شده متعلق به این ایرلاین نیست.');
                return;
            }

            $newDeparture = $this->input('departure_time');
            $newArrival = $this->input('arrival_time');

            $hasOverlap = Flight::query()
                ->where('airplane_id', $this->input('airplane_id'))
                ->where('id', '!=', $flightId)
                ->where('status', '!=', FlightStatus::Cancelled)
                ->where('departure_time', '<', $newArrival)
                ->where('arrival_time', '>', $newDeparture)
                ->exists();

            if ($hasOverlap) {
                $validator->errors()->add(
                    'airplane_id',
                    'این هواپیما در بازه زمانی انتخاب‌شده دارای پرواز دیگری است (تداخل زمانی).'
                );
            }
        });
    }

    /**
     * نام فارسی فیلدها
     *
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'flight_number' => 'شماره پرواز',
            'airline_id' => 'ایرلاین',
            'airplane_id' => 'هواپیما',
            'origin_airport_id' => 'فرودگاه مبدا',
            'destination_airport_id' => 'فرودگاه مقصد',
            'departure_time_jalali' => 'زمان حرکت (شمسی)',
            'arrival_time_jalali' => 'زمان رسیدن (شمسی)',
            'departure_time' => 'زمان حرکت',
            'arrival_time' => 'زمان رسیدن',
            'base_price' => 'قیمت پایه بلیط',
            'status' => 'وضعیت پرواز',
        ];
    }

    /**
     * تبدیل رشته تاریخ و ساعت شمسی (Y/m/d H:i) به فرمت میلادی دیتابیس
     *
     * @param string $jalaliDateTime
     * @return string|null
     */
    private function convertJalaliToGregorian(string $jalaliDateTime): ?string
    {
        try {
            $normalized = str_replace(['-', '۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹'], ['/', '0', '1', '2', '3', '4', '5', '6', '7', '8', '9'], trim($jalaliDateTime));
            return Verta::parseFormat('Y/m/d H:i', $normalized)->toCarbon()->format('Y-m-d H:i:s');
        } catch (Exception) {
            return null;
        }
    }
}
