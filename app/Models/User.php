<?php

namespace App\Models;

use App\Support\AcademicCalendar;
use App\Support\Programs;
use Database\Factories\UserFactory;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['role_id', 'name', 'email', 'nrp', 'program_code', 'angkatan', 'password', 'status', 'email_verified_at', 'anonymous_by_default', 'hide_from_leaderboard'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable implements MustVerifyEmail
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /** Nilai bawaan yang sama dengan default kolom di basis data. */
    protected $attributes = [
        'status' => 'active',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'angkatan' => 'integer',
            'anonymous_by_default' => 'boolean',
            'hide_from_leaderboard' => 'boolean',
        ];
    }

    /**
     * Urai NRP 10 digit: 4 digit kode prodi, 2 digit angkatan, 4 digit nomor urut.
     *
     * @return array{nrp: string, program_code: string, angkatan: int}|null
     */
    public static function parseNrp(string $nrp): ?array
    {
        if (! preg_match('/^(\d{4})(\d{2})(\d{4})$/', $nrp, $m)) {
            return null;
        }

        return [
            'nrp' => $nrp,
            'program_code' => $m[1],
            'angkatan' => 2000 + (int) $m[2],
        ];
    }

    // ---- Relasi -------------------------------------------------------

    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }

    public function materials(): HasMany
    {
        return $this->hasMany(Material::class, 'uploader_id');
    }

    public function moderatedCourses(): BelongsToMany
    {
        return $this->belongsToMany(Course::class, 'course_moderators')->withTimestamps();
    }

    public function bookmarks(): BelongsToMany
    {
        return $this->belongsToMany(Material::class, 'bookmarks')->withTimestamps();
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function appNotifications(): HasMany
    {
        return $this->hasMany(AppNotification::class);
    }

    public function materialRequests(): HasMany
    {
        return $this->hasMany(MaterialRequest::class);
    }

    public function certificates(): HasMany
    {
        return $this->hasMany(Certificate::class);
    }

    // ---- Peran --------------------------------------------------------

    public function hasRole(string ...$roles): bool
    {
        return in_array($this->role?->name, $roles, true);
    }

    public function isAdmin(): bool
    {
        return $this->hasRole(Role::ADMIN);
    }

    public function isModerator(): bool
    {
        return $this->hasRole(Role::MODERATOR);
    }

    public function isStaff(): bool
    {
        return $this->hasRole(Role::ADMIN, Role::MODERATOR);
    }

    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    /**
     * Admin boleh memoderasi semua mata kuliah; moderator hanya yang ditugaskan.
     */
    public function canModerateCourse(int $courseId): bool
    {
        if ($this->isAdmin()) {
            return true;
        }
        if (! $this->isModerator()) {
            return false;
        }

        return in_array($courseId, $this->moderatedCourseIds(), true);
    }

    /**
     * @return array<int, int>
     */
    public function moderatedCourseIds(): array
    {
        return once(fn () => $this->moderatedCourses()->pluck('courses.id')->map(fn ($id) => (int) $id)->all());
    }

    /**
     * Semester berjalan perkiraan dari angkatan (untuk rekomendasi "Untuk semestermu").
     */
    public function currentSemester(): ?int
    {
        return $this->angkatan ? AcademicCalendar::semesterFor($this->angkatan) : null;
    }

    public function initials(): string
    {
        $parts = preg_split('/\s+/', trim($this->name)) ?: [];
        $letters = array_map(fn ($p) => mb_substr($p, 0, 1), array_slice($parts, 0, 2));

        return mb_strtoupper(implode('', $letters)) ?: '?';
    }

    public function programName(): ?string
    {
        return Programs::name($this->program_code);
    }

    /**
     * Label ringkas untuk daftar: "RPL 2023". Akun tanpa NRP (admin) memakai null.
     */
    public function cohortLabel(): ?string
    {
        if (! $this->angkatan) {
            return null;
        }

        return trim((Programs::short($this->program_code) ?? '').' '.$this->angkatan);
    }
}
