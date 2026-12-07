<table border="1" cellpadding="5" cellspacing="0" style="width: 100%; border-collapse: collapse;">
    <thead>
        <tr style="background-color: #16a34a; color: white;">
            <th style="text-align: center; padding: 8px;">No</th>
            <th style="text-align: center; padding: 8px;">Kode</th>
            <th style="text-align: center; padding: 8px;">Nama Anggota</th>
            <th style="text-align: center; padding: 8px;">No Anggota</th>
            <th style="text-align: center; padding: 8px;">Jenis Pembiayaan</th>
            <th style="text-align: center; padding: 8px;">Tenor</th>
            <th style="text-align: right; padding: 8px;">Plafond</th>
            <th style="text-align: right; padding: 8px;">Total Bayar</th>
            <th style="text-align: right; padding: 8px;">Sisa</th>
            <th style="text-align: center; padding: 8px;">Status</th>
        </tr>
    </thead>
    <tbody>
        @foreach($pembiayaanData as $index => $data)
        <tr>
            <td style="text-align: center;">{{ $index + 1 }}</td>
            <td>{{ $data->kode_pengajuan }}</td>
            <td>{{ $data->nama_anggota }}</td>
            <td style="text-align: center;">{{ $data->no_anggota }}</td>
            <td>{{ $data->jenis_pembiayaan }}</td>
            <td style="text-align: center;">{{ $data->tenor }} Bln</td>
            <td style="text-align: right;">{{ $data->plafond }}</td>
            <td style="text-align: right;">{{ $data->total_bayar }}</td>
            <td style="text-align: right;">{{ $data->sisa }}</td>
            <td style="text-align: center;">{{ $data->status == 'cair' ? 'AKTIF' : 'LUNAS' }}</td>
        </tr>
        @endforeach
    </tbody>
    <tfoot>
        <tr style="background-color: #f2f2f2; font-weight: bold;">
            <td colspan="6" style="text-align: center;">TOTAL</td>
            <td style="text-align: right;">{{ $totals['plafond'] }}</td>
            <td style="text-align: right;">{{ $totals['total_bayar'] }}</td>
            <td style="text-align: right;">{{ $totals['sisa'] }}</td>
            <td style="text-align: center;">{{ count($pembiayaanData) }} data</td>
        </tr>
    </tfoot>
</table>
