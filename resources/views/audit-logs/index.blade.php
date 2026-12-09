@extends('layouts.app')

@section('content')
<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold" style="color:#c2185b;">Audit Log Aktivitas</h2>
            <p class="text-muted mb-0">
                Riwayat aktivitas Admin dan Operator KursusKu.
            </p>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body">
            <form action="{{ route('audit-logs.index') }}" method="GET">
                <div class="row g-3">

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Cari Aktivitas</label>
                        <input type="text" name="search"
                            class="form-control"
                            placeholder="Nama pengguna atau deskripsi..."
                            value="{{ request('search') }}">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Aksi</label>
                        <select name="action" class="form-select">
                            <option value="">Semua Aksi</option>
                            <option value="CREATE" @selected(request('action') == 'CREATE')>CREATE</option>
                            <option value="UPDATE" @selected(request('action') == 'UPDATE')>UPDATE</option>
                            <option value="DELETE" @selected(request('action') == 'DELETE')>DELETE</option>
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Modul</label>
                        <select name="module" class="form-select">
                            <option value="">Semua Modul</option>
                            <option value="Course" @selected(request('module') == 'Course')>Course</option>
                            <option value="Participant" @selected(request('module') == 'Participant')>Participant</option>
                            <option value="Enrollment" @selected(request('module') == 'Enrollment')>Enrollment</option>
                        </select>
                    </div>

                    <div class="col-md-2 d-flex align-items-end">
                        <button type="submit" class="btn w-100 text-white"
                            style="background:#e91e63;">
                            Cari
                        </button>
                    </div>

                </div>

                <div class="mt-3">
                    <a href="{{ route('audit-logs.index') }}"
                        class="btn btn-outline-secondary btn-sm">
                        Reset Filter
                    </a>
                </div>
            </form>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead style="background:#fce4ec;">
                        <tr>
                            <th>No</th>
                            <th>Pengguna</th>
                            <th>Role</th>
                            <th>Aksi</th>
                            <th>Modul</th>
                            <th>Record ID</th>
                            <th>Deskripsi</th>
                            <th>IP Address</th>
                            <th>Waktu</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($logs as $log)
                            <tr>
                                <td>{{ $logs->firstItem() + $loop->index }}</td>
                                <td>{{ $log->user_name }}</td>
                                <td>
                                    <span class="badge rounded-pill"
                                        style="background:#fce4ec;color:#ad1457;">
                                        {{ ucfirst($log->role) }}
                                    </span>
                                </td>
                                <td>
                                    @php
                                        $actionColor = [
                                            'CREATE' => 'success',
                                            'UPDATE' => 'warning',
                                            'DELETE' => 'danger',
                                        ][$log->action] ?? 'secondary';
                                    @endphp

                                    <span class="badge bg-{{ $actionColor }}">
                                        {{ $log->action }}
                                    </span>
                                </td>
                                <td>{{ $log->module }}</td>
                                <td>{{ $log->record_id ?? '-' }}</td>
                                <td>{{ $log->description }}</td>
                                <td>{{ $log->ip_address ?? '-' }}</td>
                                <td>{{ $log->created_at->format('d-m-Y H:i:s') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center text-muted py-4">
                                    Belum ada aktivitas yang tercatat.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $logs->links() }}
            </div>
        </div>
    </div>

</div>
@endsection
