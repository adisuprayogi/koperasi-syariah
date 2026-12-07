<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Neraca - {{ \Carbon\Carbon::parse($tanggal)->translatedFormat('d F Y') }}</title>
    <style>
        @media print {
            @page { margin: 15mm; size: A4; orientation: portrait; }
            body { background: white !important; }
            .no-print { display: none !important; }
            .print-container { box-shadow: none !important; padding: 0 !important; max-width: none !important; }
        }
        body { font-family: Arial, sans-serif; font-size: 10.5pt; line-height: 1.3; margin: 20px; background: #f5f5f5; color: #000; }
        .print-container { background: white; padding: 30px; border-radius: 5px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); max-width: 900px; margin: 0 auto; }
        .header { text-align: center; border-bottom: 2px solid #000; padding-bottom: 12px; margin-bottom: 18px; }
        .header h1 { margin: 0; font-size: 18pt; }
        .header p { margin: 3px 0; font-size: 10pt; }
        .report-title { text-align: center; margin: 16px 0; }
        .report-title h2 { margin: 0; font-size: 16pt; font-weight: bold; }
        .report-title p { margin: 4px 0; font-size: 11pt; color: #555; }
        .bs-container { display: table; width: 100%; margin: 16px 0; }
        .bs-column { display: table-cell; width: 50%; vertical-align: top; }
        .bs-column:first-child { padding-right: 12px; }
        .bs-column:last-child { padding-left: 12px; }
        table.bs { width: 100%; border-collapse: collapse; }
        table.bs td { padding: 5px 8px; border: 1px solid #ccc; }
        .amount { text-align: right; white-space: nowrap; }
        .col-title { text-align: center; font-size: 13pt; font-weight: bold; margin-bottom: 10px; padding: 6px; color: #fff; }
        .col-title.aset { background: #2563eb; }
        .col-title.pasiva { background: #ea580c; }
        .cat-row td { background: #e8f4f8; font-weight: bold; }
        .group-row td { background: #f6f6f6; font-weight: bold; }
        .subtotal-row td { font-weight: bold; }
        .total-row td { background: #f0f0f0; font-weight: bold; font-size: 11.5pt; }
        .indent { padding-left: 20px; }
        .balance-summary { margin: 18px 0; padding: 14px; border-radius: 5px; }
        .balance-ok { background: #e8f5e8; border: 2px solid #28a745; }
        .balance-bad { background: #fdecea; border: 2px solid #dc3545; }
        .balance-summary h3 { margin: 0 0 8px 0; text-align: center; font-size: 13pt; }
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
            <h2>NERACA</h2>
            <p>Per Tanggal: {{ \Carbon\Carbon::parse($tanggal)->translatedFormat('d F Y') }}</p>
            <p style="font-size: 9pt; color: #666;">Dicetak pada: {{ now()->translatedFormat('d F Y H:i') }}</p>
        </div>

        <div class="bs-container">
            <!-- ASET -->
            <div class="bs-column">
                <div class="col-title aset">ASET (AKTIVA)</div>
                <table class="bs">
                    @forelse($aset['groups'] as $group)
                        <tr class="group-row"><td colspan="2">{{ $group['nama'] }}</td></tr>
                        @foreach($group['items'] as $item)
                            <tr>
                                <td class="indent">{{ $item['akun']->kode_akun }} - {{ $item['akun']->nama_akun }}</td>
                                <td class="amount">{{ number_format($item['nilai'], 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                        <tr class="subtotal-row">
                            <td class="indent">Subtotal {{ $group['nama'] }}</td>
                            <td class="amount">{{ number_format($group['total'], 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="2" style="text-align:center; color:#999;">Belum ada saldo aset.</td></tr>
                    @endforelse
                    <tr class="total-row">
                        <td>TOTAL ASET</td>
                        <td class="amount">{{ number_format($totalAset, 0, ',', '.') }}</td>
                    </tr>
                </table>
            </div>

            <!-- KEWAJIBAN & EKUITAS -->
            <div class="bs-column">
                <div class="col-title pasiva">KEWAJIBAN & EKUITAS</div>
                <table class="bs">
                    <tr class="cat-row"><td colspan="2">LIABILITAS</td></tr>
                    @forelse($liabilitas['groups'] as $group)
                        <tr class="group-row"><td colspan="2">{{ $group['nama'] }}</td></tr>
                        @foreach($group['items'] as $item)
                            <tr>
                                <td class="indent">{{ $item['akun']->kode_akun }} - {{ $item['akun']->nama_akun }}</td>
                                <td class="amount">{{ number_format($item['nilai'], 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    @empty
                        <tr><td colspan="2" style="text-align:center; color:#999;">Belum ada saldo liabilitas.</td></tr>
                    @endforelse
                    <tr class="subtotal-row">
                        <td>Total Liabilitas</td>
                        <td class="amount">{{ number_format($totalLiabilitas, 0, ',', '.') }}</td>
                    </tr>

                    <tr class="cat-row"><td colspan="2">EKUITAS</td></tr>
                    @foreach($ekuitas['groups'] as $group)
                        <tr class="group-row"><td colspan="2">{{ $group['nama'] }}</td></tr>
                        @foreach($group['items'] as $item)
                            <tr>
                                <td class="indent">{{ $item['akun']->kode_akun }} - {{ $item['akun']->nama_akun }}</td>
                                <td class="amount">{{ number_format($item['nilai'], 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    @endforeach
                    @if(abs($shuTahunLalu ?? 0) >= 0.01)
                    <tr>
                        <td class="indent">SHU Tahun Lalu (belum dibagikan)</td>
                        <td class="amount">{{ number_format($shuTahunLalu, 0, ',', '.') }}</td>
                    </tr>
                    @endif
                    <tr>
                        <td class="indent">SHU Tahun Berjalan</td>
                        <td class="amount">{{ number_format($shuBerjalan, 0, ',', '.') }}</td>
                    </tr>
                    <tr class="subtotal-row">
                        <td>Total Ekuitas</td>
                        <td class="amount">{{ number_format($totalEkuitas, 0, ',', '.') }}</td>
                    </tr>

                    <tr class="total-row">
                        <td>TOTAL PASIVA</td>
                        <td class="amount">{{ number_format($totalPasiva, 0, ',', '.') }}</td>
                    </tr>
                </table>
            </div>
        </div>

        <div class="balance-summary {{ abs($selisih) < 1 ? 'balance-ok' : 'balance-bad' }}">
            <h3>{{ abs($selisih) < 1 ? 'NERACA SEIMBANG ✓' : 'NERACA TIDAK SEIMBANG' }}</h3>
            <table style="width:100%;">
                <tr>
                    <td style="width:50%;">Total Aset</td>
                    <td class="amount" style="width:50%;">Rp {{ number_format($totalAset, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td>Total Pasiva (Kewajiban + Ekuitas)</td>
                    <td class="amount">Rp {{ number_format($totalPasiva, 0, ',', '.') }}</td>
                </tr>
                @if(abs($selisih) >= 1)
                <tr style="color:#dc3545;">
                    <td>Selisih</td>
                    <td class="amount">Rp {{ number_format(abs($selisih), 0, ',', '.') }}</td>
                </tr>
                @endif
            </table>
        </div>

        <div class="footer">
            <p><strong>Catatan:</strong> Laporan disusun dari saldo akun pada jurnal akuntansi dengan prinsip keseimbangan Aset = Kewajiban + Ekuitas.</p>
            <p style="margin-top: 8px;">Dicetak melalui Sistem Informasi Koperasi Syariah pada {{ now()->translatedFormat('d F Y H:i:s') }}</p>
        </div>
    </div>

    @if(request()->has('print'))
        <script>window.onload = function() { window.print(); };</script>
    @endif
</body>
</html>
