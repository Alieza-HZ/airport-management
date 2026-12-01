<?php

namespace App\Models;

use App\Enums\FlightStatus;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * مدل پروازها
 *
 * @property int $id
 * @property string $flight_number
 * @property int $airline_id
 * @property int $airplane_id
 * @property int $origin_airport_id
 * @property int $destination_airport_id
 * @property Carbon $departure_time
 * @property Carbon $arrival_time
 * @property int $base_price
 * @property int $remaining_seats
 * @property FlightStatus $status
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property Carbon|null $deleted_at
 *
 * @property Airline $airline
 * @property Airplane $airplane
 * @property Airport $originAirport
 * @property Airport $destinationAirport
 * @property User|null $creator
 * @property User|null $updater
 * @property Collection|Booking[] $bookings
 */
class Flight extends Model
{
    use SoftDeletes;

    protected $table = 'flights';

    protected $casts = [
        'airline_id' => 'int',
        'airplane_id' => 'int',
        'origin_airport_id' => 'int',
        'destination_airport_id' => 'int',
        'departure_time' => 'datetime',
        'arrival_time' => 'datetime',
        'base_price' => 'int',
        'remaining_seats' => 'int',
        'status' => \App\Enums\FlightStatus::class,
        'created_by' => 'int',
        'updated_by' => 'int',
    ];

    protected $fillable = [
        'flight_number',
        'airline_id',
        'airplane_id',
        'origin_airport_id',
        'destination_airport_id',
        'departure_time',
        'arrival_time',
        'base_price',
        'remaining_seats',
        'status',
        'created_by',
        'updated_by',
    ];

    /**
     * ایرلاین برگزارکننده پرواز
     *
     * @return BelongsTo
     */
    public function airline(): BelongsTo
    {
        return $this->belongsTo(Airline::class, 'airline_id');
    }

    /**
     * هواپیمای اختصاص‌یافته به پرواز
     *
     * @return BelongsTo
     */
    public function airplane(): BelongsTo
    {
        return $this->belongsTo(Airplane::class, 'airplane_id');
    }

    /**
     * فرودگاه مبدا
     *
     * @return BelongsTo
     */
    public function originAirport(): BelongsTo
    {
        return $this->belongsTo(Airport::class, 'origin_airport_id');
    }

    /**
     * فرودگاه مقصد
     *
     * @return BelongsTo
     */
    public function destinationAirport(): BelongsTo
    {
        return $this->belongsTo(Airport::class, 'destination_airport_id');
    }

    /**
     * رزروهای ثبت‌شده برای این پرواز
     *
     * @return HasMany
     */
    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class, 'flight_id');
    }

    /**
     * کاربر ایجادکننده پرواز
     *
     * @return BelongsTo
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * کاربر ویرایش‌کننده پرواز
     *
     * @return BelongsTo
     */
    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
