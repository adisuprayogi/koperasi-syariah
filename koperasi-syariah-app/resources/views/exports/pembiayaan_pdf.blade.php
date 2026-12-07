<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan Pembiayaan</title>
    <style>
        body { font-family: sans-serif; font-size: 11px; }
        h2 { text-align: center; margin-bottom: 5px; }
        .info { text-align: center; margin-bottom: 15px; color: #666; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #000; padding: 6px 8px; }
        th { background-color: #16a34a; color: white; text-align: center; }
        .total td { background-color: #f2f2f2; font-weight: bold; }
        .footer { margin-top: 30px; }
        .footer table { border: none; }
        .footer td { border: none; padding: 4px; }
    </style>
</head>
<body>
    <h2>LAPORAN PEMBIAYAAN</h2>
    @if($koperasi)
        <div class="info">{{ strtoupper($koperasi->nama_koperasi) }}</div>
    @endif
    <div class="info">Tanggal Cetak: {{ \Carbon\Carbon::now()->format('d F Y H:i') }}</div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kode</th>
                <th>Nama Anggota</th>
                <th>No Anggota</th>
                <th>Jenis Pembiayaan</th>
                <th>Tenor</th>
                <th>Plafond</th>
                <th>Total Bayar</th>
                <th>Sisa</th>
                <th>Status</th>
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
                <td style="text-align: right;">{{ number_format($data->plafond, 0, ',', '.') }}</td>
                <td style="text-align: right;">{{ number_format($data->total_bayar, 0, ',', '.') }}</td>
                <td style="text-align: right;">{{ number_format($data->sisa, 0, ',', '.') }}</td>
                <td style="text-align: center;">{{ $data->status == 'cair' ? 'AKTIF' : 'LUNAS' }}</td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr class="total">
                <td colspan="6" style="text-align: center;">TOTAL</td>
                <td style="text-align: right;">{{ number_format($totals['plafond'], 0, ',', '.') }}</td>
                <td style="text-align: right;">{{ number_format($totals['total_bayar'], 0, ',', '.') }}</td>
                <td style="text-align: right;">{{ number_format($totals['sisa'], 0, ',', '.') }}</td>
                <td style="text-align: center;">{{ count($pembiayaanData) }} data</td>
            </tr>
        </tfoot>
    </table>

    <div class="footer">
        <table>
            <tr>
                <td style="width: 60%;"></td>
                <td style="width: 40%; text-align: center;">
                    <p>Menyetujui,</p>
                    <br><br><br>
                    <p style="border-bottom: 1px solid black; display: inline-block; width: 200px;">&nbsp;</p>
                    <p>Pengurus Koperasi</p>
                </td>
            </tr>
        </table>
    </div>
</body>
</html>
