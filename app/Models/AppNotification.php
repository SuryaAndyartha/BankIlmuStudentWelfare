<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Notifikasi di dalam aplikasi (tabel `notifications`).
 */
#[Fillable(['user_id', 'type', 'message', 'link', 'read_at'])]
class AppNotification extends Model
{
    protected $table = 'notifications';

    public const ICONS = [
        'material_approved' => 'check2-circle',
        'material_rejected' => 'x-circle',
        'material_hidden' => 'eye-slash',
        'request_fulfilled' => 'inbox',
        'report_handled' => 'flag',
        'report_received' => 'flag',
        'new_submission' => 'hourglass-split',
        'certificate_issued' => 'award',
        'role_changed' => 'person-badge',
    ];

    protected function casts(): array
    {
        return ['read_at' => 'datetime'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function scopeUnread(Builder $query): Builder
    {
        return $query->whereNull('read_at');
    }

    public function getIconAttribute(): string
    {
        return self::ICONS[$this->type] ?? 'bell';
    }
}
