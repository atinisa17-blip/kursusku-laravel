@extends('layouts.app')

@section('content')

<style>
    .participant-wrapper {
        background: #fff5f8;
        padding: 30px 15px;
        min-height: 80vh;
    }

    .participant-container {
        max-width: 1200px;
        margin: auto;
        background: white;
        padding: 30px;
        border-radius: 14px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.06);
    }

    .participant-container h1 {
        color: #c2185b;
        font-weight: 800;
    }

    .participant-btn {
        display: inline-block;
        padding: 10px 16px;
        border-radius: 7px;
        text-decoration: none;
        border: none;
        cursor: pointer;
        font-size: 14px;
        color: white;
        background: #e91e63;
    }

    .participant-btn:hover {
        color: white;
        opacity: 0.9;
    }

    .btn-edit {
        background: #f06292;
    }

    .btn-delete {
        background: #c2185b;
    }

    .btn-csv {
        background: #2e9d65;
    }

    .btn-pdf {
        background: #d84343;
    }

    .participant-toolbar {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
        align-items: center;
        margin: 20px 0;
    }

    .search-input {
        padding: 10px;
        border: 1px solid #f5b7cc;
        border-radius: 7px;
        min-width: 220px;
    }

    .participant-table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 22px;
    }

    .participant-table th,
    .participant-table td {
        padding: 13px;
        border-bottom: 1px solid #f5d5e0;
        text-align: left;
        vertical-align: middle;
    }

    .participant-table th {
        background: #fce4ec;
        color: #880e4f;
    }

    .foto-peserta {
        width: 65px;
        height: 65px;
        object-fit: cover;
        border-radius: 8px;
        border: 2px solid #f5d5e0;
    }

    .aksi {
        display: flex;
        gap: 7px;
        align-items: center;
        flex-wrap: wrap;
    }

    .aksi form {
        margin: 0;
    }

    .participant-alert {
        padding: 12px;
        margin: 15px 0;
        background: #fce4ec;
        color: #880e4f;
        border-radius: 7px;
    }

    .participant-pagination {
        margin-top: 20px;
    }

    @media (max-width: 768px) {
        .participant-container {
            padding: 15px;
            overflow-x: auto;
        }

        .participant-table {
            min-width: 750px;
        }
    }
</style>

<div class="participant-wrapper">
    <div class="participant-container">

        <h1>Data Peserta</h1>
        <p>Kelola data peserta kursus KursusKu.</p>

        @if (session('success'))
            <div class="participant-alert">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="participant-alert">
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="participant-alert">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <a href="{{ route('participants.create') }}"
           class="participant-btn">
            + Tambah Peserta
        </a>

        <form action="{{ route('participants.index') }}"
              method="GET"
              class="participant-toolbar">

            <input
                type="text"
                name="q"
                class="search-input"
                placeholder="Cari nama, email, atau telepon..."
                value="{{ request('q') }}">

            <button type="submit" class="participant-btn">
                Cari
            </button>

            <a href="{{ route('participants.index') }}"
               class="participant-btn btn-edit">
                Reset
            </a>

            <a href="{{ route('export.participants.csv', request()->only('q')) }}"
               class="participant-btn btn-csv">
                Export CSV
            </a>

            <a href="{{ route('export.participants.pdf', request()->only('q')) }}"
               class="participant-btn btn-pdf">
                Export PDF
            </a>
        </form>

        <table class="participant-table">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Foto</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>No. HP</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($participants as $participant)
                    <tr>
                        <td>{{ $participants->firstItem() + $loop->index }}</td>

                        <td>
                            @if ($participant->photo)
                                <img
                                    src="{{ asset('storage/' . $participant->photo) }}"
                                    alt="Foto {{ $participant->name }}"
                                    class="foto-peserta">
                            @else
                                -
                            @endif
                        </td>

                        <td>{{ $participant->name }}</td>
                        <td>{{ $participant->email }}</td>
                        <td>{{ $participant->phone ?? '-' }}</td>

                        <td>
                            <div class="aksi">
                                <a href="{{ route('participants.edit', $participant->id) }}"
                                   class="participant-btn btn-edit">
                                    Edit
                                </a>

                                @if (auth()->user()->role === 'admin')
                                    <form
                                        action="{{ route('participants.destroy', $participant->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus peserta ini?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="participant-btn btn-delete">
                                            Hapus
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center">
                            Belum ada data peserta.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="participant-pagination">
            {{ $participants->appends(request()->query())->links() }}
        </div>

    </div>
</div>

@endsection
