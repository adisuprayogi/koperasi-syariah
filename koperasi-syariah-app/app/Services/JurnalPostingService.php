<?php

namespace App\Services;

use App\Models\Akun;
use App\Models\Angsuran;
use App\Models\Jurnal;
use App\Models\PengajuanPembiayaan;
use App\Models\Pengurus;
use App\Models\TransaksiSimpanan;
use Illuminate\Support\Facades\Log;

/**
 * Posting jurnal otomatis dari transaksi operasional (simpanan, pembiayaan,
 * angsuran) ke modul akuntansi. Pemetaan akun diatur di config/akuntansi.php.
 *
 * Prinsip aman: bila posting gagal (mis. akun belum ada / salah konfigurasi),
 * error dicatat ke log dan transaksi utama TIDAK dibatalkan.
 */
class JurnalPostingService
{
    /** Apakah posting otomatis diaktifkan. */
    protected function aktif(): bool
    {
        return (bool) config('akuntansi.auto_posting', true);
    }

    /** Resolusi id akun dari kode akun. Null bila tidak ditemukan. */
    protected function akunId(?string $kode): ?int
    {
        if (! $kode) {
            return null;
        }

        return Akun::where('kode_akun', $kode)->value('id');
    }

    /** Resolusi id pengurus dari id user (jurnals.pengurus_id mengacu ke pengurus). */
    protected function pengurusIdDariUser($userId): ?int
    {
        if (! $userId) {
            return null;
        }

        return Pengurus::where('user_id', $userId)->value('id');
    }

    /**
     * Tentukan KODE akun simpanan untuk sebuah jenis simpanan.
     * Urutan: override per kode_jenis → kata kunci nama → tipe_simpanan → default.
     */
    protected function kodeAkunSimpanan($jenis): ?string
    {
        if (! $jenis) {
            return config('akuntansi.akun.simpanan_default');
        }

        // 1) Override eksplisit per kode_jenis.
        $perKode = (array) config('akuntansi.akun.simpanan_per_kode', []);
        if (! empty($jenis->kode_jenis) && isset($perKode[$jenis->kode_jenis])) {
            return $perKode[$jenis->kode_jenis];
        }

        // 2) Heuristik kata kunci pada nama (mis. Tabungan Qurban).
        $nama = strtolower((string) $jenis->nama_simpanan);
        foreach ((array) config('akuntansi.akun.simpanan_per_nama', []) as $kata => $kode) {
            if ($kode && $kata !== '' && str_contains($nama, strtolower($kata))) {
                return $kode;
            }
        }

        // 3) Berdasarkan tipe_simpanan, lalu default.
        $tipe = $jenis->tipe_simpanan;

        return config("akuntansi.akun.simpanan.$tipe")
            ?? config('akuntansi.akun.simpanan_default');
    }

    /** Akun piutang sesuai akad/tipe pembiayaan. */
    protected function akunPiutang(?string $tipe): ?int
    {
        $kode = config("akuntansi.akun.piutang.$tipe")
            ?? config('akuntansi.akun.piutang_default');

        return $this->akunId($kode);
    }

    /** Akun pendapatan margin/bagi hasil sesuai akad. Null untuk qardh. */
    protected function akunPendapatan(?string $tipe): ?int
    {
        // Bedakan "tidak ada akun" (qardh) vs "tipe tak dikenal" (pakai default).
        $map = (array) config('akuntansi.akun.pendapatan', []);
        $kode = array_key_exists($tipe, $map)
            ? $map[$tipe]
            : config('akuntansi.akun.pendapatan_default');

        return $this->akunId($kode);
    }

    /** Cegah dobel posting untuk sumber yang sama. */
    protected function sudahDiposting(string $tipe, $id): bool
    {
        return Jurnal::where('sumber_tipe', $tipe)
            ->where('sumber_id', $id)
            ->exists();
    }

    /** Buat satu baris jurnal (kode otomatis). */
    protected function buatJurnal(array $data): void
    {
        Jurnal::create(array_merge([
            'kode_jurnal' => Jurnal::generateKodeJurnal(),
        ], $data));
    }

