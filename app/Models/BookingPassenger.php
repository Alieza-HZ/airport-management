<?php

namespace App\Models;

use App\Enums\Gender;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * مدل مسافران هر رزرو
 *
 * @property int $id
 * @property int $booking_id
 * @property string $first_name
 * @property string $last_name
 * @property string $national_code
 * @property Gender $gender
 * @property Carbon $created_at
 *
 * @property Booking $booking
 */
class BookingPassenger extends Model
{
    protected $table = 'booking_passengers';

    public $timestamps = false;

    protected $casts = [
        'booking_id' => 'int',
        'gender' => Gender::class,
        'created_at' => 'datetime',
    ];

    protected $fillable = [
        'booking_id',
        'first_name',
        'last_name',
        'national_code',
        'gender',
        'created_at',
    ];

    /**
     * رزرو مرتبط با مسافر
     *
     * @return BelongsTo
     */
    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class, 'booking_id');
    }
}
