<?php

namespace App\Models;

use App\Support\Programs;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['code', 'program_code', 'name', 'semester', 'sks', 'is_elective', 'description'])]
class Course extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return [
            'semester' => 'integer',
            'sks' => 'integer',
            'is_elective' => 'boolean',
        ];
    }

    public function materials(): HasMany
    {
        return $this->hasMany(Material::class);
    }

    public function approvedMaterials(): HasMany
    {
        return $this->hasMany(Material::class)->where('status', Material::STATUS_APPROVED);
    }

    public function moderators(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'course_moderators')->withTimestamps();
    }

    public function requests(): HasMany
    {
        return $this->hasMany(MaterialRequest::class);
    }

    /**
     * Mata kuliah milik prodi tertentu ditambah mata kuliah bersama.
     */
    public function scopeForProgram(Builder $query, ?string $code): Builder
    {
        return $query->when($code, fn ($q) => $q->where(fn ($w) => $w->where('courses.program_code', $code)->orWhereNull('courses.program_code')));
    }

    public function isShared(): bool
    {
        return $this->program_code === null;
    }

    /** "IF", "RPL", "RKA", atau "Bersama". */
    public function programShort(): string
    {
        return Programs::short($this->program_code) ?? 'Bersama';
    }

    public function programName(): string
    {
        return Programs::name($this->program_code) ?? 'Mata kuliah bersama';
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('semester')->orderBy('name');
    }

    public function getLabelAttribute(): string
    {
        return "{$this->code} {$this->name}";
    }
}
