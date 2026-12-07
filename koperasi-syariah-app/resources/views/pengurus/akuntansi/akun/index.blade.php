@extends('layouts.app')

@section('title', 'Bagan Akun')

@section('content')
<div class="max-w-7xl mx-auto">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6 gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-bold text-gray-900">Bagan Akun</h1>
            <p class="text-gray-600 mt-1">Daftar akun (Chart of Account) koperasi syariah</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('pengurus.akuntansi.jurnal.index') }}"
               class="px-4 py-2 bg-white border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors text-sm">
                <i class="fas fa-book mr-2"></i>Jurnal
            </a>
            <a href="{{ route('pengurus.akuntansi.akun.create') }}"
               class="px-4 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition-colors text-sm">
                <i class="fas fa-plus mr-2"></i>Tambah Akun
            </a>
        </div>
    </div>

    <!-- Filter -->
    <div class="bg-white rounded-lg shadow p-4 mb-6">
        <form method="GET" action="{{ route('pengurus.akuntansi.akun.index') }}"
              class="grid grid-cols-1 sm:grid-cols-4 gap-3">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari kode / nama akun..."
                   class="px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500 text-sm">
            <select name="kategori" class="px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500 text-sm">
                <option value="">Semua Kategori</option>
                <option value="aset" {{ request('kategori') == 'aset' ? 'selected' : '' }}>Aset</option>
                <option value="liabilitas" {{ request('kategori') == 'liabilitas' ? 'selected' : '' }}>Liabilitas</option>
                <option value="ekuitas" {{ request('kategori') == 'ekuitas' ? 'selected' : '' }}>Ekuitas</option>
                <option value="pendapatan" {{ request('kategori') == 'pendapatan' ? 'selected' : '' }}>Pendapatan</option>
                <option value="beban" {{ request('kategori') == 'beban' ? 'selected' : '' }}>Beban</option>
            </select>
            <select name="status" class="px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500 text-sm">
                <option value="">Semua Status</option>
                <option value="aktif" {{ request('status') == 'aktif' ? 'selected' : '' }}>Aktif</option>
                <option value="nonaktif" {{ request('status') == 'nonaktif' ? 'selected' : '' }}>Non-Aktif</option>
            </select>
            <div class="flex gap-2">
                <button type="submit" class="flex-1 px-4 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 text-sm">
                    <i class="fas fa-filter mr-1"></i>Filter
                </button>
                <a href="{{ route('pengurus.akuntansi.akun.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 text-sm">
                    Reset
                </a>
            </div>
        </form>
    </div>

    <!-- Tabel Akun -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Kode</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nama Akun</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Kategori</th>
                        <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase">Saldo Normal</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Saldo Awal</th>
                        <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase">Status</th>
                        <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($akuns as $akun)
                        <tr class="{{ $akun->is_induk ? 'bg-gray-50 font-semibold' : 'hover:bg-gray-50' }}">
                            <td class="px-4 py-2 text-sm text-gray-900 whitespace-nowrap">{{ $akun->kode_akun }}</td>
                            <td class="px-4 py-2 text-sm text-gray-900 {{ $akun->is_induk ? '' : 'pl-8' }}">
                                {{ $akun->nama_akun }}
                            </td>
                            <td class="px-4 py-2 text-sm text-gray-600">{{ $akun->kategori_label }}</td>
                            <td class="px-4 py-2 text-center">
                                @if(!$akun->is_induk)
                                    <span class="px-2 py-0.5 text-xs rounded {{ $akun->tipe_normal == 'debit' ? 'bg-blue-100 text-blue-700' : 'bg-purple-100 text-purple-700' }}">
                                        {{ ucfirst($akun->tipe_normal) }}
                                    </span>
                                @endif
                            </td>
                            <td class="px-4 py-2 text-sm text-right text-gray-700">
                                @if(!$akun->is_induk)
                                    {{ number_format($akun->saldo_awal, 0, ',', '.') }}
                                @endif
                            </td>
                            <td class="px-4 py-2 text-center">
                                @if(!$akun->is_induk)
                                    <span class="px-2 py-0.5 text-xs rounded {{ $akun->is_active ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                        {{ $akun->is_active ? 'Aktif' : 'Non-Aktif' }}
                                    </span>
                                @endif
                            </td>
                            <td class="px-4 py-2 text-center whitespace-nowrap">
                                @if(!$akun->is_induk)
                                    <a href="{{ route('pengurus.akuntansi.akun.edit', $akun->id) }}"
                                       class="text-blue-600 hover:text-blue-800 mx-1" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('pengurus.akuntansi.akun.toggle', $akun->id) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" class="{{ $akun->is_active ? 'text-yellow-600 hover:text-yellow-800' : 'text-green-600 hover:text-green-800' }} mx-1"
                                                title="{{ $akun->is_active ? 'Nonaktifkan' : 'Aktifkan' }}">
                                            <i class="fas {{ $akun->is_active ? 'fa-toggle-on' : 'fa-toggle-off' }}"></i>
                                        </button>
                                    </form>
                                    <form action="{{ route('pengurus.akuntansi.akun.destroy', $akun->id) }}" method="POST" class="inline"
                                          onsubmit="return confirm('Hapus akun ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-800 mx-1" title="Hapus">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-8 text-center text-gray-500">Belum ada akun.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
