<?php

namespace App\Models;

use App\Enums\IsAdmin;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * مدل نقش‌های کاربری
 *
 * @property int $id
 * @property string $code
 * @property string $name
 * @property IsAdmin $is_admin
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property Carbon|null $deleted_at
 *
 * @property User|null $creator
 * @property User|null $updater
 * @property Collection|User[] $users
 */
class Role extends Model
{
    use SoftDeletes;

    protected $table = 'roles';

    protected $casts = [
        'is_admin' => IsAdmin::class,
        'created_by' => 'int',
        'updated_by' => 'int',
    ];

    protected $fillable = [
        'code',
        'name',
        'is_admin',
        'created_by',
        'updated_by',
    ];

    /**
     * کاربران دارای این نقش
     *
     * @return HasMany
     */
    public function users(): HasMany
    {
        return $this->hasMany(User::class, 'role_id');
    }

    /**
     * کاربر ایجادکننده نقش
     *
     * @return BelongsTo
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * کاربر ویرایش‌کننده نقش
     *
     * @return BelongsTo
     */
    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
