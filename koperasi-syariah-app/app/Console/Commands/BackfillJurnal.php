<?php

namespace App\Console\Commands;

use App\Services\JurnalPostingService;
use Illuminate\Console\Command;

class BackfillJurnal extends Command
{
    protected $signature = 'akuntansi:backfill-jurnal';

    protected $description = 'Posting jurnal otomatis untuk transaksi lama (idempoten, aman diulang)';

    public function handle(JurnalPostingService $service): int
    {
        $this->info('Memulai backfill jurnal transaksi lama...');

        $hasil = $service->backfillSemua();

        $this->table(['Item', 'Jumlah'], [
            ['Jurnal simpanan baru', $hasil['simpanan_baru']],
            ['Jurnal pencairan baru', $hasil['pencairan_baru']],
            ['Jurnal angsuran baru', $hasil['angsuran_baru']],
            ['Angsuran dilewati', $hasil['angsuran_dilewati']],
        ]);

        foreach ($hasil['pesan'] as $pesan) {
            $this->warn($pesan);
        }

        $this->info('Backfill selesai.');

        return self::SUCCESS;
    }
}
