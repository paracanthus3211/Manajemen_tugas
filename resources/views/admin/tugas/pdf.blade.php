<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan Data User</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
        }
        h2, h4 {
            text-align: center;
            margin: 2px 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        th, td {
            border: 1px solid #444;
            padding: 6px;
            text-align: center;
        }
        th {
            background: #f2f2f2;
        }
        td:nth-child(2),
        td:nth-child(3) {
            text-align: left; /* biar nama & email rata kiri */
        }
    </style>
</head>
<body>

    <h2>Data Tugas</h2>
    <h4>Tanggal : {{ $tanggal }}</h4>
    <h4>Pukul : {{ $jam }}</h4>

    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="25%">Nama</th>
                <th width="25%">Email</th>
                <th width="20%">Tugas</th>
                <th width="20%">Tanggal Mulai</th>
                <th width="20%">Tanggal Selesai</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($tugas as $item)
                <tr>
                    <td align="center">{{ $loop->iteration }}</td>
                    <td>{{ $item->user->nama }}</td>
                    <td>{{ $item->user->email }}</td>
                    <td>{{ $item->tugas }}</td>
                    <td>{{ $item->tanggal_mulai }}</td>
                    <td>{{ $item->tanggal_selesai }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

</body>
</html>
