<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Laba Rugi</title>
</head>
<body>
    @php
        $namaBulan = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'][$bulan-1] ?? '';
    @endphp
    <table>
        <tr>
            <td colspan="3" style="font-weight:bold; font-size:14px; background-color:#059669; color:#ffffff; text-align:center;">
                LAPORAN LABA RUGI
            </td>
        </tr>
        <tr>
            <td colspan="3" style="text-align:center; background-color:#059669; color:#ffffff;">
                Koperasi Syariah — Periode {{ $namaBulan }} {{ $tahun }}
            </td>
        </tr>
        <tr><td colspan="3"></td></tr>

        <!-- PENDAPATAN -->
        <tr style="background-color:#10B981; color:#ffffff; font-weight:bold;">
            <td colspan="2">PENDAPATAN</td>
            <td style="text-align:right;">JUMLAH</td>
        </tr>
        @forelse($pendapatanGroups as $group)
            <tr style="background-color:#ECFDF5; font-weight:bold;">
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
            <tr><td colspan="3">Belum ada pendapatan pada periode ini.</td></tr>
        @endforelse
        <tr style="background-color:#FCD34D; font-weight:bold;">
            <td colspan="2">TOTAL PENDAPATAN</td>
            <td style="text-align:right;">{{ $totalPendapatan }}</td>
        </tr>
        <tr><td colspan="3"></td></tr>

        <!-- BEBAN -->
        <tr style="background-color:#EF4444; color:#ffffff; font-weight:bold;">
            <td colspan="2">BEBAN</td>
            <td style="text-align:right;">JUMLAH</td>
        </tr>
        @forelse($bebanGroups as $group)
            <tr style="background-color:#FEF2F2; font-weight:bold;">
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
            <tr><td colspan="3">Belum ada beban pada periode ini.</td></tr>
        @endforelse
        <tr style="background-color:#FCD34D; font-weight:bold;">
            <td colspan="2">TOTAL BEBAN</td>
            <td style="text-align:right;">{{ $totalBeban }}</td>
        </tr>
        <tr><td colspan="3"></td></tr>

        <!-- SHU -->
        <tr style="background-color:#2563EB; color:#ffffff; font-weight:bold;">
            <td colspan="2">SISA HASIL USAHA (SHU)</td>
            <td style="text-align:right;">{{ $shu }}</td>
        </tr>
    </table>
</body>
</html>
