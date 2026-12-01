<?php

namespace App\Models;

use App\Enums\BookingStatus;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * مدل رزروهای پرواز
 *
 * @property int $id
 * @property string $code
 * @property int $user_id
 * @property int $flight_id
 * @property int $passengers_count
 * @property int $unit_price
 * @property int $final_price
 * @property BookingStatus $status
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * @property Carbon|null $deleted_at
 *
 * @property User $user
 * @property Flight $flight
 * @property Collection|BookingPassenger[] $passengers
 */
class Booking extends Model
{
    use SoftDeletes;

    protected $table = 'bookings';

    protected $casts = [
        'user_id' => 'int',
        'flight_id' => 'int',
        'passengers_count' => 'int',
        'unit_price' => 'int',
        'final_price' => 'int',
        'status' => BookingStatus::class,
    ];

    protected $fillable = [
        'code',
        'user_id',
        'flight_id',
        'passengers_count',
        'unit_price',
        'final_price',
        'status',
    ];

    /**
     * کاربر رزروکننده
     *
     * @return BelongsTo
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * پرواز رزروشده
     *
     * @return BelongsTo
     */
    public function flight(): BelongsTo
    {
        return $this->belongsTo(Flight::class, 'flight_id');
    }

    /**
     * لیست مسافران این رزرو
     *
     * @return HasMany
     */
    public function passengers(): HasMany
    {
        return $this->hasMany(BookingPassenger::class, 'booking_id');
    }
}
