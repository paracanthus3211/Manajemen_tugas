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

        h2,
        h4 {
            text-align: center;
            margin: 2px 0;
        }

        th {
            background: #f2f2f2;
        }

        td:nth-child(2),
        td:nth-child(3) {
            text-align: left;
            /* biar nama & email rata kiri */
        }
    </style>
</head>

<body>

    <h2>Data Tugas</h2>
    <h4>Tanggal : {{ $tanggal }}</h4>
    <h4>Pukul : {{ $jam }}</h4>
    <hr>

    <table width="100%">
        <tbody>
            <tr>
                <td>Nama</td>
                <td>:</td>
                <td>{{ $tugas->user->nama }}</td>
            </tr>
            <tr>
                <td>Email</td>
                <td>:</td>
                <td>{{ $tugas->user->email }}</td>
            </tr>
            <tr>
                <td>Tugas</td>
                <td>:</td>
                <td>{{ $tugas->tugas }}</td>
            </tr>
            <tr>
                <td>Tanggal Mulai</td>
                <td>:</td>
                <td>{{ $tugas->tanggal_mulai }}</td>
            </tr>
            <tr>
                <td>Tanggal Selesai</td>
                <td>:</td>
                <td>{{ $tugas->tanggal_selesai }}</td>
            </tr>
        </tbody>
    </table>
    <hr>

</body>

</html>
