<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Kursus</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
            color: #333;
        }

        h2 {
            text-align: center;
            color: #c2185b;
            margin-bottom: 5px;
        }

        .tanggal {
            text-align: center;
            margin-bottom: 20px;
            color: #666;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background-color: #e91e63;
            color: white;
            padding: 8px;
        }

        td {
            border: 1px solid #ddd;
            padding: 7px;
        }

        tr:nth-child(even) {
            background-color: #fff0f5;
        }
    </style>
</head>
<body>

    <h2>LAPORAN DATA KURSUS KURSUSKU</h2>

    <p class="tanggal">
        Dicetak pada: {{ now()->format('d-m-Y H:i') }}
    </p>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kode</th>
                <th>Nama Kursus</th>
                <th>Deskripsi</th>
                <th>Biaya</th>
                <th>Kuota</th>
                <th>Tanggal Mulai</th>
                <th>Status</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($courses as $index => $course)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $course->code }}</td>
                    <td>{{ $course->name }}</td>
                    <td>{{ $course->description }}</td>
                    <td>Rp {{ number_format($course->fee, 0, ',', '.') }}</td>
                    <td>{{ $course->quota }}</td>
                    <td>{{ $course->start_date }}</td>
                    <td>{{ ucfirst($course->status) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" style="text-align:center;">
                        Tidak ada data kursus.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>
