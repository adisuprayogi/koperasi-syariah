@extends('layouts.app')

@section('title', 'Laporan Neraca')

@section('content')
<div class="max-w-5xl mx-auto">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Laporan Neraca</h1>
        <p class="text-gray-600 mt-2">Posisi keuangan koperasi berdasarkan jurnal akuntansi</p>
    </div>

    <!-- Filter Form -->
    <div class="bg-white rounded-lg shadow p-6 mb-6">
        <form method="GET" action="{{ route('pengurus.laporan.neraca') }}">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div>
                    <label for="tanggal" class="block text-sm font-medium text-gray-700 mb-2">Per Tanggal</label>
                    <input type="date" name="tanggal" id="tanggal" value="{{ $tanggal }}"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div class="flex items-end">
                    <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                        <i class="fas fa-search mr-2"></i>Tampilkan
                    </button>
                </div>
                <div class="flex items-end">
                    <a href="{{ route('pengurus.laporan.print', 'neraca') }}?{{ http_build_query(request()->query()) }}"
                       target="_blank"
                       class="px-6 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors">
                        <i class="fas fa-print mr-2"></i>Cetak
                    </a>
                </div>
                <div class="flex items-end">
                    <a href="{{ route('pengurus.laporan.export-neraca') }}?{{ http_build_query(request()->query()) }}"
                       class="px-6 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 transition-colors">
                        <i class="fas fa-file-excel mr-2"></i>Excel
                    </a>
                </div>
            </div>
        </form>
    </div>

    <!-- Report Header -->
    <div class="bg-white rounded-lg shadow mb-6 p-6 text-center border-b">
        <h2 class="text-2xl font-bold text-gray-900">NERACA</h2>
        <p class="text-lg text-gray-600 mt-1">Koperasi Syariah</p>
        <p class="text-md text-gray-500">Per Tanggal: {{ \Carbon\Carbon::parse($tanggal)->translatedFormat('d F Y') }}</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- AKTIVA / ASET -->
        <div class="bg-white rounded-lg shadow">
            <div class="p-4 bg-blue-600 text-white rounded-t-lg">
                <h3 class="text-lg font-semibold"><i class="fas fa-wallet mr-2"></i>ASET (AKTIVA)</h3>
            </div>
            <div class="p-4">
                @forelse($aset['groups'] as $group)
                    <p class="font-semibold text-gray-700 mt-3 mb-1">{{ $group['nama'] }}</p>
                    @foreach($group['items'] as $item)
                        <div class="flex justify-between py-1 pl-3 text-sm">
                            <span class="text-gray-600">{{ $item['akun']->kode_akun }} - {{ $item['akun']->nama_akun }}</span>
                            <span class="text-gray-900">{{ number_format($item['nilai'], 0, ',', '.') }}</span>
                        </div>
                    @endforeach
                    <div class="flex justify-between py-1 pl-3 text-sm font-medium border-t mt-1">
                        <span class="text-gray-700">Subtotal {{ $group['nama'] }}</span>
                        <span class="text-gray-900">{{ number_format($group['total'], 0, ',', '.') }}</span>
                    </div>
                @empty
                    <p class="text-sm text-gray-400 py-4 text-center">Belum ada saldo aset.</p>
                @endforelse

                <div class="flex justify-between items-center mt-4 pt-3 border-t-2 border-blue-200">
                    <p class="text-base font-bold text-gray-900">TOTAL ASET</p>
                    <p class="text-base font-bold text-blue-600">{{ number_format($totalAset, 0, ',', '.') }}</p>
                </div>
            </div>
        </div>

        <!-- PASIVA / KEWAJIBAN + EKUITAS -->
        <div class="bg-white rounded-lg shadow">
            <div class="p-4 bg-orange-600 text-white rounded-t-lg">
                <h3 class="text-lg font-semibold"><i class="fas fa-balance-scale mr-2"></i>KEWAJIBAN & EKUITAS (PASIVA)</h3>
            </div>
            <div class="p-4">
                <!-- Liabilitas -->
                <p class="font-bold text-orange-700 mb-1">LIABILITAS</p>
                @forelse($liabilitas['groups'] as $group)
                    <p class="font-semibold text-gray-700 mt-2 mb-1 pl-2">{{ $group['nama'] }}</p>
                    @foreach($group['items'] as $item)
                        <div class="flex justify-between py-1 pl-5 text-sm">
                            <span class="text-gray-600">{{ $item['akun']->kode_akun }} - {{ $item['akun']->nama_akun }}</span>
                            <span class="text-gray-900">{{ number_format($item['nilai'], 0, ',', '.') }}</span>
                        </div>
                    @endforeach
                @empty
                    <p class="text-sm text-gray-400 py-2 pl-3">Belum ada saldo liabilitas.</p>
                @endforelse
                <div class="flex justify-between py-1 text-sm font-medium border-t mt-1">
                    <span class="text-gray-700">Total Liabilitas</span>
                    <span class="text-gray-900">{{ number_format($totalLiabilitas, 0, ',', '.') }}</span>
                </div>

                <!-- Ekuitas -->
                <p class="font-bold text-green-700 mt-4 mb-1">EKUITAS</p>
                @foreach($ekuitas['groups'] as $group)
                    <p class="font-semibold text-gray-700 mt-2 mb-1 pl-2">{{ $group['nama'] }}</p>
                    @foreach($group['items'] as $item)
                        <div class="flex justify-between py-1 pl-5 text-sm">
                            <span class="text-gray-600">{{ $item['akun']->kode_akun }} - {{ $item['akun']->nama_akun }}</span>
                            <span class="text-gray-900">{{ number_format($item['nilai'], 0, ',', '.') }}</span>
                        </div>
                    @endforeach
                @endforeach
                @if(abs($shuTahunLalu ?? 0) >= 0.01)
                <div class="flex justify-between py-1 pl-5 text-sm">
                    <span class="text-gray-600">SHU Tahun Lalu (belum dibagikan)</span>
                    <span class="text-gray-900">{{ number_format($shuTahunLalu, 0, ',', '.') }}</span>
                </div>
                @endif
                <div class="flex justify-between py-1 pl-5 text-sm">
                    <span class="text-gray-600">SHU Tahun Berjalan (laba/rugi periode)</span>
                    <span class="text-gray-900">{{ number_format($shuBerjalan, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between py-1 text-sm font-medium border-t mt-1">
                    <span class="text-gray-700">Total Ekuitas</span>
                    <span class="text-gray-900">{{ number_format($totalEkuitas, 0, ',', '.') }}</span>
                </div>

                <div class="flex justify-between items-center mt-4 pt-3 border-t-2 border-orange-200">
                    <p class="text-base font-bold text-gray-900">TOTAL PASIVA</p>
                    <p class="text-base font-bold text-orange-600">{{ number_format($totalPasiva, 0, ',', '.') }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Balance Verification -->
    <div class="mt-6 p-4 {{ abs($selisih) < 1 ? 'bg-green-50 border-green-200' : 'bg-red-50 border-red-200' }} border rounded-lg text-center">
        @if(abs($selisih) < 1)
            <i class="fas fa-check-circle text-green-500 text-2xl mb-1"></i>
            <p class="text-green-700 font-semibold">NERACA SEIMBANG ✓</p>
        @else
            <i class="fas fa-exclamation-triangle text-red-500 text-2xl mb-1"></i>
            <p class="text-red-700 font-semibold">NERACA TIDAK SEIMBANG</p>
            <p class="text-red-600 text-sm">Selisih: {{ number_format(abs($selisih), 0, ',', '.') }} — periksa saldo awal akun atau jurnal.</p>
        @endif
    </div>
</div>
@endsection
