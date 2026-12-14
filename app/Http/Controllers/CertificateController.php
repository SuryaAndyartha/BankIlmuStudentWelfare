<?php

namespace App\Http\Controllers;

use App\Models\Certificate;
use App\Models\Material;
use App\Models\User;
use App\Support\AcademicCalendar;
use App\Support\ActivityLogger;
use App\Support\Notifier;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class CertificateController extends Controller
{
    /**
     * Sertifikat milik pengguna yang sedang masuk.
     */
    public function mine(Request $request): View
    {
        $user = $request->user();
        $approved = $user->materials()->where('status', Material::STATUS_APPROVED)->count();

        return view('certificates.mine', [
            'certificates' => $user->certificates()->latest('issued_at')->get(),
            'approved' => $approved,
            'minimum' => config('bankilmu.certificate_min_materials'),
            'period' => AcademicCalendar::currentPeriod(),
        ]);
    }

    public function download(Request $request, Certificate $certificate): Response
    {
        abort_unless($certificate->user_id === $request->user()->id || $request->user()->isAdmin(), 403);

        $certificate->load(['user', 'issuer']);

        return Pdf::loadView('pdf.certificate', ['certificate' => $certificate])
            ->setPaper('a4', 'landscape')
            ->stream('sertifikat-'.str_replace('/', '-', $certificate->number).'.pdf');
    }

    /**
     * Admin: kandidat penerima sertifikat periode berjalan.
     */
    public function index(): View
    {
        $period = AcademicCalendar::currentPeriod();
        $minimum = config('bankilmu.certificate_min_materials');

        $candidates = User::query()
            ->withCount(['materials as approved_count' => fn ($q) => $q->where('status', Material::STATUS_APPROVED)])
            ->withSum(['materials as downloads_sum' => fn ($q) => $q->where('status', Material::STATUS_APPROVED)], 'download_count')
            ->orderByDesc('approved_count')
            ->get()
            ->filter(fn ($u) => $u->approved_count >= $minimum)
            ->values();

        $issued = Certificate::where('period', $period)->pluck('user_id')->all();

        return view('admin.certificates', [
            'candidates' => $candidates,
            'issued' => $issued,
            'period' => $period,
            'minimum' => $minimum,
            'certificates' => Certificate::with(['user', 'issuer'])->latest('issued_at')->paginate(15),
        ]);
    }

    public function issue(Request $request): RedirectResponse
    {
        $period = AcademicCalendar::currentPeriod();
        $data = $request->validate([
            'user_id' => ['required', 'integer', Rule::exists('users', 'id'),
                Rule::unique('certificates', 'user_id')->where('period', $period)],
        ], ['user_id.unique' => 'Pengguna ini sudah menerima sertifikat untuk periode berjalan.']);

        $user = User::findOrFail($data['user_id']);
        $approved = $user->materials()->where('status', Material::STATUS_APPROVED);
        $count = (clone $approved)->count();

        if ($count < config('bankilmu.certificate_min_materials')) {
            return back()->withErrors(['user_id' => 'Kontributor belum memenuhi jumlah minimal materi yang disetujui.']);
        }

        $sequence = Certificate::whereYear('issued_at', now()->year)->count() + 1;
        $certificate = Certificate::create([
            'user_id' => $user->id,
            'number' => sprintf('BI/%s/%03d', now()->year, $sequence),
            'period' => $period,
            'materials_count' => $count,
            'downloads_count' => (int) (clone $approved)->sum('download_count'),
            'issued_by' => $request->user()->id,
            'issued_at' => now(),
        ]);

        ActivityLogger::log('certificate.issued', "Menerbitkan sertifikat {$certificate->number} untuk {$user->name}", $certificate);
        Notifier::send($user, 'certificate_issued', "Sertifikat kontributor periode {$period} sudah terbit.", route('certificates.mine', [], false));

        return back()->with('status', "Sertifikat {$certificate->number} diterbitkan untuk {$user->name}.");
    }
}
