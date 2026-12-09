<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Peserta</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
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
        }

        .center {
            text-align: center;
        }
    </style>
</head>
<body>

    <h2>LAPORAN DATA PESERTA KURSUSKU</h2>

    <p>
        Dicetak pada: {{ now()->format('d-m-Y H:i') }}
    </p>

    <table>
        <thead>
            <tr>
                <th class="center">No</th>
                <th>Nama Peserta</th>
                <th>Email</th>
                <th>Telepon</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($participants as $index => $participant)
                <tr>
                    <td class="center">{{ $index + 1 }}</td>
                    <td>{{ $participant->name }}</td>
                    <td>{{ $participant->email }}</td>
                    <td>{{ $participant->phone ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="center">
                        Belum ada data peserta.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>
