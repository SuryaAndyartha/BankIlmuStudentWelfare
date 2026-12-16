<nav class="staff-nav" aria-label="Menu pengelola" data-soft-region="staff-nav">
    <div class="staff-nav-group">Moderasi</div>
    <a href="{{ route('moderation.queue') }}" @class(['active' => request()->routeIs('moderation.queue')])>
        <i class="bi bi-inboxes" aria-hidden="true"></i> Antrean materi
        @if ($navPending)<span class="count">{{ $navPending }}</span>@endif
    </a>
    <a href="{{ route('moderation.reports') }}" @class(['active' => request()->routeIs('moderation.reports')])>
        <i class="bi bi-flag" aria-hidden="true"></i> Laporan materi
        @if ($navReports)<span class="count">{{ $navReports }}</span>@endif
    </a>
    <a href="{{ route('reports.index') }}" @class(['active' => request()->routeIs('reports.*')])>
        <i class="bi bi-file-earmark-bar-graph" aria-hidden="true"></i> Laporan PDF
    </a>

    @can('admin')
        <div class="staff-nav-group">Data master</div>
        <a href="{{ route('admin.courses.index') }}" @class(['active' => request()->routeIs('admin.courses.*')])>
            <i class="bi bi-journal-bookmark" aria-hidden="true"></i> Mata kuliah
        </a>
        <a href="{{ route('admin.types.index') }}" @class(['active' => request()->routeIs('admin.types.*')])>
            <i class="bi bi-tags" aria-hidden="true"></i> Jenis materi
        </a>

        <div class="staff-nav-group">Admin</div>
        <a href="{{ route('admin.users.index') }}" @class(['active' => request()->routeIs('admin.users.*')])>
            <i class="bi bi-people" aria-hidden="true"></i> Pengguna
        </a>
        <a href="{{ route('admin.certificates.index') }}" @class(['active' => request()->routeIs('admin.certificates.*')])>
            <i class="bi bi-award" aria-hidden="true"></i> Sertifikat
        </a>
        <a href="{{ route('admin.trash.index') }}" @class(['active' => request()->routeIs('admin.trash.*')])>
            <i class="bi bi-trash3" aria-hidden="true"></i> Tempat sampah
        </a>
        <a href="{{ route('admin.logs') }}" @class(['active' => request()->routeIs('admin.logs')])>
            <i class="bi bi-clock-history" aria-hidden="true"></i> Log aktivitas
        </a>
    @endcan
</nav>
