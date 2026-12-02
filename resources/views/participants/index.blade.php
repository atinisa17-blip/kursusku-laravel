<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Peserta - KursusKu</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 30px;
            font-family: Arial, sans-serif;
            background: #fff5f8;
            color: #333;
        }

        .container {
            max-width: 1200px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 14px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.06);
        }

        h1 {
            color: #c2185b;
            margin-top: 0;
        }

        .btn {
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

        .btn-edit {
            background: #f06292;
        }

        .btn-delete {
            background: #c2185b;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 22px;
        }

        th, td {
            padding: 13px;
            border-bottom: 1px solid #f5d5e0;
            text-align: left;
        }

        th {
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
        }

        .aksi form {
            margin: 0;
        }

        .alert {
            padding: 12px;
            margin: 15px 0;
            background: #fce4ec;
            color: #880e4f;
            border-radius: 7px;
        }

        .pagination {
            margin-top: 20px;
        }
    </style>
</head>

<body>

<div class="container">

    <h1>Data Peserta</h1>
    <p>Kelola data peserta kursus KursusKu.</p>

    @if (session('success'))
        <div class="alert">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="alert">
            {{ session('error') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <a href="{{ route('participants.create') }}" class="btn">
        + Tambah Peserta
    </a>

    <table>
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
                            <span>-</span>
                        @endif
                    </td>

                    <td>{{ $participant->name }}</td>
                    <td>{{ $participant->email }}</td>
                    <td>{{ $participant->phone ?? '-' }}</td>

                    <td>
                        <div class="aksi">
                            <a href="{{ route('participants.edit', $participant->id) }}"
                               class="btn btn-edit">
                                Edit
                            </a>

                            @if (auth()->user()->role === 'admin')
                                <form action="{{ route('participants.destroy', $participant->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus peserta ini?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-delete">
                                        Hapus
                                    </button>
                                </form>
                            @endif
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align:center;">
                        Belum ada data peserta.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="pagination">
        {{ $participants->links() }}
    </div>

</div>

</body>
</html>
