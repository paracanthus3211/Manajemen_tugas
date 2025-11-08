<table>
    <tr>
        <td colspan="6" style="text-align: center; font-weight: bold; font-size: 14px;">
            Data Tugas
        </td>
    </tr>
    <tr>
        <td colspan="6" style="text-align: center;">
            Tanggal : {{ $tanggal }}
        </td>
    </tr>
    <tr>
        <td colspan="6" style="text-align: center;">
            Pukul : {{ $jam }}
        </td>
    </tr>
</table>

<br>

<table border="1" cellspacing="0" cellpadding="5">
    <thead>
        <tr style="background-color: #f2f2f2; text-align: center;">
            <th width="20" align="center">No</th>
            <th width="20" align="center">Nama</th>
            <th width="20" align="center">Email</th>
            <th width="30" align="center">Tugas</th>
            <th width="20" align="center">Tanggal Mulai</th>
            <th width="20" align="center">Tanggal Selesai</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($tugas as $item)
            <tr>
                <td style="text-align: center;">{{ $loop->iteration }}</td>
                <td>{{ $item->user->nama }}</td>
                <td>{{ $item->user->email }}</td>
                <td>{{ $item->tugas }}</td>
                <td align="center">{{ $item->tanggal_mulai }}</td>
                <td align="center">{{ $item->tanggal_selesai }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