    /**
     * Setoran/penarikan simpanan.
     * Setor : Debit Kas, Kredit Simpanan (ekuitas anggota).
     * Tarik : Debit Simpanan, Kredit Kas.
     */
    public function postSimpanan(TransaksiSimpanan $trx): void
    {
        try {
            if (! $this->aktif() || $this->sudahDiposting('simpanan', $trx->id)) {
                return;
            }

            $jumlah = (float) $trx->jumlah;
            if ($jumlah <= 0) {
                return;
            }

            $kodeSimpanan = $this->kodeAkunSimpanan($trx->jenisSimpanan);

            $kasId = $this->akunId(config('akuntansi.akun.kas'));
            $simpananId = $this->akunId($kodeSimpanan);

            if (! $kasId || ! $simpananId) {
                Log::warning("Posting simpanan #{$trx->id} dilewati: akun kas/simpanan ({$kodeSimpanan}) belum ada.");

                return;
            }

            if ($trx->jenis_transaksi === 'setor') {
                $debit = $kasId;
                $kredit = $simpananId;
                $ket = "Setoran simpanan {$trx->kode_transaksi}";
            } else {
                $debit = $simpananId;
                $kredit = $kasId;
                $ket = "Penarikan simpanan {$trx->kode_transaksi}";
            }

            $this->buatJurnal([
                'tanggal' => $trx->tanggal_transaksi ?? now(),
                'akun_debit_id' => $debit,
                'akun_kredit_id' => $kredit,
                'jumlah' => $jumlah,
                'keterangan' => $ket,
                'bukti' => $trx->kode_transaksi,
                'pengurus_id' => $trx->pengurus_id,
                'sumber_tipe' => 'simpanan',
                'sumber_id' => $trx->id,
            ]);
        } catch (\Throwable $e) {
            Log::error('Gagal posting jurnal simpanan: '.$e->getMessage());
        }
    }

    /**
     * Pencairan pembiayaan: Debit Piutang, Kredit Kas.
     */
    public function postPencairan(PengajuanPembiayaan $p): void
    {
        try {
            if (! $this->aktif() || $this->sudahDiposting('pembiayaan_cair', $p->id)) {
                return;
            }

            $jumlah = (float) ($p->jumlah_cair ?: $p->jumlah_pengajuan);
            if ($jumlah <= 0) {
                return;
            }

            $tipe = optional($p->jenisPembiayaan)->tipe_pembiayaan;
            $piutangId = $this->akunPiutang($tipe);
            $kasId = $this->akunId(config('akuntansi.akun.kas'));

            if (! $piutangId || ! $kasId) {
                Log::warning("Posting pencairan #{$p->id} dilewati: akun piutang/kas belum ada.");

                return;
            }

            $this->buatJurnal([
                'tanggal' => $p->tanggal_cair ?? now(),
                'akun_debit_id' => $piutangId,
                'akun_kredit_id' => $kasId,
                'jumlah' => $jumlah,
                'keterangan' => "Pencairan pembiayaan {$p->kode_pengajuan}",
                'bukti' => $p->kode_pengajuan,
                'pengurus_id' => $this->pengurusIdDariUser($p->pencair_id),
                'sumber_tipe' => 'pembiayaan_cair',
                'sumber_id' => $p->id,
            ]);
        } catch (\Throwable $e) {
            Log::error('Gagal posting jurnal pencairan: '.$e->getMessage());
        }
    }

