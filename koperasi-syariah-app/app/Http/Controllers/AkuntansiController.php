<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Akun;
use App\Models\Jurnal;
use App\Models\Pengurus;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class AkuntansiController extends Controller
{
    /* =====================================================================
     |  BAGAN AKUN (Chart of Account)
     ===================================================================== */

    /**
     * Daftar akun (bagan akun).
     */
    public function akunIndex(Request $request)
    {
        $query = Akun::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('kode_akun', 'like', "%{$search}%")
                  ->orWhere('nama_akun', 'like', "%{$search}%");
            });
        }

        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        if ($request->filled('status')) {
            $query->where('is_active', $request->status === 'aktif');
        }

        $akuns = $query->orderBy('kode_akun')->get();

        return view('pengurus.akuntansi.akun.index', compact('akuns'));
    }

    /**
     * Form tambah akun.
     */
    public function akunCreate()
    {
        $indukList = Akun::where('is_induk', true)->orderBy('kode_akun')->get();

        return view('pengurus.akuntansi.akun.create', compact('indukList'));
    }

    /**
     * Simpan akun baru.
     */
    public function akunStore(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'kode_akun' => 'required|string|max:20|unique:akuns,kode_akun',
            'nama_akun' => 'required|string|max:150',
            'kategori' => 'required|in:aset,liabilitas,ekuitas,pendapatan,beban',
            'tipe_normal' => 'required|in:debit,kredit',
            'parent_kode' => 'nullable|string|max:20',
            'sub_kategori' => 'nullable|string|max:150',
            'saldo_awal' => 'nullable|numeric',
            'keterangan' => 'nullable|string|max:500',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        Akun::create([
            'kode_akun' => $request->kode_akun,
            'nama_akun' => $request->nama_akun,
            'kategori' => $request->kategori,
            'tipe_normal' => $request->tipe_normal,
            'parent_kode' => $request->parent_kode,
            'sub_kategori' => $request->sub_kategori,
            'is_induk' => false,
            'saldo_awal' => $request->saldo_awal ?? 0,
            'is_active' => true,
            'keterangan' => $request->keterangan,
        ]);

        return redirect()->route('pengurus.akuntansi.akun.index')
            ->with('success', 'Akun baru berhasil ditambahkan.');
    }

    /**
     * Form edit akun.
     */
    public function akunEdit($id)
    {
        $akun = Akun::findOrFail($id);
        $indukList = Akun::where('is_induk', true)->orderBy('kode_akun')->get();

        return view('pengurus.akuntansi.akun.edit', compact('akun', 'indukList'));
    }

    /**
     * Update akun.
     */
    public function akunUpdate(Request $request, $id)
    {
        $akun = Akun::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'kode_akun' => 'required|string|max:20|unique:akuns,kode_akun,' . $akun->id,
            'nama_akun' => 'required|string|max:150',
            'kategori' => 'required|in:aset,liabilitas,ekuitas,pendapatan,beban',
            'tipe_normal' => 'required|in:debit,kredit',
            'parent_kode' => 'nullable|string|max:20',
            'sub_kategori' => 'nullable|string|max:150',
            'saldo_awal' => 'nullable|numeric',
            'keterangan' => 'nullable|string|max:500',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $akun->update([
            'kode_akun' => $request->kode_akun,
            'nama_akun' => $request->nama_akun,
            'kategori' => $request->kategori,
            'tipe_normal' => $request->tipe_normal,
            'parent_kode' => $request->parent_kode,
            'sub_kategori' => $request->sub_kategori,
            'saldo_awal' => $request->saldo_awal ?? 0,
            'keterangan' => $request->keterangan,
        ]);

        return redirect()->route('pengurus.akuntansi.akun.index')
            ->with('success', 'Akun berhasil diperbarui.');
    }

    /**
     * Aktif / non-aktifkan akun.
     */
    public function akunToggle($id)
    {
        $akun = Akun::findOrFail($id);
        $akun->update(['is_active' => ! $akun->is_active]);

        $status = $akun->is_active ? 'diaktifkan' : 'dinonaktifkan';

        return back()->with('success', "Akun {$akun->kode_akun} - {$akun->nama_akun} berhasil {$status}.");
    }

    /**
     * Hapus akun (hanya bila belum dipakai di jurnal).
     */
    public function akunDestroy($id)
    {
        $akun = Akun::findOrFail($id);

        $dipakai = Jurnal::where('akun_debit_id', $akun->id)
            ->orWhere('akun_kredit_id', $akun->id)
            ->exists();

        if ($dipakai) {
            return back()->with('error', 'Akun tidak dapat dihapus karena sudah digunakan pada transaksi. Nonaktifkan saja akun ini.');
        }

        $akun->delete();

        return back()->with('success', 'Akun berhasil dihapus.');
    }

    /* =====================================================================
     |  JURNAL (Transaksi debit/kredit)
     ===================================================================== */

    /**
     * Daftar transaksi jurnal.
     */
    public function jurnalIndex(Request $request)
    {
        $tanggalDari = $request->get('tanggal_dari', now()->startOfMonth()->format('Y-m-d'));
        $tanggalSampai = $request->get('tanggal_sampai', now()->endOfMonth()->format('Y-m-d'));

        $query = Jurnal::with(['akunDebit', 'akunKredit', 'pengurus'])
            ->whereDate('tanggal', '>=', $tanggalDari)
            ->whereDate('tanggal', '<=', $tanggalSampai)
            ->orderBy('tanggal', 'desc')
            ->orderBy('id', 'desc');

        if ($request->filled('akun_id')) {
            $akunId = $request->akun_id;
            $query->where(function ($q) use ($akunId) {
                $q->where('akun_debit_id', $akunId)
                  ->orWhere('akun_kredit_id', $akunId);
            });
        }

        $jurnals = $query->paginate(15)->appends($request->query());

        $totalJurnal = (clone $query)->count();
        $totalNilai = Jurnal::whereDate('tanggal', '>=', $tanggalDari)
            ->whereDate('tanggal', '<=', $tanggalSampai)
            ->sum('jumlah');

        $akunList = Akun::transaksional()->orderBy('kode_akun')->get();

        return view('pengurus.akuntansi.jurnal.index', compact(
            'jurnals',
            'akunList',
            'tanggalDari',
            'tanggalSampai',
            'totalJurnal',
            'totalNilai'
        ));
    }

    /**
     * Form input jurnal.
     */
    public function jurnalCreate()
    {
        $akunList = Akun::transaksional()->aktif()->orderBy('kode_akun')->get();

        return view('pengurus.akuntansi.jurnal.create', compact('akunList'));
    }

    /**
     * Simpan jurnal (1 akun debit + 1 akun kredit).
     */
    public function jurnalStore(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'tanggal' => 'required|date|before_or_equal:today',
            'akun_debit_id' => 'required|exists:akuns,id|different:akun_kredit_id',
            'akun_kredit_id' => 'required|exists:akuns,id',
            'jumlah' => 'required|numeric|min:1',
            'keterangan' => 'nullable|string|max:500',
            'bukti' => 'nullable|file|mimes:jpeg,png,jpg,pdf|max:1024',
        ], [
            'akun_debit_id.different' => 'Akun debit dan kredit tidak boleh sama.',
            'bukti.max' => 'Ukuran file bukti maksimal 1MB.',
            'bukti.mimes' => 'Format file harus PNG, JPG, JPEG, atau PDF.',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        try {
            DB::beginTransaction();

            $pengurusId = Auth::user()->role == 'admin'
                ? Pengurus::first()?->id
                : Pengurus::where('user_id', Auth::id())->first()?->id;

            $kodeJurnal = Jurnal::generateKodeJurnal();

            $buktiPath = null;
            if ($request->hasFile('bukti')) {
                $file = $request->file('bukti');
                $filename = time() . '_' . $kodeJurnal . '.' . $file->getClientOriginalExtension();
                $file->storeAs('jurnal/bukti', $filename, 'public');
                $buktiPath = 'jurnal/bukti/' . $filename;
            }

            Jurnal::create([
                'kode_jurnal' => $kodeJurnal,
                'tanggal' => $request->tanggal,
                'akun_debit_id' => $request->akun_debit_id,
                'akun_kredit_id' => $request->akun_kredit_id,
                'jumlah' => $request->jumlah,
                'keterangan' => $request->keterangan,
                'bukti' => $buktiPath,
                'pengurus_id' => $pengurusId,
            ]);

            DB::commit();

            return redirect()->route('pengurus.akuntansi.jurnal.index')
                ->with('success', "Jurnal {$kodeJurnal} berhasil disimpan.");
        } catch (\Exception $e) {
            DB::rollBack();

            return back()->with('error', 'Gagal menyimpan jurnal: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Detail jurnal.
     */
    public function jurnalShow($id)
    {
        $jurnal = Jurnal::with(['akunDebit', 'akunKredit', 'pengurus'])->findOrFail($id);

        return view('pengurus.akuntansi.jurnal.show', compact('jurnal'));
    }

    /**
     * Hapus jurnal.
     */
    public function jurnalDestroy($id)
    {
        $jurnal = Jurnal::findOrFail($id);
        $kode = $jurnal->kode_jurnal;
        $jurnal->delete();

        return back()->with('success', "Jurnal {$kode} berhasil dihapus.");
    }

    /* =====================================================================
     |  BUKU BESAR
     ===================================================================== */

    /**
     * Buku besar per akun (mutasi debit/kredit & saldo berjalan).
     */
    public function bukuBesar(Request $request)
    {
        $akunList = Akun::transaksional()->orderBy('kode_akun')->get();

        $tanggalDari = $request->get('tanggal_dari', now()->startOfMonth()->format('Y-m-d'));
        $tanggalSampai = $request->get('tanggal_sampai', now()->endOfMonth()->format('Y-m-d'));
        $akun = null;
        $mutasi = collect();
        $saldoAwalPeriode = 0;

        if ($request->filled('akun_id')) {
            $akun = Akun::find($request->akun_id);

            if ($akun) {
                // Saldo sampai sehari sebelum periode = saldo awal periode
                $sebelum = \Carbon\Carbon::parse($tanggalDari)->subDay()->format('Y-m-d');
                $saldoAwalPeriode = $akun->saldo($sebelum);

                $mutasi = Jurnal::with(['akunDebit', 'akunKredit'])
                    ->where(function ($q) use ($akun) {
                        $q->where('akun_debit_id', $akun->id)
                          ->orWhere('akun_kredit_id', $akun->id);
                    })
                    ->whereDate('tanggal', '>=', $tanggalDari)
                    ->whereDate('tanggal', '<=', $tanggalSampai)
                    ->orderBy('tanggal')
                    ->orderBy('id')
                    ->get();
            }
        }

        return view('pengurus.akuntansi.buku_besar', compact(
            'akunList',
            'akun',
            'mutasi',
            'saldoAwalPeriode',
            'tanggalDari',
            'tanggalSampai'
        ));
    }
}
