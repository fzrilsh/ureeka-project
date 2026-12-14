<?php

namespace App\Models;

use App\Enums\AchievementLevel;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Achievement extends Model
{
    use HasUuids;

    protected $guarded = ['id'];

    protected $casts = [
        'date' => 'date',
        'level' => AchievementLevel::class,
    ];

    public function members(): BelongsToMany
    {
        return $this->belongsToMany(Member::class);
    }
}
