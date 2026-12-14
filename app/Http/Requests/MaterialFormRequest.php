<?php

namespace App\Http\Requests;

use App\Models\Material;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class MaterialFormRequest extends FormRequest
{
    public function authorize(): bool
    {
        $material = $this->route('material');

        return $material instanceof Material
            ? $this->user()->can('update', $material)
            : $this->user()->can('create', Material::class);
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'title' => trim((string) $this->input('title')),
            'source' => $this->input('source', 'file'),
        ]);
    }

    public function rules(): array
    {
        $editing = $this->route('material') instanceof Material;
        $maxKb = config('bankilmu.max_upload_kb');

        return [
            'course_id' => ['required', 'integer', Rule::exists('courses', 'id')],
            'material_type_id' => ['required', 'integer', Rule::exists('material_types', 'id')],
            'title' => ['required', 'string', 'min:8', 'max:160'],
            'description' => ['nullable', 'string', 'max:2000'],
            'academic_year' => ['required', 'regex:/^(20\d{2})\/(20\d{2})$/', function ($attr, $value, $fail) {
                [$a, $b] = array_map('intval', explode('/', (string) $value) + [0, 0]);
                if ($b !== $a + 1) {
                    $fail('Tahun ajaran harus dua tahun berurutan, contoh 2025/2026.');
                }
            }],
            'lecturer' => ['nullable', 'string', 'max:120'],
            'is_anonymous' => ['nullable', 'boolean'],
            'source' => ['required', Rule::in(['file', 'link'])],
            'file' => [
                // Saat mengubah materi, berkas lama boleh dipertahankan, kecuali sebelumnya berupa link.
                Rule::requiredIf(fn () => $this->input('source') === 'file'
                    && (! $editing || $this->route('material')->file?->file_path === null)),
                'nullable',
                'file',
                'max:'.$maxKb,
                'extensions:'.implode(',', config('bankilmu.allowed_extensions')),
            ],
            'external_url' => [
                Rule::requiredIf(fn () => $this->input('source') === 'link' && ! $this->hasExistingLink()),
                'nullable',
                'url:https',
                'max:500',
                'regex:/^https:\/\/(drive|docs)\.google\.com\//i',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'file.required' => 'Pilih berkas yang akan diunggah, atau ganti ke link Google Drive.',
            'file.max' => 'Ukuran berkas maksimal '.(config('bankilmu.max_upload_kb') / 1024).' MB. Untuk berkas lebih besar, bagikan lewat link Google Drive.',
            'file.extensions' => 'Jenis berkas belum didukung. Gunakan: '.implode(', ', config('bankilmu.allowed_extensions')).'.',
            'external_url.required' => 'Tempel link Google Drive untuk materi ini.',
            'external_url.regex' => 'Link harus berasal dari drive.google.com atau docs.google.com.',
            'academic_year.regex' => 'Tulis tahun ajaran dengan format 2025/2026.',
        ];
    }

    private function hasExistingLink(): bool
    {
        $material = $this->route('material');

        return $material instanceof Material && $material->file?->isExternal();
    }
}
