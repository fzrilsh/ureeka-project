<?php

namespace App\Models;

use App\Enums\NewsStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class News extends Model
{
    use HasUuids;

    protected $guarded = ['id'];

    protected $casts = [
        'status' => NewsStatus::class,
    ];

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', NewsStatus::PUBLISHED);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(NewsCategory::class, 'category_id');
    }

    public function authors(): BelongsToMany
    {
        return $this->belongsToMany(Member::class, 'news_member');
    }
}
