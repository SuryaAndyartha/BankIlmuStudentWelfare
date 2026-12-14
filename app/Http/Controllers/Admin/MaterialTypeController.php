<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MaterialType;
use App\Support\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MaterialTypeController extends Controller
{
    /** Pilihan ikon Bootstrap Icons untuk jenis materi. */
    public const ICONS = [
        'journal-text', 'easel', 'pencil-square', 'check2-square', 'list-check',
        'terminal', 'bookmark-star', 'file-earmark-text', 'camera-video', 'file-earmark-zip',
    ];

    public function index(): View
    {
        return view('admin.types.index', [
            'types' => MaterialType::withCount('materials')->orderBy('name')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.types.form', ['type' => new MaterialType(['icon' => 'file-earmark-text']), 'icons' => self::ICONS]);
    }

    public function store(Request $request): RedirectResponse
    {
        $type = MaterialType::create($this->validated($request));
        ActivityLogger::log('type.created', "Menambah jenis materi {$type->name}", $type);

        return redirect()->route('admin.types.index')->with('status', "Jenis materi {$type->name} ditambahkan.");
    }

    public function edit(MaterialType $materialType): View
    {
        return view('admin.types.form', ['type' => $materialType, 'icons' => self::ICONS]);
    }

    public function update(Request $request, MaterialType $materialType): RedirectResponse
    {
        $materialType->update($this->validated($request, $materialType));
        ActivityLogger::log('type.updated', "Mengubah jenis materi {$materialType->name}", $materialType);

        return redirect()->route('admin.types.index')->with('status', "Jenis materi {$materialType->name} diperbarui.");
    }

    public function destroy(MaterialType $materialType): RedirectResponse
    {
        if ($materialType->materials()->withTrashed()->exists()) {
            return back()->withErrors(['type' => "{$materialType->name} masih dipakai materi, jadi tidak bisa dihapus."]);
        }

        $materialType->delete();
        ActivityLogger::log('type.deleted', "Menghapus jenis materi {$materialType->name}");

        return redirect()->route('admin.types.index')->with('status', "Jenis materi {$materialType->name} dihapus.");
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request, ?MaterialType $type = null): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:60', Rule::unique('material_types', 'name')->ignore($type)],
            'icon' => ['required', Rule::in(self::ICONS)],
            'description' => ['nullable', 'string', 'max:255'],
        ]);
        $data['slug'] = Str::slug($data['name']);

        return $data;
    }
}
