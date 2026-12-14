<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ActivityLogController extends Controller
{
    public function __invoke(Request $request): View
    {
        $action = $request->query('aksi');

        return view('admin.logs', [
            'logs' => ActivityLog::with('user')
                ->when($action, fn ($q, $a) => $q->where('action', 'like', $a.'.%'))
                ->latest('created_at')
                ->paginate(40)
                ->withQueryString(),
            'action' => $action,
            'groups' => [
                'material' => 'Materi',
                'report' => 'Laporan materi',
                'request' => 'Permintaan',
                'user' => 'Pengguna',
                'course' => 'Mata kuliah',
                'certificate' => 'Sertifikat',
            ],
        ]);
    }
}
