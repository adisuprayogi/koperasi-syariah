@extends('layouts.app')

@section('title', 'Tambah Akun')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('pengurus.akuntansi.akun.index') }}" class="text-gray-500 hover:text-gray-700 text-sm">
            <i class="fas fa-arrow-left mr-1"></i>Kembali ke Bagan Akun
        </a>
        <h1 class="text-2xl font-bold text-gray-900 mt-2">Tambah Akun Baru</h1>
    </div>

    @if($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-700 rounded-lg p-4 mb-4">
            <ul class="list-disc list-inside text-sm">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white rounded-lg shadow p-6">
        <form method="POST" action="{{ route('pengurus.akuntansi.akun.store') }}" class="space-y-4">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Kode Akun <span class="text-red-500">*</span></label>
                    <input type="text" name="kode_akun" value="{{ old('kode_akun') }}" required
                           placeholder="mis. 1114"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Akun <span class="text-red-500">*</span></label>
                    <input type="text" name="nama_akun" value="{{ old('nama_akun') }}" required
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Kategori <span class="text-red-500">*</span></label>
                    <select name="kategori" id="kategori" required
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500">
                        <option value="aset" {{ old('kategori') == 'aset' ? 'selected' : '' }}>Aset</option>
                        <option value="liabilitas" {{ old('kategori') == 'liabilitas' ? 'selected' : '' }}>Liabilitas</option>
                        <option value="ekuitas" {{ old('kategori') == 'ekuitas' ? 'selected' : '' }}>Ekuitas</option>
                        <option value="pendapatan" {{ old('kategori') == 'pendapatan' ? 'selected' : '' }}>Pendapatan</option>
                        <option value="beban" {{ old('kategori') == 'beban' ? 'selected' : '' }}>Beban</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Saldo Normal <span class="text-red-500">*</span></label>
                    <select name="tipe_normal" id="tipe_normal" required
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500">
                        <option value="debit" {{ old('tipe_normal') == 'debit' ? 'selected' : '' }}>Debit</option>
                        <option value="kredit" {{ old('tipe_normal') == 'kredit' ? 'selected' : '' }}>Kredit</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Grup / Induk</label>
                    <select name="parent_kode"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500">
                        <option value="">- Tidak ada -</option>
                        @foreach($indukList as $induk)
                            <option value="{{ $induk->kode_akun }}" data-sub="{{ $induk->sub_kategori ?? $induk->nama_akun }}"
                                {{ old('parent_kode') == $induk->kode_akun ? 'selected' : '' }}>
                                {{ $induk->kode_akun }} - {{ $induk->nama_akun }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Sub Kategori (label grup)</label>
                    <input type="text" name="sub_kategori" id="sub_kategori" value="{{ old('sub_kategori') }}"
                           placeholder="mis. Aset Lancar"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500">
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Saldo Awal</label>
                <input type="number" name="saldo_awal" value="{{ old('saldo_awal', 0) }}" step="0.01" min="0"
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Keterangan</label>
                <textarea name="keterangan" rows="2"
                          class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500">{{ old('keterangan') }}</textarea>
            </div>

            <div class="flex justify-end gap-2 pt-2">
                <a href="{{ route('pengurus.akuntansi.akun.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300">Batal</a>
                <button type="submit" class="px-6 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700">
                    <i class="fas fa-save mr-2"></i>Simpan
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    // Auto-set saldo normal berdasarkan kategori
    const kategoriEl = document.getElementById('kategori');
    const tipeEl = document.getElementById('tipe_normal');
    const subEl = document.getElementById('sub_kategori');
    const parentEl = document.querySelector('select[name="parent_kode"]');

    kategoriEl.addEventListener('change', function () {
        tipeEl.value = (this.value === 'aset' || this.value === 'beban') ? 'debit' : 'kredit';
    });

    // Saat memilih induk, isi sub kategori otomatis
    parentEl.addEventListener('change', function () {
        const opt = this.options[this.selectedIndex];
        if (opt && opt.dataset.sub) {
            subEl.value = opt.dataset.sub;
        }
    });
</script>
@endsection