    /**
     * Jurnal pembayaran sebuah angsuran. Berbasis tabel angsurans (sumber
     * kebenaran), bukan record Transaksi — karena sebagian pembayaran tidak
     * membuat Transaksi. Bersifat self-reconciling: jurnal lama untuk angsuran
     * ini dihapus lalu dibuat ulang sesuai jumlah terbayar terkini, sehingga
     * idempoten sekaligus menangani pembayaran bertahap (partial).
     *
     * Jumlah terbayar dipecah proporsional menjadi pokok & margin:
     *   - Pokok : Debit Kas, Kredit Piutang.
     *   - Margin: Debit Kas, Kredit Pendapatan Margin (mengikuti akad).
     *
     * @param  float|null  $jumlahBayar  Bila null, dihitung dari jumlah_dibayar angsuran.
     * @param  int|null  $userId  ID user yang mencatat pembayaran.
     */
    public function postAngsuran(Angsuran $a, ?float $jumlahBayar = null, $userId = null, $tanggal = null): void
    {
        try {
            if (! $this->aktif()) {
                return;
            }

            // Tentukan jumlah terbayar (dengan fallback data migrasi lama).
            $amount = $jumlahBayar;
            if ($amount === null) {
                $amount = (float) $a->jumlah_dibayar;
                if ($amount <= 0 && in_array($a->status, ['terbayar', 'lunas_lebih_cepat'])) {
                    $amount = (float) $a->jumlah_angsuran;
                }
            }

            // Hapus jurnal angsuran ini sebelumnya (reconcile).
            Jurnal::where('sumber_tipe', 'angsuran')->where('sumber_id', $a->id)->forceDelete();

            if ($amount <= 0) {
                return;
            }

            $tipe = optional(optional($a->pengajuanPembiayaan)->jenisPembiayaan)->tipe_pembiayaan;
            $kasId = $this->akunId(config('akuntansi.akun.kas'));
            $piutangId = $this->akunPiutang($tipe);
            $marginId = $this->akunPendapatan($tipe);

            if (! $kasId || ! $piutangId) {
                Log::warning("Posting angsuran #{$a->id} dilewati: akun kas/piutang belum ada.");

                return;
            }

            $pokok = (float) $a->jumlah_pokok;
            $margin = (float) $a->jumlah_margin;
            $totalAngsuran = $pokok + $margin;

            if ($totalAngsuran <= 0) {
                $bagianPokok = $amount;
                $bagianMargin = 0.0;
            } else {
                $bagianPokok = round($amount * ($pokok / $totalAngsuran), 2);
                $bagianMargin = round($amount - $bagianPokok, 2);
            }

            $tgl = $tanggal ?? $a->tanggal_bayar ?? now();
            $pengurusId = $this->pengurusIdDariUser($userId);

            if ($bagianPokok > 0) {
                $this->buatJurnal([
                    'tanggal' => $tgl,
                    'akun_debit_id' => $kasId,
                    'akun_kredit_id' => $piutangId,
                    'jumlah' => $bagianPokok,
                    'keterangan' => "Angsuran ke-{$a->angsuran_ke} (pokok) {$a->kode_angsuran}",
                    'bukti' => $a->kode_angsuran,
                    'pengurus_id' => $pengurusId,
                    'sumber_tipe' => 'angsuran',
                    'sumber_id' => $a->id,
                ]);
            }

            if ($bagianMargin > 0 && $marginId) {
                $this->buatJurnal([
                    'tanggal' => $tgl,
                    'akun_debit_id' => $kasId,
                    'akun_kredit_id' => $marginId,
                    'jumlah' => $bagianMargin,
                    'keterangan' => "Angsuran ke-{$a->angsuran_ke} (margin) {$a->kode_angsuran}",
                    'bukti' => $a->kode_angsuran,
                    'pengurus_id' => $pengurusId,
                    'sumber_tipe' => 'angsuran',
                    'sumber_id' => $a->id,
                ]);
            }
        } catch (\Throwable $e) {
            Log::error('Gagal posting jurnal angsuran: '.$e->getMessage());
        }
    }

    /**
     * Backfill: jurnal-kan transaksi LAMA yang belum punya jurnal.
     * Idempoten — aman dijalankan berkali-kali karena tiap method posting
     * dilindungi guard sumber_tipe + sumber_id.
     *
     * @return array{simpanan_baru:int,pencairan_baru:int,angsuran_baru:int,angsuran_dilewati:int,pesan:array}
     */
    public function backfillSemua(): array
    {
        $hasil = [
            'simpanan_baru' => 0,
            'pencairan_baru' => 0,
            'angsuran_baru' => 0,
            'angsuran_dilewati' => 0,
            'pesan' => [],
        ];

        // 1) Simpanan terverifikasi.
        TransaksiSimpanan::where('status', 'verified')->orderBy('id')
            ->chunkById(300, function ($rows) use (&$hasil) {
                foreach ($rows as $trx) {
                    if ($this->sudahDiposting('simpanan', $trx->id)) {
                        continue;
                    }
                    $this->postSimpanan($trx);
                    if ($this->sudahDiposting('simpanan', $trx->id)) {
                        $hasil['simpanan_baru']++;
                    }
                }
            });

        // 2) Pencairan pembiayaan (status cair/lunas).
        PengajuanPembiayaan::whereIn('status', ['cair', 'lunas'])->orderBy('id')
            ->chunkById(300, function ($rows) use (&$hasil) {
                foreach ($rows as $p) {
                    if ($this->sudahDiposting('pembiayaan_cair', $p->id)) {
                        continue;
                    }
                    $this->postPencairan($p);
                    if ($this->sudahDiposting('pembiayaan_cair', $p->id)) {
                        $hasil['pencairan_baru']++;
                    }
                }
            });

        // 3) Angsuran terbayar — berbasis tabel angsurans (sumber kebenaran).
        //    postAngsuran self-reconciling, jadi otomatis idempoten & lengkap
        //    (termasuk pembayaran yang tidak membuat record Transaksi).
        Angsuran::whereNotNull('tanggal_bayar')
            ->where(function ($q) {
                $q->where('jumlah_dibayar', '>', 0)
                    ->orWhereIn('status', ['terbayar', 'lunas_lebih_cepat']);
            })
            ->orderBy('id')
            ->chunkById(300, function ($rows) use (&$hasil) {
                foreach ($rows as $a) {
                    $this->postAngsuran($a);
                    if ($this->sudahDiposting('angsuran', $a->id)) {
                        $hasil['angsuran_baru']++;
                    }
                }
            });

        return $hasil;
    }
}
