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

class NeracaExport implements FromView, WithTitle, WithColumnWidths, WithEvents
{
    private $tanggal;

    public function __construct($tanggal)
    {
        $this->tanggal = Carbon::parse($tanggal)->format('Y-m-d');
    }

    public function view(): View
    {
        $data = LaporanController::dataNeraca($this->tanggal);

        return view('pengurus.laporan.export.neraca', array_merge($data, [
            'tanggal' => $this->tanggal,
        ]));
    }

    public function title(): string
    {
        return 'Neraca ' . Carbon::parse($this->tanggal)->format('d-m-Y');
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

                $sheet->getStyle('A1:C' . $lastRow)->applyFromArray([
                    'borders' => [
                        'allBorders' => [
                            'borderStyle' => Border::BORDER_THIN,
                            'color' => ['argb' => 'D1D5DB'],
                        ],
                    ],
                ]);

                $sheet->getStyle('C1:C' . $lastRow)->getNumberFormat()->setFormatCode('#,##0');
            },
        ];
    }
}
