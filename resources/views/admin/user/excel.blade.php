<table>
    <tr>
        <td colspan="5" style="text-align: center; font-weight: bold; font-size: 14px;">
            Data User
        </td>
    </tr>
    <tr>
        <td colspan="5" style="text-align: center;">
            Tanggal : {{ $tanggal }}
        </td>
    </tr>
    <tr>
        <td colspan="5" style="text-align: center;">
            Pukul : {{ $jam }}
        </td>
    </tr>
</table>

<br>

<table border="1" cellspacing="0" cellpadding="5">
    <thead>
        <tr style="background-color: #f2f2f2; text-align: center;">
            <th>No</th>
            <th>Nama</th>
            <th>Email</th>
            <th>Jabatan</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($user as $item)
            <tr>
                <td style="text-align: center;">{{ $loop->iteration }}</td>
                <td>{{ $item->nama }}</td>
                <td>{{ $item->email }}</td>
                <td style="text-align: center;">{{ $item->jabatan }}</td>
                <td style="text-align: center;">
                    {{ $item->is_tugas ? 'Sudah Ditugaskan' : 'Belum Ditugaskan' }}
                </td>
            </tr>
        @endforeach
    </tbody>
</table>
