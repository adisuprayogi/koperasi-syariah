@extends('layouts.app')

@section('title', 'Jurnal Umum')

@section('content')
<div class="max-w-7xl mx-auto">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6 gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-bold text-gray-900">Jurnal Umum</h1>
            <p class="text-gray-600 mt-1">Daftar transaksi akuntansi (debit & kredit)</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('pengurus.akuntansi.akun.index') }}"
               class="px-4 py-2 bg-white border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors text-sm">
                <i class="fas fa-list mr-2"></i>Bagan Akun
            </a>
            <a href="{{ route('pengurus.akuntansi.buku-besar') }}"
               class="px-4 py-2 bg-white border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors text-sm">
                <i class="fas fa-book-open mr-2"></i>Buku Besar
            </a>
            <a href="{{ route('pengurus.akuntansi.jurnal.create') }}"
               class="px-4 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition-colors text-sm">
                <i class="fas fa-plus mr-2"></i>Input Jurnal
            </a>
        </div>
    </div>

    <!-- Summary -->
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6">
        <div class="bg-white rounded-lg shadow p-4">
            <p class="text-sm text-gray-500">Jumlah Transaksi (periode)</p>
            <p class="text-2xl font-bold text-gray-900">{{ number_format($totalJurnal, 0, ',', '.') }}</p>
        </div>
        <div class="bg-white rounded-lg shadow p-4">
            <p class="text-sm text-gray-500">Total Nilai Transaksi (periode)</p>
            <p class="text-2xl font-bold text-primary-600">Rp {{ number_format($totalNilai, 0, ',', '.') }}</p>
        </div>
    </div>

    <!-- Filter -->
    <div class="bg-white rounded-lg shadow p-4 mb-6">
        <form method="GET" action="{{ route('pengurus.akuntansi.jurnal.index') }}"
              class="grid grid-cols-1 sm:grid-cols-4 gap-3">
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
            <div>
                <label class="block text-xs text-gray-500 mb-1">Akun</label>
                <select name="akun_id" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary-500">
                    <option value="">Semua Akun</option>
                    @foreach($akunList as $akun)
                        <option value="{{ $akun->id }}" {{ request('akun_id') == $akun->id ? 'selected' : '' }}>
                            {{ $akun->kode_akun }} - {{ $akun->nama_akun }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-end gap-2">
                <button type="submit" class="flex-1 px-4 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 text-sm">
                    <i class="fas fa-filter mr-1"></i>Filter
                </button>
                <a href="{{ route('pengurus.akuntansi.jurnal.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 text-sm">Reset</a>
            </div>
        </form>
    </div>

    <!-- Tabel -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tanggal</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Kode</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Akun Debit</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Akun Kredit</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Jumlah</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Keterangan</th>
                        <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($jurnals as $j)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-2 text-sm text-gray-700 whitespace-nowrap">{{ $j->tanggal->format('d/m/Y') }}</td>
                            <td class="px-4 py-2 text-sm text-gray-500 whitespace-nowrap">{{ $j->kode_jurnal }}</td>
                            <td class="px-4 py-2 text-sm text-gray-900">
                                <span class="text-blue-700">{{ $j->akunDebit->kode_akun ?? '-' }}</span>
                                {{ $j->akunDebit->nama_akun ?? '' }}
                            </td>
                            <td class="px-4 py-2 text-sm text-gray-900">
                                <span class="text-purple-700">{{ $j->akunKredit->kode_akun ?? '-' }}</span>
                                {{ $j->akunKredit->nama_akun ?? '' }}
                            </td>
                            <td class="px-4 py-2 text-sm text-right font-medium text-gray-900 whitespace-nowrap">
                                {{ number_format($j->jumlah, 0, ',', '.') }}
                            </td>
                            <td class="px-4 py-2 text-sm text-gray-600">{{ $j->keterangan }}</td>
                            <td class="px-4 py-2 text-center whitespace-nowrap">
                                <a href="{{ route('pengurus.akuntansi.jurnal.show', $j->id) }}" class="text-gray-600 hover:text-gray-900 mx-1" title="Detail">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <form action="{{ route('pengurus.akuntansi.jurnal.destroy', $j->id) }}" method="POST" class="inline"
                                      onsubmit="return confirm('Hapus jurnal ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-800 mx-1" title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-8 text-center text-gray-500">Belum ada transaksi jurnal pada periode ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($jurnals->hasPages())
            <div class="px-4 py-3 border-t">
                {{ $jurnals->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
