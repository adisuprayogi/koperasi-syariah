@extends('layouts.app')

@section('title', 'Buku Besar')

@section('content')
<div class="max-w-6xl mx-auto">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6 gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-bold text-gray-900">Buku Besar</h1>
            <p class="text-gray-600 mt-1">Mutasi dan saldo berjalan per akun</p>
        </div>
        <a href="{{ route('pengurus.akuntansi.jurnal.index') }}"
           class="px-4 py-2 bg-white border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors text-sm">
            <i class="fas fa-book mr-2"></i>Jurnal
        </a>
    </div>

    <!-- Filter -->
    <div class="bg-white rounded-lg shadow p-4 mb-6">
        <form method="GET" action="{{ route('pengurus.akuntansi.buku-besar') }}"
              class="grid grid-cols-1 sm:grid-cols-4 gap-3">
            <div class="sm:col-span-2">
                <label class="block text-xs text-gray-500 mb-1">Akun</label>
                <select name="akun_id" required class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary-500">
                    <option value="">- Pilih Akun -</option>
                    @foreach($akunList as $a)
                        <option value="{{ $a->id }}" {{ optional($akun)->id == $a->id ? 'selected' : '' }}>
                            {{ $a->kode_akun }} - {{ $a->nama_akun }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs text-gray-500 mb-1">Dari Tanggal</label>
                <input type="date" name="tanggal_dari" value="{{ $tanggalDari }}"
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary-500">
            </div>
            <div>
                <label class="block text-xs text-gray-500 mb-1">Sampai Tanggal</label>
                <input type="date" name="tanggal_sampai" value="{{ $tanggalSampai }}"
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary-500">
            </div>
            <div class="sm:col-span-4">
                <button type="submit" class="px-6 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 text-sm">
                    <i class="fas fa-search mr-1"></i>Tampilkan
                </button>
            </div>
        </form>
    </div>

    @if($akun)
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="p-4 border-b bg-gray-50">
                <h2 class="font-semibold text-gray-900">{{ $akun->kode_akun }} - {{ $akun->nama_akun }}</h2>
                <p class="text-sm text-gray-500">Saldo normal: {{ ucfirst($akun->tipe_normal) }}</p>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tanggal</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Keterangan</th>
                            <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Debit</th>
                            <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Kredit</th>
                            <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Saldo</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @php $saldo = $saldoAwalPeriode; @endphp
                        <tr class="bg-gray-50">
                            <td class="px-4 py-2 text-sm text-gray-500" colspan="4">Saldo Awal Periode</td>
                            <td class="px-4 py-2 text-sm text-right font-medium text-gray-900">{{ number_format($saldo, 0, ',', '.') }}</td>
                        </tr>
                        @forelse($mutasi as $m)
                            @php
                                $isDebit = $m->akun_debit_id == $akun->id;
                                $debit = $isDebit ? $m->jumlah : 0;
                                $kredit = $isDebit ? 0 : $m->jumlah;
                                if ($akun->tipe_normal === 'debit') {
                                    $saldo += $debit - $kredit;
                                } else {
                                    $saldo += $kredit - $debit;
                                }
                            @endphp
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-2 text-sm text-gray-700 whitespace-nowrap">{{ $m->tanggal->format('d/m/Y') }}</td>
                                <td class="px-4 py-2 text-sm text-gray-600">
                                    {{ $m->keterangan }}
                                    <span class="text-xs text-gray-400">({{ $m->kode_jurnal }})</span>
                                </td>
                                <td class="px-4 py-2 text-sm text-right text-gray-900">{{ $debit ? number_format($debit, 0, ',', '.') : '-' }}</td>
                                <td class="px-4 py-2 text-sm text-right text-gray-900">{{ $kredit ? number_format($kredit, 0, ',', '.') : '-' }}</td>
                                <td class="px-4 py-2 text-sm text-right font-medium text-gray-900">{{ number_format($saldo, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-6 text-center text-gray-500">Tidak ada mutasi pada periode ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @else
        <div class="bg-white rounded-lg shadow p-8 text-center text-gray-500">
            Pilih akun terlebih dahulu untuk melihat buku besar.
        </div>
    @endif
</div>
@endsection
