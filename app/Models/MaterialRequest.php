<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'is_anonymous',
    'user_id', 'course_id', 'material_type_id', 'title', 'description', 'status',
    'fulfilled_material_id', 'fulfilled_by', 'fulfilled_at',
])]
class MaterialRequest extends Model
{
    public const STATUSES = [
        'open' => 'Terbuka',
        'fulfilled' => 'Terpenuhi',
        'closed' => 'Ditutup',
    ];

    protected function casts(): array
    {
        return ['fulfilled_at' => 'datetime', 'is_anonymous' => 'boolean'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function type(): BelongsTo
    {
        return $this->belongsTo(MaterialType::class, 'material_type_id');
    }

    public function fulfilledMaterial(): BelongsTo
    {
        return $this->belongsTo(Material::class, 'fulfilled_material_id');
    }

    public function fulfiller(): BelongsTo
    {
        return $this->belongsTo(User::class, 'fulfilled_by');
    }

    public function votes(): HasMany
    {
        return $this->hasMany(RequestVote::class);
    }

    public function voters(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'request_votes')->withTimestamps();
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }
}
