<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * مدل فرودگاه‌ها
 *
 * @property int $id
 * @property string $iata_code
 * @property string $name
 * @property string $city
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property Carbon|null $deleted_at
 *
 * @property User|null $creator
 * @property User|null $updater
 * @property Collection|Flight[] $originFlights
 * @property Collection|Flight[] $destinationFlights
 *
 * @package App\Models
 */
class Airport extends Model
{
    use SoftDeletes;

    protected $table = 'airports';

    protected $casts = [
        'created_by' => 'int',
        'updated_by' => 'int',
    ];

    protected $fillable = [
        'iata_code',
        'name',
        'city',
        'created_by',
        'updated_by',
    ];

    /**
     * کاربر ایجادکننده فرودگاه
     *
     * @return BelongsTo
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * کاربر ویرایش‌کننده فرودگاه
     *
     * @return BelongsTo
     */
    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    /**
     * پروازهای خروجی از این فرودگاه (مبدا)
     *
     * @return HasMany
     */
    public function originFlights(): HasMany
    {
        return $this->hasMany(Flight::class, 'origin_airport_id');
    }

    /**
     * پروازهای ورودی به این فرودگاه (مقصد)
     *
     * @return HasMany
     */
    public function destinationFlights(): HasMany
    {
        return $this->hasMany(Flight::class, 'destination_airport_id');
    }
}
