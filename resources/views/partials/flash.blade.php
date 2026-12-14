@php($wrap = $wrap ?? false)
@if (session('status') || $errors->any() || session('import_errors'))
    <div @class(['container-xl pt-3' => $wrap, 'mb-3' => ! $wrap])>
        @if (session('status'))
            <div class="alert alert-success alert-dismissible fade show d-flex gap-2 align-items-start mb-2" role="status">
                <i class="bi bi-check2-circle" aria-hidden="true"></i>
                <div>{{ session('status') }}</div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        @endif
        @if ($errors->hasAny(['course', 'type', 'role_id', 'user_id']))
            <div class="alert alert-danger mb-2" role="alert">
                {{ $errors->first('course') ?: $errors->first('type') ?: $errors->first('role_id') ?: $errors->first('user_id') }}
            </div>
        @endif
        @if (session('import_errors'))
            <div class="alert alert-warning mb-2" role="alert">
                <strong class="d-block mb-1">Beberapa baris dilewati:</strong>
                <ul class="mb-0 small">
                    @foreach (session('import_errors') as $err)<li>{{ $err }}</li>@endforeach
                </ul>
            </div>
        @endif
    </div>
@endif
