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
 * مدل ایرلاین‌ها (شرکت‌های هواپیمایی)
 *
 * @property int $id
 * @property string $code
 * @property string $name
 * @property string|null $logo_file
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property Carbon|null $deleted_at
 *
 * @property User|null $creator
 * @property User|null $updater
 * @property Collection|Airplane[] $airplanes
 * @property Collection|Flight[] $flights
 *
 * @package App\Models
 */
class Airline extends Model
{
    use SoftDeletes;

    protected $table = 'airlines';

    protected $casts = [
        'created_by' => 'int',
        'updated_by' => 'int',
    ];

    protected $fillable = [
        'code',
        'name',
        'logo_file',
        'created_by',
        'updated_by',
    ];

    /**
     * کاربر ایجادکننده ایرلاین
     *
     * @return BelongsTo
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * کاربر ویرایش‌کننده ایرلاین
     *
     * @return BelongsTo
     */
    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    /**
     * هواپیماهای متعلق به این ایرلاین
     *
     * @return HasMany
     */
    public function airplanes(): HasMany
    {
        return $this->hasMany(Airplane::class, 'airline_id');
    }

    /**
     * پروازهای انجام‌شده توسط این ایرلاین
     *
     * @return HasMany
     */
    public function flights(): HasMany
    {
        return $this->hasMany(Flight::class, 'airline_id');
    }
}
