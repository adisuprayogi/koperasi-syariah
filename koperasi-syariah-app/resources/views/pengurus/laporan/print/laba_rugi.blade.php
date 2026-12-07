<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Laba Rugi - {{ \Carbon\Carbon::createFromDate($tahun, $bulan, 1)->locale('id')->translatedFormat('F Y') }}</title>
    <style>
        @media print {
            @page { margin: 15mm; size: A4; orientation: portrait; }
            body { background: white !important; }
            .no-print { display: none !important; }
        }
        body { font-family: Arial, sans-serif; font-size: 11pt; line-height: 1.35; margin: 20px; background: #f5f5f5; color: #000; }
        .print-container { background: white; padding: 30px; border-radius: 5px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); max-width: 800px; margin: 0 auto; }
        @media print { .print-container { box-shadow: none; padding: 0; max-width: none; } }
        .header { text-align: center; border-bottom: 2px solid #000; padding-bottom: 12px; margin-bottom: 18px; }
        .header h1 { margin: 0; font-size: 18pt; }
        .header p { margin: 3px 0; font-size: 10pt; }
        .report-title { text-align: center; margin: 18px 0; }
        .report-title h2 { margin: 0; font-size: 16pt; font-weight: bold; }
        .report-title p { margin: 4px 0; font-size: 11pt; color: #555; }
        table { width: 100%; border-collapse: collapse; margin: 16px 0; }
        td { padding: 6px 8px; border: 1px solid #ccc; }
        .amount { text-align: right; white-space: nowrap; }
        .section-header td { background: #e8f4f8; font-weight: bold; font-size: 12pt; }
        .group-row td { background: #f6f6f6; font-weight: bold; }
        .subtotal-row td { font-weight: bold; }
        .total-row td { background: #f0f0f0; font-weight: bold; }
        .profit-row td { background: #e8f5e8; font-weight: bold; font-size: 13pt; }
        .loss-row td { background: #ffe8e8; font-weight: bold; font-size: 13pt; }
        .indent { padding-left: 24px; }
        .footer { margin-top: 24px; padding-top: 12px; border-top: 1px solid #ccc; text-align: center; font-size: 9pt; color: #666; }
        .btn-print { background: #007bff; color: white; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer; font-size: 14px; }
        .btn-print:hover { background: #0056b3; }
    </style>
</head>
<body>
    <div class="print-container">
        <div class="no-print" style="text-align:center; margin-bottom:20px;">
            <button class="btn-print" onclick="window.print()">🖨️ Cetak Laporan</button>
            <button class="btn-print" onclick="window.close()" style="margin-left:10px; background:#6c757d;">❌ Tutup</button>
        </div>

        <div class="header">
            <h1>Koperasi Syariah</h1>
            <p>Laporan Keuangan Syariah</p>
        </div>

        <div class="report-title">
            <h2>LAPORAN LABA RUGI</h2>
            <p>Periode: {{ \Carbon\Carbon::createFromDate($tahun, $bulan, 1)->locale('id')->translatedFormat('F Y') }}</p>
            <p style="font-size: 9pt; color: #666;">Dicetak pada: {{ now()->translatedFormat('d F Y H:i') }}</p>
        </div>

        <table>
            <!-- PENDAPATAN -->
            <tr class="section-header"><td colspan="2">PENDAPATAN</td></tr>
            @forelse($pendapatanGroups as $group)
                <tr class="group-row"><td colspan="2">{{ $group['nama'] }}</td></tr>
                @foreach($group['items'] as $item)
                    <tr>
                        <td class="indent">{{ $item['akun']->kode_akun }} - {{ $item['akun']->nama_akun }}</td>
                        <td class="amount">Rp {{ number_format($item['nilai'], 0, ',', '.') }}</td>
                    </tr>
                @endforeach
                <tr class="subtotal-row">
                    <td class="indent">Subtotal {{ $group['nama'] }}</td>
                    <td class="amount">Rp {{ number_format($group['total'], 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr><td colspan="2" style="text-align:center; color:#999;">Belum ada pendapatan pada periode ini.</td></tr>
            @endforelse
            <tr class="total-row">
                <td>TOTAL PENDAPATAN</td>
                <td class="amount">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</td>
            </tr>

            <!-- BEBAN -->
            <tr class="section-header"><td colspan="2">BEBAN</td></tr>
            @forelse($bebanGroups as $group)
                <tr class="group-row"><td colspan="2">{{ $group['nama'] }}</td></tr>
                @foreach($group['items'] as $item)
                    <tr>
                        <td class="indent">{{ $item['akun']->kode_akun }} - {{ $item['akun']->nama_akun }}</td>
                        <td class="amount">Rp {{ number_format($item['nilai'], 0, ',', '.') }}</td>
                    </tr>
                @endforeach
                <tr class="subtotal-row">
                    <td class="indent">Subtotal {{ $group['nama'] }}</td>
                    <td class="amount">Rp {{ number_format($group['total'], 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr><td colspan="2" style="text-align:center; color:#999;">Belum ada beban pada periode ini.</td></tr>
            @endforelse
            <tr class="total-row">
                <td>TOTAL BEBAN</td>
                <td class="amount">Rp {{ number_format($totalBeban, 0, ',', '.') }}</td>
            </tr>

            <!-- SHU -->
            <tr class="{{ $shu >= 0 ? 'profit-row' : 'loss-row' }}">
                <td>SISA HASIL USAHA (SHU)</td>
                <td class="amount">Rp {{ number_format($shu, 0, ',', '.') }}</td>
            </tr>
        </table>

        <div class="footer">
            <p><strong>Catatan:</strong> Laporan ini disusun dari jurnal akuntansi koperasi untuk periode yang dipilih.</p>
            <p style="margin-top: 8px;">Dicetak melalui Sistem Informasi Koperasi Syariah pada {{ now()->translatedFormat('d F Y H:i:s') }}</p>
        </div>
    </div>

    @if(request()->has('print'))
        <script>window.onload = function() { window.print(); };</script>
    @endif
</body>
</html>
