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
 * مدل هواپیماها
 *
 * @property int $id
 * @property int $airline_id
 * @property string $model
 * @property int $total_seats
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property Carbon|null $deleted_at
 *
 * @property Airline $airline
 * @property User|null $creator
 * @property User|null $updater
 * @property Collection|Flight[] $flights
 *
 * @package App\Models
 */
class Airplane extends Model
{
    use SoftDeletes;

    protected $table = 'airplanes';

    protected $casts = [
        'airline_id' => 'int',
        'total_seats' => 'int',
        'created_by' => 'int',
        'updated_by' => 'int',
    ];

    protected $fillable = [
        'airline_id',
        'model',
        'total_seats',
        'created_by',
        'updated_by',
    ];

    /**
     * ایرلاین مالک هواپیما
     *
     * @return BelongsTo
     */
    public function airline(): BelongsTo
    {
        return $this->belongsTo(Airline::class, 'airline_id');
    }

    /**
     * کاربر ایجادکننده هواپیما
     *
     * @return BelongsTo
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * کاربر ویرایش‌کننده هواپیما
     *
     * @return BelongsTo
     */
    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    /**
     * پروازهای تعریف‌شده برای این هواپیما
     *
     * @return HasMany
     */
    public function flights(): HasMany
    {
        return $this->hasMany(Flight::class, 'airplane_id');
    }
}
