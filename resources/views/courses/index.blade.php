@extends('layouts.app')

@section('title', 'Daftar Kursus - KursusKu')

@section('content')

<style>
    .kursus-card {
        max-width: 1100px;
        margin: auto;
        background: white;
        padding: 28px;
        border-radius: 16px;
        box-shadow: 0 4px 18px #e9c7d9;
        color: #4a2340;
    }

    .kursus-card h1 {
        color: #c04483;
        margin-top: 0;
    }

    .subtitle {
        color: #87677b;
        margin-bottom: 24px;
    }

    .btn-kursus {
        display: inline-block;
        padding: 10px 15px;
        border-radius: 8px;
        text-decoration: none;
        background: #d94f96;
        color: white;
        font-weight: bold;
        border: none;
        cursor: pointer;
    }

    .btn-kursus:hover {
        background: #bd347b;
        color: white;
    }

    .btn-reset {
        background: #87677b;
    }

    .btn-reset:hover {
        background: #684b5e;
    }

    .btn-csv {
        background: #26966b;
    }

    .btn-csv:hover {
        background: #19764f;
        color: white;
    }

    .btn-pdf {
        background: #dc5264;
    }

    .btn-pdf:hover {
        background: #b93649;
        color: white;
    }

    .table-wrapper {
        width: 100%;
        overflow-x: auto;
        border: 1px solid #f1d7e5;
        border-radius: 10px;
    }

    .table-kursus {
        width: 100%;
        min-width: 850px;
        border-collapse: collapse;
        margin-bottom: 0;
    }

    .table-kursus th,
    .table-kursus td {
        padding: 14px 12px;
        border-bottom: 1px solid #f5e2ec;
        text-align: left;
        vertical-align: middle;
    }

    .table-kursus th {
        background: #fce1ee;
        color: #79365b;
        font-size: 13px;
    }

    .table-kursus tbody tr:hover {
        background: #fff8fb;
    }

    .success-message {
        background: #e3f8e8;
        color: #216b35;
        padding: 12px 15px;
        border-radius: 8px;
        margin-bottom: 18px;
    }

    .empty {
        text-align: center !important;
        padding: 28px !important;
        color: #8b6a7e;
    }

    .aksi {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .aksi form {
        margin: 0;
    }

    .btn-detail,
    .btn-edit,
    .btn-hapus {
        display: inline-block;
        padding: 8px 13px;
        border: none;
        border-radius: 7px;
        color: white;
        font-size: 13px;
        font-weight: bold;
        text-decoration: none;
        cursor: pointer;
    }

    .btn-detail {
        background: #3986c9;
    }

    .btn-edit {
        background: #d94f96;
    }

    .btn-hapus {
        background: #e05265;
    }

    .status {
        display: inline-block;
        padding: 5px 9px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: bold;
    }

    .status-draft {
        background: #f0e7f0;
        color: #765b76;
    }

    .status-open {
        background: #e0f7e9;
        color: #247447;
    }

    .status-closed {
        background: #ffe4e6;
        color: #b42336;
    }

    .pagination-wrapper {
        margin-top: 25px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
    }

    .pagination-info {
        color: #87677b;
        font-size: 14px;
    }

    .pagination-nav {
        display: flex;
        align-items: center;
        gap: 6px;
        flex-wrap: wrap;
    }

    .page-link-custom,
    .page-active,
    .page-disabled {
        display: inline-block;
        padding: 9px 14px;
        border-radius: 7px;
        font-size: 14px;
        text-decoration: none;
    }

    .page-link-custom {
        border: 1px solid #f1d7e5;
        color: #c04483;
        background: white;
    }

    .page-link-custom:hover {
        background: #fce1ee;
    }

    .page-active {
        background: #d94f96;
        color: white;
        border: 1px solid #d94f96;
    }

    .page-disabled {
        border: 1px solid #f1d7e5;
        color: #b9a6b1;
        background: #f8f1f5;
    }

    @media (max-width: 600px) {
        .kursus-card {
            padding: 18px;
        }

        .pagination-wrapper {
            flex-direction: column;
            align-items: flex-start;
        }
    }
</style>

<div class="kursus-card">

    <h1>Daftar Kursus</h1>

    <p class="subtitle">
        Kelola dan pantau data kursus yang tersedia di KursusKu.
    </p>

    @if (session('success'))
        <div class="success-message">
            {{ session('success') }}
        </div>
    @endif

    <!-- Tombol tambah, pencarian, dan filter -->
    <div class="d-flex flex-wrap gap-2 align-items-center mb-4">

        <a href="{{ route('courses.create') }}"
           class="btn-kursus">
            + Tambah Kursus
        </a>

        <form action="{{ route('courses.index') }}"
              method="GET"
              class="d-flex flex-wrap gap-2">

            <input
                type="text"
                name="q"
                value="{{ request('q') }}"
                placeholder="Cari kode atau nama kursus..."
                class="form-control"
                style="min-width: 220px;"
            >

            <select name="status" class="form-select">
                <option value="">Semua Status</option>

                <option value="open" {{ request('status') == 'open' ? 'selected' : '' }}>
                    Open
                </option>

                <option value="closed" {{ request('status') == 'closed' ? 'selected' : '' }}>
                    Closed
                </option>

                <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>
                    Draft
                </option>
            </select>

            <button type="submit" class="btn-kursus">
                Cari
            </button>

            <a href="{{ route('courses.index') }}"
               class="btn-kursus btn-reset">
                Reset
            </a>

        </form>

        <!-- Tombol Export -->
        <div class="d-flex flex-wrap gap-2">

            <a href="{{ route('export.courses.csv', request()->only('q', 'status')) }}"
               class="btn-kursus btn-csv">
                Export CSV
            </a>

            <a href="{{ route('export.courses.pdf', request()->only('q', 'status')) }}"
               class="btn-kursus btn-pdf">
                Export PDF
            </a>

        </div>

    </div>

    <!-- Tabel daftar kursus -->
    <div class="table-wrapper">

        <table class="table-kursus">

            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode</th>
                    <th>Nama Kursus</th>
                    <th>Biaya</th>
                    <th>Kuota</th>
                    <th>Tanggal Mulai</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($courses as $course)
                    <tr>
                        <td>
                            {{ $courses->firstItem() + $loop->index }}
                        </td>

                        <td>{{ $course->code }}</td>

                        <td>{{ $course->name }}</td>

                        <td>
                            Rp {{ number_format($course->fee, 0, ',', '.') }}
                        </td>

                        <td>{{ $course->quota }}</td>

                        <td>
                            {{ $course->start_date->format('d-m-Y') }}
                        </td>

                        <td>
                            <span class="status status-{{ $course->status }}">
                                {{ ucfirst($course->status) }}
                            </span>
                        </td>

                        <td>
                            <div class="aksi">

                                <a href="{{ route('courses.show', $course->id) }}"
                                   class="btn-detail">
                                    Detail
                                </a>

                                <a href="{{ route('courses.edit', $course->id) }}"
                                   class="btn-edit">
                                    Edit
                                </a>

                                @if (auth()->user()->role === 'admin')
                                    <form
                                        action="{{ route('courses.destroy', $course->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus kursus ini?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn-hapus">
                                            Hapus
                                        </button>
                                    </form>
                                @endif

                            </div>
                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="8" class="empty">
                            Data kursus tidak ditemukan.
                            Silakan coba kata kunci atau filter lainnya.
                        </td>
                    </tr>
                @endforelse
            </tbody>

        </table>
    </div>

    <!-- Pagination -->
    <div class="pagination-wrapper">

        <div class="pagination-info">
            Menampilkan {{ $courses->firstItem() ?? 0 }}
            sampai {{ $courses->lastItem() ?? 0 }}
            dari {{ $courses->total() }} kursus
        </div>

        <div class="pagination-nav">

            @if ($courses->onFirstPage())
                <span class="page-disabled">
                    « Sebelumnya
                </span>
            @else
                <a href="{{ $courses->previousPageUrl() }}"
                   class="page-link-custom">
                    « Sebelumnya
                </a>
            @endif

            @foreach ($courses->getUrlRange(1, $courses->lastPage()) as $page => $url)

                @if ($page == $courses->currentPage())
                    <span class="page-active">
                        {{ $page }}
                    </span>
                @else
                    <a href="{{ $url }}" class="page-link-custom">
                        {{ $page }}
                    </a>
                @endif

            @endforeach

            @if ($courses->hasMorePages())
                <a href="{{ $courses->nextPageUrl() }}"
                   class="page-link-custom">
                    Selanjutnya »
                </a>
            @else
                <span class="page-disabled">
                    Selanjutnya »
                </span>
            @endif

        </div>
    </div>

</div>

@endsection
