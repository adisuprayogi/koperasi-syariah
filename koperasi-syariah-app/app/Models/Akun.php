<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Akun extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'akuns';

    protected $fillable = [
        'kode_akun',
        'nama_akun',
        'kategori',
        'tipe_normal',
        'parent_kode',
        'sub_kategori',
        'is_induk',
        'saldo_awal',
        'is_active',
        'keterangan',
    ];

    protected $casts = [
        'saldo_awal' => 'decimal:2',
        'is_induk' => 'boolean',
        'is_active' => 'boolean',
    ];

    /**
     * Label kategori untuk tampilan.
     */
    const KATEGORI_LABEL = [
        'aset' => 'Aset',
        'liabilitas' => 'Liabilitas',
        'ekuitas' => 'Ekuitas',
        'pendapatan' => 'Pendapatan',
        'beban' => 'Beban',
    ];

    /**
     * Jurnal di mana akun ini berada di sisi debit.
     */
    public function jurnalDebit()
    {
        return $this->hasMany(Jurnal::class, 'akun_debit_id');
    }

    /**
     * Jurnal di mana akun ini berada di sisi kredit.
     */
    public function jurnalKredit()
    {
        return $this->hasMany(Jurnal::class, 'akun_kredit_id');
    }

    /**
     * Scope akun aktif.
     */
    public function scopeAktif($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope akun yang bisa dipakai transaksi (bukan baris induk/grup).
     */
    public function scopeTransaksional($query)
    {
        return $query->where('is_induk', false);
    }

    /**
     * Tentukan kategori berdasarkan digit pertama kode akun.
     */
    public static function kategoriDariKode($kode)
    {
        $map = [
            '1' => 'aset',
            '2' => 'liabilitas',
            '3' => 'ekuitas',
            '4' => 'pendapatan',
            '5' => 'beban',
        ];

        return $map[substr((string) $kode, 0, 1)] ?? 'aset';
    }

    /**
     * Saldo normal default untuk sebuah kategori.
     */
    public static function tipeNormalDariKategori($kategori)
    {
        return in_array($kategori, ['aset', 'beban']) ? 'debit' : 'kredit';
    }

    /**
     * Label kategori.
     */
    public function getKategoriLabelAttribute()
    {
        return self::KATEGORI_LABEL[$this->kategori] ?? ucfirst($this->kategori);
    }

    /**
     * Hitung mutasi debit akun ini (opsional sampai tanggal tertentu).
     */
    public function mutasiDebit($sampaiTanggal = null, $dariTanggal = null)
    {
        $query = $this->jurnalDebit();
        if ($dariTanggal) {
            $query->whereDate('tanggal', '>=', $dariTanggal);
        }
        if ($sampaiTanggal) {
            $query->whereDate('tanggal', '<=', $sampaiTanggal);
        }

        return (float) $query->sum('jumlah');
    }

    /**
     * Hitung mutasi kredit akun ini (opsional sampai tanggal tertentu).
     */
    public function mutasiKredit($sampaiTanggal = null, $dariTanggal = null)
    {
        $query = $this->jurnalKredit();
        if ($dariTanggal) {
            $query->whereDate('tanggal', '>=', $dariTanggal);
        }
        if ($sampaiTanggal) {
            $query->whereDate('tanggal', '<=', $sampaiTanggal);
        }

        return (float) $query->sum('jumlah');
    }

    /**
     * Saldo akun = saldo awal + mutasi, disesuaikan sisi normal.
     * Untuk akun neraca (aset/liabilitas/ekuitas) gunakan saldo kumulatif sampai tanggal.
     *
     * @param  string|null  $sampaiTanggal
     * @param  bool  $termasukSaldoAwal
     * @return float
     */
    public function saldo($sampaiTanggal = null, $termasukSaldoAwal = true)
    {
        $debit = $this->mutasiDebit($sampaiTanggal);
        $kredit = $this->mutasiKredit($sampaiTanggal);
        $awal = $termasukSaldoAwal ? (float) $this->saldo_awal : 0;

        if ($this->tipe_normal === 'debit') {
            return $awal + $debit - $kredit;
        }

        return $awal + $kredit - $debit;
    }

    /**
     * Saldo mutasi pada satu periode (untuk laba rugi).
     */
    public function saldoPeriode($dariTanggal, $sampaiTanggal)
    {
        $debit = $this->mutasiDebit($sampaiTanggal, $dariTanggal);
        $kredit = $this->mutasiKredit($sampaiTanggal, $dariTanggal);

        if ($this->tipe_normal === 'debit') {
            return $debit - $kredit;
        }

        return $kredit - $debit;
    }
}
