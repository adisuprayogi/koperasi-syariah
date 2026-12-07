@extends('layouts.app')

@section('title', 'Laporan Laba Rugi')

@section('content')
<div class="max-w-5xl mx-auto">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Laporan Laba Rugi</h1>
        <p class="text-gray-600 mt-2">Pendapatan dan beban berdasarkan jurnal akuntansi</p>
    </div>

    <!-- Filter Form -->
    <div class="bg-white rounded-lg shadow p-6 mb-6">
        <form method="GET" action="{{ route('pengurus.laporan.laba-rugi') }}">
            <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
                <div>
                    <label for="bulan" class="block text-sm font-medium text-gray-700 mb-2">Bulan</label>
                    <select name="bulan" id="bulan" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                        @for($i = 1; $i <= 12; $i++)
                            <option value="{{ $i }}" {{ $bulan == $i ? 'selected' : '' }}>
                                {{ \Carbon\Carbon::createFromDate(null, $i, 1)->translatedFormat('F') }}
                            </option>
                        @endfor
                    </select>
                </div>
                <div>
                    <label for="tahun" class="block text-sm font-medium text-gray-700 mb-2">Tahun</label>
                    <select name="tahun" id="tahun" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                        @for($i = now()->year - 2; $i <= now()->year + 2; $i++)
                            <option value="{{ $i }}" {{ $tahun == $i ? 'selected' : '' }}>{{ $i }}</option>
                        @endfor
                    </select>
                </div>
                <div class="flex items-end">
                    <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors w-full">
                        <i class="fas fa-search mr-2"></i>Tampilkan
                    </button>
                </div>
                <div class="flex items-end">
                    <a href="{{ route('pengurus.laporan.print', 'laba-rugi') }}?{{ http_build_query(request()->query()) }}"
                       target="_blank"
                       class="px-6 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors w-full text-center">
                        <i class="fas fa-print mr-2"></i>Cetak
                    </a>
                </div>
                <div class="flex items-end">
                    <a href="{{ route('pengurus.laporan.export-laba-rugi') }}?{{ http_build_query(request()->query()) }}"
                       class="px-6 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 transition-colors w-full text-center">
                        <i class="fas fa-file-excel mr-2"></i>Excel
                    </a>
                </div>
            </div>
        </form>
    </div>

    <!-- Report Header -->
    <div class="bg-white rounded-lg shadow mb-6 p-6 text-center border-b">
        <h2 class="text-2xl font-bold text-gray-900">LAPORAN LABA RUGI</h2>
        <p class="text-lg text-gray-600 mt-1">Koperasi Syariah</p>
        <p class="text-md text-gray-500">Periode: {{ \Carbon\Carbon::createFromDate($tahun, $bulan, 1)->translatedFormat('F Y') }}</p>
    </div>

    <!-- Pendapatan -->
    <div class="bg-white rounded-lg shadow mb-6">
        <div class="p-4 bg-green-600 text-white rounded-t-lg">
            <h3 class="text-lg font-semibold"><i class="fas fa-arrow-up mr-2"></i>PENDAPATAN</h3>
        </div>
        <div class="p-6">
            @forelse($pendapatanGroups as $group)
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
                <p class="text-sm text-gray-400 py-4 text-center">Belum ada pendapatan pada periode ini.</p>
            @endforelse

            <div class="flex justify-between items-center mt-4 pt-3 border-t-2 border-green-200">
                <p class="text-base font-bold text-gray-900">TOTAL PENDAPATAN</p>
                <p class="text-base font-bold text-green-600">{{ number_format($totalPendapatan, 0, ',', '.') }}</p>
            </div>
        </div>
    </div>

    <!-- Beban -->
    <div class="bg-white rounded-lg shadow mb-6">
        <div class="p-4 bg-red-600 text-white rounded-t-lg">
            <h3 class="text-lg font-semibold"><i class="fas fa-arrow-down mr-2"></i>BEBAN</h3>
        </div>
        <div class="p-6">
            @forelse($bebanGroups as $group)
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
                <p class="text-sm text-gray-400 py-4 text-center">Belum ada beban pada periode ini.</p>
            @endforelse

            <div class="flex justify-between items-center mt-4 pt-3 border-t-2 border-red-200">
                <p class="text-base font-bold text-gray-900">TOTAL BEBAN</p>
                <p class="text-base font-bold text-red-600">{{ number_format($totalBeban, 0, ',', '.') }}</p>
            </div>
        </div>
    </div>

    <!-- SHU -->
    <div class="bg-white rounded-lg shadow mb-6">
        <div class="p-6">
            <div class="flex justify-between items-center">
                <div>
                    <p class="text-xl font-bold text-gray-900">SISA HASIL USAHA (SHU)</p>
                    <p class="text-sm text-gray-500">Total Pendapatan − Total Beban</p>
                </div>
                <p class="text-2xl font-bold {{ $shu >= 0 ? 'text-blue-600' : 'text-red-600' }}">
                    {{ number_format($shu, 0, ',', '.') }}
                </p>
            </div>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-gradient-to-r from-green-500 to-green-600 rounded-lg shadow p-6 text-white text-center">
            <i class="fas fa-arrow-up text-3xl opacity-50 mb-2"></i>
            <p class="text-green-100 text-sm">Total Pendapatan</p>
            <p class="text-2xl font-bold">{{ number_format($totalPendapatan, 0, ',', '.') }}</p>
        </div>
        <div class="bg-gradient-to-r from-red-500 to-red-600 rounded-lg shadow p-6 text-white text-center">
            <i class="fas fa-arrow-down text-3xl opacity-50 mb-2"></i>
            <p class="text-red-100 text-sm">Total Beban</p>
            <p class="text-2xl font-bold">{{ number_format($totalBeban, 0, ',', '.') }}</p>
        </div>
        <div class="bg-gradient-to-r {{ $shu >= 0 ? 'from-blue-500 to-blue-600' : 'from-red-500 to-red-600' }} rounded-lg shadow p-6 text-white text-center">
            <i class="fas fa-chart-line text-3xl opacity-50 mb-2"></i>
            <p class="{{ $shu >= 0 ? 'text-blue-100' : 'text-red-100' }} text-sm">SHU</p>
            <p class="text-2xl font-bold">{{ number_format($shu, 0, ',', '.') }}</p>
        </div>
    </div>
</div>
@endsection
