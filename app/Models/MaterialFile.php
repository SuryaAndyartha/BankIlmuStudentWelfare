<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

#[Fillable(['material_id', 'original_name', 'file_path', 'external_url', 'mime', 'size', 'file_hash'])]
class MaterialFile extends Model
{
    protected function casts(): array
    {
        return ['size' => 'integer'];
    }

    public function material(): BelongsTo
    {
        return $this->belongsTo(Material::class)->withTrashed();
    }

    public function isExternal(): bool
    {
        return $this->file_path === null && $this->external_url !== null;
    }

    public function isPdf(): bool
    {
        return ! $this->isExternal() && $this->mime === 'application/pdf';
    }

    public function extension(): string
    {
        if ($this->isExternal()) {
            return 'link';
        }

        return Str::lower(pathinfo((string) $this->original_name, PATHINFO_EXTENSION)) ?: 'berkas';
    }

    public function humanSize(): string
    {
        $bytes = (int) $this->size;
        if ($bytes <= 0) {
            return '–';
        }
        $units = ['B', 'KB', 'MB', 'GB'];
        $i = (int) floor(log($bytes, 1024));

        return number_format($bytes / (1024 ** $i), $i > 1 ? 1 : 0, ',', '.').' '.$units[$i];
    }
}
