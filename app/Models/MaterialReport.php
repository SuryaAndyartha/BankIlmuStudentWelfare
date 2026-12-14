<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['material_id', 'reporter_id', 'reason', 'details', 'status', 'handled_by', 'handled_at', 'resolution_note'])]
class MaterialReport extends Model
{
    public const STATUSES = [
        'open' => 'Menunggu',
        'resolved' => 'Ditindaklanjuti',
        'dismissed' => 'Diabaikan',
    ];

    protected function casts(): array
    {
        return ['handled_at' => 'datetime'];
    }

    public function material(): BelongsTo
    {
        return $this->belongsTo(Material::class)->withTrashed();
    }

    public function reporter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reporter_id');
    }

    public function handler(): BelongsTo
    {
        return $this->belongsTo(User::class, 'handled_by');
    }

    public function getReasonLabelAttribute(): string
    {
        return config('bankilmu.report_reasons')[$this->reason] ?? $this->reason;
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }
}
