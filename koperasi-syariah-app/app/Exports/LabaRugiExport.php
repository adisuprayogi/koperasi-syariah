<?php

namespace App\Exports;

use App\Http\Controllers\LaporanController;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use Illuminate\Contracts\View\View;
use PhpOffice\PhpSpreadsheet\Style\Border;

class LabaRugiExport implements FromView, WithTitle, WithColumnWidths, WithEvents
{
    private $bulan;
    private $tahun;

    public function __construct($bulan, $tahun)
    {
        $this->bulan = $bulan;
        $this->tahun = $tahun;
    }

    public function view(): View
    {
        $dari = Carbon::createFromDate($this->tahun, $this->bulan, 1)->startOfMonth()->format('Y-m-d');
        $sampai = Carbon::createFromDate($this->tahun, $this->bulan, 1)->endOfMonth()->format('Y-m-d');

        $data = LaporanController::dataLabaRugi($dari, $sampai);

        return view('pengurus.laporan.export.laba_rugi', array_merge($data, [
            'bulan' => $this->bulan,
            'tahun' => $this->tahun,
        ]));
    }

    public function title(): string
    {
        $namaBulan = $this->getNamaBulan($this->bulan);
        return "Laba Rugi {$namaBulan} {$this->tahun}";
    }

    public function columnWidths(): array
    {
        return [
            'A' => 12,  // Kode akun
            'B' => 40,  // Nama akun / uraian
            'C' => 22,  // Jumlah
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();
                $lastRow = $sheet->getHighestRow();

                // Border seluruh area data
                $sheet->getStyle('A1:C' . $lastRow)->applyFromArray([
                    'borders' => [
                        'allBorders' => [
                            'borderStyle' => Border::BORDER_THIN,
                            'color' => ['argb' => 'D1D5DB'],
                        ],
                    ],
                ]);

                // Format angka pada kolom jumlah
                $sheet->getStyle('C1:C' . $lastRow)->getNumberFormat()->setFormatCode('#,##0');
            },
        ];
    }

    private function getNamaBulan($bulan)
    {
        $namaBulan = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];

        return $namaBulan[$bulan] ?? 'Tidak Diketahui';
    }
}
