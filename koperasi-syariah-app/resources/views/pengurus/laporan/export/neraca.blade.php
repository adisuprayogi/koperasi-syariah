<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Neraca</title>
</head>
<body>
    <table>
        <tr>
            <td colspan="3" style="font-weight:bold; font-size:14px; background-color:#059669; color:#ffffff; text-align:center;">
                NERACA
            </td>
        </tr>
        <tr>
            <td colspan="3" style="text-align:center; background-color:#059669; color:#ffffff;">
                Koperasi Syariah — Per Tanggal {{ \Carbon\Carbon::parse($tanggal)->translatedFormat('d F Y') }}
            </td>
        </tr>
        <tr><td colspan="3"></td></tr>

        <!-- ASET -->
        <tr style="background-color:#2563EB; color:#ffffff; font-weight:bold;">
            <td colspan="2">ASET (AKTIVA)</td>
            <td style="text-align:right;">JUMLAH</td>
        </tr>
        @forelse($aset['groups'] as $group)
            <tr style="background-color:#EFF6FF; font-weight:bold;">
                <td colspan="3">{{ $group['nama'] }}</td>
            </tr>
            @foreach($group['items'] as $item)
                <tr>
                    <td>{{ $item['akun']->kode_akun }}</td>
                    <td>{{ $item['akun']->nama_akun }}</td>
                    <td style="text-align:right;">{{ $item['nilai'] }}</td>
                </tr>
            @endforeach
            <tr style="font-weight:bold;">
                <td colspan="2">Subtotal {{ $group['nama'] }}</td>
                <td style="text-align:right;">{{ $group['total'] }}</td>
            </tr>
        @empty
            <tr><td colspan="3">Belum ada saldo aset.</td></tr>
        @endforelse
        <tr style="background-color:#FCD34D; font-weight:bold;">
            <td colspan="2">TOTAL ASET</td>
            <td style="text-align:right;">{{ $totalAset }}</td>
        </tr>
        <tr><td colspan="3"></td></tr>

        <!-- LIABILITAS -->
        <tr style="background-color:#EA580C; color:#ffffff; font-weight:bold;">
            <td colspan="2">LIABILITAS</td>
            <td style="text-align:right;">JUMLAH</td>
        </tr>
        @forelse($liabilitas['groups'] as $group)
            <tr style="background-color:#FFF7ED; font-weight:bold;">
                <td colspan="3">{{ $group['nama'] }}</td>
            </tr>
            @foreach($group['items'] as $item)
                <tr>
                    <td>{{ $item['akun']->kode_akun }}</td>
                    <td>{{ $item['akun']->nama_akun }}</td>
                    <td style="text-align:right;">{{ $item['nilai'] }}</td>
                </tr>
            @endforeach
        @empty
            <tr><td colspan="3">Belum ada saldo liabilitas.</td></tr>
        @endforelse
        <tr style="font-weight:bold;">
            <td colspan="2">Total Liabilitas</td>
            <td style="text-align:right;">{{ $totalLiabilitas }}</td>
        </tr>
        <tr><td colspan="3"></td></tr>

        <!-- EKUITAS -->
        <tr style="background-color:#7C3AED; color:#ffffff; font-weight:bold;">
            <td colspan="2">EKUITAS</td>
            <td style="text-align:right;">JUMLAH</td>
        </tr>
        @foreach($ekuitas['groups'] as $group)
            <tr style="background-color:#F5F3FF; font-weight:bold;">
                <td colspan="3">{{ $group['nama'] }}</td>
            </tr>
            @foreach($group['items'] as $item)
                <tr>
                    <td>{{ $item['akun']->kode_akun }}</td>
                    <td>{{ $item['akun']->nama_akun }}</td>
                    <td style="text-align:right;">{{ $item['nilai'] }}</td>
                </tr>
            @endforeach
        @endforeach
        @if(abs($shuTahunLalu ?? 0) >= 0.01)
        <tr>
            <td colspan="2">SHU Tahun Lalu (belum dibagikan)</td>
            <td style="text-align:right;">{{ $shuTahunLalu }}</td>
        </tr>
        @endif
        <tr>
            <td colspan="2">SHU Tahun Berjalan</td>
            <td style="text-align:right;">{{ $shuBerjalan }}</td>
        </tr>
        <tr style="font-weight:bold;">
            <td colspan="2">Total Ekuitas</td>
            <td style="text-align:right;">{{ $totalEkuitas }}</td>
        </tr>
        <tr style="background-color:#FCD34D; font-weight:bold;">
            <td colspan="2">TOTAL PASIVA (KEWAJIBAN + EKUITAS)</td>
            <td style="text-align:right;">{{ $totalPasiva }}</td>
        </tr>
        <tr><td colspan="3"></td></tr>

        <tr style="font-weight:bold; background-color:{{ abs($selisih) < 1 ? '#D1FAE5' : '#FEE2E2' }};">
            <td colspan="2">{{ abs($selisih) < 1 ? 'NERACA SEIMBANG' : 'SELISIH (TIDAK SEIMBANG)' }}</td>
            <td style="text-align:right;">{{ abs($selisih) < 1 ? 0 : abs($selisih) }}</td>
        </tr>
    </table>
</body>
</html>
