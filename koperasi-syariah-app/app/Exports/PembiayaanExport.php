<?php

namespace App\Exports;

use App\Models\PengajuanPembiayaan;
use App\Models\Koperasi;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use Illuminate\Contracts\View\View;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class PembiayaanExport implements FromView, WithTitle, WithStyles, WithColumnWidths, WithEvents
{
    protected $search;
    protected $status;
    protected $jenisPembiayaanId;

    public function __construct($search = null, $status = null, $jenisPembiayaanId = null)
    {
        $this->search = $search;
        $this->status = $status;
        $this->jenisPembiayaanId = $jenisPembiayaanId;
    }

    private function getPembiayaanData()
    {
        $query = PengajuanPembiayaan::with(['anggota', 'angsurans', 'jenisPembiayaan'])
            ->whereIn('status', ['cair', 'lunas']);

        if ($this->status) {
            $query->where('status', $this->status);
        }

        if ($this->jenisPembiayaanId) {
            $query->where('jenis_pembiayaan_id', $this->jenisPembiayaanId);
        }

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('kode_pengajuan', 'like', "%{$this->search}%")
                  ->orWhereHas('anggota', function ($sq) {
                      $sq->where('nama_lengkap', 'like', "%{$this->search}%")
                         ->orWhere('no_anggota', 'like', "%{$this->search}%");
                  });
            });
        }

        $pembiayaans = $query->orderBy('updated_at', 'desc')->get();

        $totalPlafond = 0;
        $totalMargin = 0;
        $totalDibayar = 0;
        $totalSisa = 0;

        $data = [];
        foreach ($pembiayaans as $p) {
            $totalPlafond += $p->jumlah_pengajuan;
            $totalMargin += $p->jumlah_margin;
            $totalDibayar += $p->totalDibayar();
            $totalSisa += $p->sisaTotal();

            $data[] = (object) [
                'id' => $p->id,
                'kode_pengajuan' => $p->kode_pengajuan,
                'nama_anggota' => $p->anggota->nama_lengkap,
                'no_anggota' => $p->anggota->nomor_anggota ?? $p->anggota->no_anggota,
                'jenis_pembiayaan' => $p->jenisPembiayaan->nama_pembiayaan ?? '-',
                'tenor' => $p->tenor,
                'plafond' => $p->jumlah_pengajuan,
                'margin' => $p->jumlah_margin,
                'total_bayar' => $p->totalDibayar(),
                'sisa' => $p->sisaTotal(),
                'status' => $p->status,
            ];
        }

        return [
            'data' => $data,
            'totals' => [
                'plafond' => $totalPlafond,
                'margin' => $totalMargin,
                'total_bayar' => $totalDibayar,
                'sisa' => $totalSisa,
            ]
        ];
    }

    public function view(): View
    {
        $koperasi = Koperasi::first();
        $result = $this->getPembiayaanData();

        return view('exports.pembiayaan', [
            'koperasi' => $koperasi,
            'pembiayaanData' => $result['data'],
            'totals' => $result['totals'],
        ]);
    }

    public function title(): string
    {
        return 'Laporan Pembiayaan';
    }

    public function styles($sheet)
    {
        return [
            1 => [
                'font' => ['bold' => true, 'size' => 14],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
            ],
            2 => [
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
            ],
        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 6,
            'B' => 18,
            'C' => 25,
            'D' => 15,
            'E' => 22,
            'F' => 10,
            'G' => 20,
            'H' => 20,
            'I' => 20,
            'J' => 12,
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();
                $sheet->getPageSetup()->setOrientation(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::ORIENTATION_LANDSCAPE);

                // Format kolom G, H, I (Plafond, Total Bayar, Sisa) sebagai number dengan separator ribuan
                $lastRow = $sheet->getHighestRow();
                foreach (['G', 'H', 'I'] as $col) {
                    for ($row = 2; $row <= $lastRow; $row++) {
                        $sheet->getStyle($col . $row)->getNumberFormat()
                            ->setFormatCode('#,##0');
                    }
                }
            },
        ];
    }
}
