<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Support\ActivityLogger;
use App\Support\Programs;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class CourseController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q'));
        $semester = $request->integer('semester') ?: null;
        $program = $request->query('prodi');
        $program = $program === 'bersama' || Programs::exists($program) ? $program : null;

        $courses = Course::query()
            ->when($q !== '', fn ($query) => $query->where(fn ($w) => $w->where('name', 'like', "%{$q}%")->orWhere('code', 'like', "%{$q}%")))
            ->when($semester, fn ($query, $s) => $query->where('semester', $s))
            ->when($program, fn ($query, $p) => $p === 'bersama' ? $query->whereNull('program_code') : $query->where('program_code', $p))
            ->withCount(['materials', 'approvedMaterials', 'moderators'])
            ->ordered()
            ->paginate(25)
            ->withQueryString();

        return view('admin.courses.index', compact('courses', 'q', 'semester', 'program'));
    }

    public function create(): View
    {
        return view('admin.courses.form', ['course' => new Course(['semester' => 1, 'sks' => 3])]);
    }

    public function store(Request $request): RedirectResponse
    {
        $course = Course::create($this->validated($request));
        ActivityLogger::log('course.created', "Menambah mata kuliah {$course->label}", $course);

        return redirect()->route('admin.courses.index')->with('status', "Mata kuliah {$course->label} ditambahkan.");
    }

    public function edit(Course $course): View
    {
        return view('admin.courses.form', compact('course'));
    }

    public function update(Request $request, Course $course): RedirectResponse
    {
        $course->update($this->validated($request, $course));
        ActivityLogger::log('course.updated', "Mengubah mata kuliah {$course->label}", $course);

        return redirect()->route('admin.courses.index')->with('status', "Mata kuliah {$course->label} diperbarui.");
    }

    public function destroy(Course $course): RedirectResponse
    {
        if ($course->materials()->withTrashed()->exists()) {
            return back()->withErrors(['course' => "{$course->label} masih punya materi, jadi tidak bisa dihapus. Pindahkan atau hapus permanen materinya dulu."]);
        }

        $course->delete();
        ActivityLogger::log('course.deleted', "Menghapus mata kuliah {$course->label}");

        return redirect()->route('admin.courses.index')->with('status', "Mata kuliah {$course->label} dihapus.");
    }

    /**
     * Impor mata kuliah dari Excel/CSV. Kolom: kode, nama, semester, sks, prodi (opsional), pilihan (opsional).
     * Prodi diisi kode (5025/5053/5054) atau singkatan (IF/RPL/RKA); kosong atau "bersama" = mata kuliah bersama.
     * Kode yang sudah ada akan diperbarui.
     */
    public function import(Request $request): RedirectResponse
    {
        $request->validateWithBag('import', [
            'file' => ['required', 'file', 'max:2048', 'extensions:xlsx,xls,csv'],
        ]);

        try {
            $sheet = IOFactory::load($request->file('file')->getRealPath())->getActiveSheet();
            $rows = $sheet->toArray(null, true, true, false);
        } catch (Throwable $e) {
            return back()->withErrors(['file' => 'Berkas tidak bisa dibaca. Pastikan formatnya sesuai templat.'], 'import');
        }

        $header = array_map(fn ($h) => strtolower(trim((string) $h)), array_shift($rows) ?? []);
        $col = fn (string $name) => array_search($name, $header, true);
        foreach (['kode', 'nama', 'semester', 'sks'] as $required) {
            if ($col($required) === false) {
                return back()->withErrors(['file' => "Kolom \"{$required}\" tidak ditemukan di baris pertama."], 'import');
            }
        }

        $created = $updated = 0;
        $errors = [];
        foreach ($rows as $i => $row) {
            $line = $i + 2;
            $programRaw = $col('prodi') !== false ? trim((string) ($row[$col('prodi')] ?? '')) : '';
            $program = $this->programFromCell($programRaw);
            if ($program === false) {
                $errors[] = "Baris {$line}: prodi \"{$programRaw}\" tidak dikenal.";

                continue;
            }

            $data = [
                'code' => strtoupper(trim((string) ($row[$col('kode')] ?? ''))),
                'program_code' => $program,
                'name' => trim((string) ($row[$col('nama')] ?? '')),
                'semester' => (int) ($row[$col('semester')] ?? 0),
                'sks' => (int) ($row[$col('sks')] ?? 0),
                'is_elective' => $col('pilihan') !== false && in_array(strtolower(trim((string) ($row[$col('pilihan')] ?? ''))), ['1', 'ya', 'y', 'true'], true),
            ];

            if ($data['code'] === '' && $data['name'] === '') {
                continue; // baris kosong
            }
            if ($data['code'] === '' || $data['name'] === '' || $data['semester'] < 1 || $data['semester'] > 8 || $data['sks'] < 1 || $data['sks'] > 24) {
                $errors[] = "Baris {$line}: data tidak lengkap atau semester/SKS di luar rentang.";

                continue;
            }

            $course = Course::updateOrCreate(['code' => $data['code']], $data);
            $course->wasRecentlyCreated ? $created++ : $updated++;
        }

        ActivityLogger::log('course.imported', "Impor mata kuliah: {$created} baru, {$updated} diperbarui", null, ['gagal' => count($errors)]);

        return redirect()->route('admin.courses.index')
            ->with('status', "Impor selesai: {$created} mata kuliah baru, {$updated} diperbarui.")
            ->with('import_errors', array_slice($errors, 0, 20));
    }

    public function template(): StreamedResponse
    {
        $spreadsheet = new Spreadsheet;
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Mata kuliah');
        $sheet->fromArray([
            ['kode', 'nama', 'semester', 'sks', 'prodi', 'pilihan'],
            ['IF234999', 'Contoh Mata Kuliah Informatika', 5, 3, '5025', 'tidak'],
            ['RP234999', 'Contoh Mata Kuliah RPL', 5, 3, 'RPL', 'ya'],
            ['UM234999', 'Contoh Mata Kuliah Bersama', 1, 2, 'bersama', 'tidak'],
        ]);
        $sheet->getStyle('A1:F1')->getFont()->setBold(true);
        foreach (range('A', 'F') as $c) {
            $sheet->getColumnDimension($c)->setAutoSize(true);
        }

        return response()->streamDownload(function () use ($spreadsheet) {
            (new Xlsx($spreadsheet))->save('php://output');
        }, 'templat-impor-mata-kuliah.xlsx', [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request, ?Course $course = null): array
    {
        $request->merge(['code' => strtoupper(trim((string) $request->input('code')))]);

        $data = $request->validate([
            'code' => ['required', 'string', 'max:20', 'regex:/^[A-Z0-9]+$/', Rule::unique('courses', 'code')->ignore($course)],
            'program_code' => ['nullable', Rule::in(array_keys(Programs::all()))],
            'name' => ['required', 'string', 'max:255'],
            'semester' => ['required', 'integer', 'between:1,8'],
            'sks' => ['required', 'integer', 'between:1,24'],
            'is_elective' => ['nullable', 'boolean'],
            'description' => ['nullable', 'string', 'max:1000'],
        ], ['code.regex' => 'Kode hanya boleh huruf kapital dan angka.']);
        $data['is_elective'] = $request->boolean('is_elective');

        return $data;
    }

    /**
     * @return string|null|false kode prodi, null untuk mata kuliah bersama, false bila tidak dikenal
     */
    private function programFromCell(string $value): string|null|false
    {
        if ($value === '' || strtolower($value) === 'bersama') {
            return null;
        }
        if (Programs::exists($value)) {
            return $value;
        }
        foreach (Programs::all() as $code => $program) {
            if (strcasecmp($program['short'], $value) === 0 || strcasecmp($program['name'], $value) === 0) {
                return (string) $code;
            }
        }

        return false;
    }
}
