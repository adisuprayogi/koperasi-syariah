<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Jurnal extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'jurnals';

    protected $fillable = [
        'kode_jurnal',
        'tanggal',
        'akun_debit_id',
        'akun_kredit_id',
        'jumlah',
        'keterangan',
        'bukti',
        'pengurus_id',
        'sumber_tipe',
        'sumber_id',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'jumlah' => 'decimal:2',
    ];

    /**
     * Akun sisi debit.
     */
    public function akunDebit()
    {
        return $this->belongsTo(Akun::class, 'akun_debit_id');
    }

    /**
     * Akun sisi kredit.
     */
    public function akunKredit()
    {
        return $this->belongsTo(Akun::class, 'akun_kredit_id');
    }

    /**
     * Pengurus yang menginput.
     */
    public function pengurus()
    {
        return $this->belongsTo(Pengurus::class);
    }

    /**
     * Jumlah terformat rupiah.
     */
    public function getJumlahFormattedAttribute()
    {
        return 'Rp ' . number_format($this->jumlah, 0, ',', '.');
    }

    /**
     * Generate kode jurnal otomatis (JU = Jurnal Umum).
     */
    public static function generateKodeJurnal()
    {
        $date = date('ymd');
        $last = self::withTrashed()
            ->whereDate('created_at', today())
            ->orderBy('id', 'desc')
            ->first();

        $sequence = $last ? ((int) substr($last->kode_jurnal, -4)) + 1 : 1;

        return 'JU' . $date . str_pad($sequence, 4, '0', STR_PAD_LEFT);
    }
}
