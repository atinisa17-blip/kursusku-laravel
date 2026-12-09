<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan Pendaftaran</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
        }

        h2 {
            text-align: center;
            margin-bottom: 5px;
        }

        p {
            text-align: center;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid #999;
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #f8bbd0;
            color: #880e4f;
        }

        .center {
            text-align: center;
        }
    </style>
</head>
<body>

    <h2>LAPORAN DATA PENDAFTARAN KURSUSKU</h2>

    <p>
        Dicetak pada: {{ now()->format('d-m-Y H:i') }}
    </p>

    <table>
        <thead>
            <tr>
                <th class="center">No.</th>
                <th>Nama Peserta</th>
                <th>Email</th>
                <th>Nama Kursus</th>
                <th>Kode Kursus</th>
                <th>Status</th>
                <th>Tanggal Pendaftaran</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($enrollments as $index => $enrollment)
                <tr>
                    <td class="center">{{ $index + 1 }}</td>
                    <td>{{ $enrollment->participant?->name ?? '-' }}</td>
                    <td>{{ $enrollment->participant?->email ?? '-' }}</td>
                    <td>{{ $enrollment->course?->name ?? '-' }}</td>
                    <td>{{ $enrollment->course?->code ?? '-' }}</td>
                    <td>{{ $enrollment->status }}</td>
                    <td>
                        {{ $enrollment->created_at?->format('d-m-Y H:i') ?? '-' }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="center">
                        Belum ada data pendaftaran.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>
