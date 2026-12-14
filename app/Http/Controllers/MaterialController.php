<?php

namespace App\Http\Controllers;

use App\Http\Requests\MaterialFormRequest;
use App\Models\Course;
use App\Models\Material;
use App\Models\MaterialType;
use App\Models\Role;
use App\Models\User;
use App\Support\AcademicCalendar;
use App\Support\ActivityLogger;
use App\Support\MaterialStorage;
use App\Support\Notifier;
use App\Support\Programs;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class MaterialController extends Controller
{
    public const SORTS = [
        'terbaru' => 'Terbaru',
        'terpopuler' => 'Paling banyak diunduh',
        'rating' => 'Rating tertinggi',
        'judul' => 'Judul A–Z',
    ];

    /**
     * Katalog materi yang sudah disetujui, dengan pencarian, filter, urutan, dan paginasi.
     */
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'semester' => ['nullable', 'integer', 'between:1,8'],
            'matkul' => ['nullable', 'integer'],
            'jenis' => ['nullable', 'array'],
            'jenis.*' => ['integer'],
            'tahun' => ['nullable', 'string', 'max:9'],
            'urut' => ['nullable', 'in:'.implode(',', array_keys(self::SORTS))],
            'prodi' => ['nullable', 'in:semua,'.implode(',', array_keys(Programs::all()))],
        ]);
        $sort = $filters['urut'] ?? 'terbaru';

        // Mahasiswa melihat prodinya sendiri (plus mata kuliah bersama) kecuali memilih prodi lain.
        $user = $request->user();
        $program = $filters['prodi'] ?? (! $user->isStaff() && Programs::exists($user->program_code) ? $user->program_code : 'semua');
        $programCode = $program === 'semua' ? null : $program;

        $query = Material::approved()
            ->with(['course', 'type', 'file', 'uploader'])
            ->withAvg('reviews', 'rating')
            ->withCount('reviews')
            ->search($filters['q'] ?? null)
            ->when($programCode, fn ($q, $code) => $q->whereHas('course', fn ($c) => $c->forProgram($code)))
            ->when($filters['semester'] ?? null, fn ($q, $s) => $q->whereHas('course', fn ($c) => $c->where('semester', $s)))
            ->when($filters['matkul'] ?? null, fn ($q, $id) => $q->where('course_id', $id))
            ->when($filters['jenis'] ?? null, fn ($q, $ids) => $q->whereIn('material_type_id', $ids))
            ->when($filters['tahun'] ?? null, fn ($q, $y) => $q->where('academic_year', $y));

        match ($sort) {
            'terpopuler' => $query->orderByDesc('download_count')->orderByDesc('id'),
            'rating' => $query->orderByDesc('reviews_avg_rating')->orderByDesc('reviews_count'),
            'judul' => $query->orderBy('title'),
            default => $query->latest('reviewed_at')->latest('id'),
        };

        $materials = $query->paginate(12)->withQueryString();

        $shelf = Course::query()
            ->join('materials', 'materials.course_id', '=', 'courses.id')
            ->where('materials.status', Material::STATUS_APPROVED)
            ->whereNull('materials.deleted_at')
            ->forProgram($programCode)
            ->groupBy('courses.semester')
            ->selectRaw('courses.semester, COUNT(*) as total')
            ->pluck('total', 'semester');

        return view('materials.index', [
            'program' => $program,
            'ownProgram' => $user->program_code,
            'materials' => $materials,
            'filters' => $filters,
            'sort' => $sort,
            'sorts' => self::SORTS,
            'shelf' => $shelf,
            'courses' => Course::ordered()->forProgram($programCode)->withCount('approvedMaterials')->get(),
            'types' => MaterialType::orderBy('name')->get(),
            'years' => Material::approved()->distinct()->orderByDesc('academic_year')->pluck('academic_year'),
            'bookmarked' => $request->user()->bookmarks()->pluck('materials.id')->all(),
        ]);
    }

    public function show(Request $request, Material $material): View
    {
        $this->authorize('view', $material);

        $material->load(['course.moderators', 'type', 'files', 'uploader', 'reviewer'])
            ->loadAvg('reviews', 'rating')
            ->loadCount(['reviews', 'bookmarkedBy']);

        $user = $request->user();

        return view('materials.show', [
            'material' => $material,
            'file' => $material->files->first(),
            'reviews' => $material->reviews()->with('user')->latest()->get(),
            'myReview' => $material->reviews()->where('user_id', $user->id)->first(),
            'isBookmarked' => $user->bookmarks()->whereKey($material->id)->exists(),
            'hasOpenReport' => $material->reports()->where('reporter_id', $user->id)->where('status', 'open')->exists(),
            'related' => Material::approved()
                ->where('course_id', $material->course_id)
                ->whereKeyNot($material->id)
                ->with('type')
                ->orderByDesc('download_count')
                ->take(5)
                ->get(),
            'openReports' => $user->can('moderate', $material)
                ? $material->reports()->where('status', 'open')->with('reporter')->get()
                : collect(),
        ]);
    }

    public function create(Request $request): View
    {
        $this->authorize('create', Material::class);

        return view('materials.form', $this->formData(new Material([
            'course_id' => $request->integer('matkul') ?: null,
            'material_type_id' => $request->integer('jenis') ?: null,
            'academic_year' => AcademicCalendar::currentAcademicYear(),
        ])));
    }

    public function store(MaterialFormRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $user = $request->user();
        $fileAttributes = $this->resolveSource($request);

        $autoApprove = $user->canModerateCourse((int) $data['course_id']);

        $material = DB::transaction(function () use ($data, $user, $fileAttributes, $autoApprove) {
            $material = Material::create([
                'course_id' => $data['course_id'],
                'material_type_id' => $data['material_type_id'],
                'uploader_id' => $user->id,
                'title' => $data['title'],
                'description' => $data['description'] ?? null,
                'is_anonymous' => (bool) ($data['is_anonymous'] ?? false),
                'academic_year' => $data['academic_year'],
                'lecturer' => $data['lecturer'] ?? null,
                'status' => $autoApprove ? Material::STATUS_APPROVED : Material::STATUS_PENDING,
                'reviewed_by' => $autoApprove ? $user->id : null,
                'reviewed_at' => $autoApprove ? now() : null,
            ]);
            $material->files()->create($fileAttributes);

            return $material;
        });

        ActivityLogger::log('material.uploaded', "Mengunggah materi \"{$material->title}\"", $material);

        if ($autoApprove) {
            return redirect()->route('materials.show', $material)
                ->with('status', 'Materi diunggah dan langsung tayang, karena Anda moderator mata kuliah ini.');
        }

        Notifier::send(
            $this->moderatorsFor($material),
            'new_submission',
            "Materi baru menunggu moderasi: \"{$material->title}\"",
            route('moderation.queue', [], false),
        );

        return redirect()->route('materials.mine')
            ->with('status', 'Materi terkirim dan menunggu moderasi. Anda akan mendapat notifikasi setelah ditinjau.');
    }

    public function edit(Material $material): View
    {
        $this->authorize('update', $material);

        return view('materials.form', $this->formData($material->load('file')));
    }

    public function update(MaterialFormRequest $request, Material $material): RedirectResponse
    {
        $data = $request->validated();
        $user = $request->user();
        $oldFile = $material->file;
        $newFile = null;

        $sourceChanged = ($data['source'] === 'link') !== (bool) $oldFile?->isExternal();
        if ($request->hasFile('file') || ($data['source'] === 'link' && filled($data['external_url'] ?? null)) || $sourceChanged) {
            $newFile = $this->resolveSource($request, $oldFile?->id);
        }

        // Pengunggah yang memperbaiki materi yang ditolak: ajukan ulang ke antrean.
        $resubmit = ! $user->canModerateCourse($material->course_id)
            && $material->status === Material::STATUS_REJECTED;

        DB::transaction(function () use ($material, $data, $newFile, $oldFile, $resubmit) {
            $material->update([
                'course_id' => $data['course_id'],
                'material_type_id' => $data['material_type_id'],
                'title' => $data['title'],
                'description' => $data['description'] ?? null,
                'is_anonymous' => (bool) ($data['is_anonymous'] ?? false),
                'academic_year' => $data['academic_year'],
                'lecturer' => $data['lecturer'] ?? null,
            ] + ($resubmit ? ['status' => Material::STATUS_PENDING, 'reject_reason' => null] : []));

            if ($newFile) {
                if ($oldFile) {
                    MaterialStorage::delete($oldFile->file_path);
                    $oldFile->delete();
                }
                $material->files()->create($newFile);
            }
        });

        ActivityLogger::log('material.updated', "Mengubah materi \"{$material->title}\"", $material);

        if ($resubmit) {
            Notifier::send($this->moderatorsFor($material), 'new_submission',
                "Materi diajukan ulang: \"{$material->title}\"", route('moderation.queue', [], false));
        }

        return redirect()->route('materials.show', $material)->with('status', $resubmit
            ? 'Perubahan disimpan dan materi diajukan ulang ke antrean moderasi.'
            : 'Perubahan materi disimpan.');
    }

    public function destroy(Request $request, Material $material): RedirectResponse
    {
        $this->authorize('delete', $material);

        $material->delete(); // soft delete: berkas tetap ada sampai dihapus permanen dari tempat sampah
        ActivityLogger::log('material.deleted', "Menghapus materi \"{$material->title}\"", $material);

        $target = $request->user()->isStaff() ? route('materials.index') : route('materials.mine');

        return redirect($target)->with('status', 'Materi dipindahkan ke tempat sampah.');
    }

    public function mine(Request $request): View
    {
        $user = $request->user();
        $status = $request->query('status');

        $materials = $user->materials()
            ->with(['course', 'type', 'file'])
            ->withAvg('reviews', 'rating')
            ->when(array_key_exists((string) $status, Material::STATUSES), fn ($q) => $q->where('status', $status))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('materials.mine', [
            'materials' => $materials,
            'status' => $status,
            'counts' => $user->materials()->selectRaw('status, COUNT(*) as total')->groupBy('status')->pluck('total', 'status'),
            'totalDownloads' => (int) $user->materials()->sum('download_count'),
        ]);
    }

    // ------------------------------------------------------------------

    /**
     * @return array<string, mixed>
     */
    private function formData(Material $material): array
    {
        return [
            'material' => $material,
            'courses' => Course::ordered()->get()->groupBy('semester'),
            'types' => MaterialType::orderBy('name')->get(),
            'years' => AcademicCalendar::academicYearOptions(),
            'maxMb' => config('bankilmu.max_upload_kb') / 1024,
            'extensions' => config('bankilmu.allowed_extensions'),
        ];
    }

    /**
     * Ubah input berkas/link menjadi atribut material_files, termasuk deteksi duplikat SHA-256.
     *
     * @return array<string, mixed>
     *
     * @throws ValidationException
     */
    private function resolveSource(MaterialFormRequest $request, ?int $ignoreFileId = null): array
    {
        if ($request->input('source') === 'link') {
            return [
                'original_name' => $request->input('title'),
                'external_url' => $request->input('external_url'),
            ];
        }

        $file = $request->file('file');
        $hash = MaterialStorage::hashUpload($file);

        if ($duplicate = MaterialStorage::findDuplicate($hash, $ignoreFileId)) {
            $existing = $duplicate->material;
            $where = match (true) {
                $existing === null => 'sudah ada di sistem.',
                $existing->trashed() => 'pernah diunggah dan kini ada di tempat sampah admin.',
                default => "sudah ada sebagai \"{$existing->title}\".",
            };

            session()->flash('duplicate_material_id', $existing && ! $existing->trashed() ? $existing->id : null);

            throw ValidationException::withMessages([
                'file' => "Berkas yang sama persis {$where} Tidak perlu diunggah ulang.",
            ]);
        }

        return MaterialStorage::storeUpload($file, $hash);
    }

    /**
     * Moderator mata kuliah; bila belum ada, kirim ke admin.
     *
     * @return Collection<int, User>
     */
    private function moderatorsFor(Material $material)
    {
        $mods = $material->course->moderators()->where('status', 'active')->get();

        return $mods->isNotEmpty()
            ? $mods
            : User::where('role_id', Role::idFor(Role::ADMIN))->get();
    }
}
