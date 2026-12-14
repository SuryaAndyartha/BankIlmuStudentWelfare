<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'label'])]
class Role extends Model
{
    public const ADMIN = 'admin';

    public const MODERATOR = 'moderator';

    public const STUDENT = 'mahasiswa';

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public static function idFor(string $name): int
    {
        return (int) static::query()->where('name', $name)->value('id');
    }
}
