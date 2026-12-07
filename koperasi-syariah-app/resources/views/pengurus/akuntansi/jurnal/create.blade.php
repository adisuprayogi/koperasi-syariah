@extends('layouts.app')

@section('title', 'Input Jurnal')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('pengurus.akuntansi.jurnal.index') }}" class="text-gray-500 hover:text-gray-700 text-sm">
            <i class="fas fa-arrow-left mr-1"></i>Kembali ke Jurnal
        </a>
        <h1 class="text-2xl font-bold text-gray-900 mt-2">Input Transaksi Jurnal</h1>
        <p class="text-gray-600 mt-1">Catat transaksi dengan memilih akun debit dan akun kredit</p>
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
        <form method="POST" action="{{ route('pengurus.akuntansi.jurnal.store') }}" enctype="multipart/form-data" class="space-y-5">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal <span class="text-red-500">*</span></label>
                    <input type="date" name="tanggal" value="{{ old('tanggal', now()->format('Y-m-d')) }}" required max="{{ now()->format('Y-m-d') }}"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Jumlah (Rp) <span class="text-red-500">*</span></label>
                    <input type="number" name="jumlah" value="{{ old('jumlah') }}" required min="1" step="0.01"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500">
                </div>
            </div>

            <!-- Debit & Kredit -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="border border-blue-200 bg-blue-50 rounded-lg p-4">
                    <label class="block text-sm font-semibold text-blue-700 mb-2">
                        <i class="fas fa-arrow-down mr-1"></i>Akun DEBIT <span class="text-red-500">*</span>
                    </label>
                    <select name="akun_debit_id" required
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 bg-white">
                        <option value="">- Pilih Akun -</option>
                        @foreach($akunList as $akun)
                            <option value="{{ $akun->id }}" {{ old('akun_debit_id') == $akun->id ? 'selected' : '' }}>
                                {{ $akun->kode_akun }} - {{ $akun->nama_akun }}
                            </option>
                        @endforeach
                    </select>
                    <p class="text-xs text-blue-600 mt-2">Akun yang nilainya bertambah di sisi debit</p>
                </div>

                <div class="border border-purple-200 bg-purple-50 rounded-lg p-4">
                    <label class="block text-sm font-semibold text-purple-700 mb-2">
                        <i class="fas fa-arrow-up mr-1"></i>Akun KREDIT <span class="text-red-500">*</span>
                    </label>
                    <select name="akun_kredit_id" required
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 bg-white">
                        <option value="">- Pilih Akun -</option>
                        @foreach($akunList as $akun)
                            <option value="{{ $akun->id }}" {{ old('akun_kredit_id') == $akun->id ? 'selected' : '' }}>
                                {{ $akun->kode_akun }} - {{ $akun->nama_akun }}
                            </option>
                        @endforeach
                    </select>
                    <p class="text-xs text-purple-600 mt-2">Akun yang nilainya bertambah di sisi kredit</p>
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Keterangan</label>
                <textarea name="keterangan" rows="2" placeholder="mis. Pembayaran listrik kantor bulan Juni"
                          class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500">{{ old('keterangan') }}</textarea>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Bukti Transaksi (opsional)</label>
                <input type="file" name="bukti" accept=".jpg,.jpeg,.png,.pdf"
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500 text-sm">
                <p class="text-xs text-gray-500 mt-1">Format JPG, PNG, atau PDF. Maksimal 1MB.</p>
            </div>

            <div class="flex justify-end gap-2 pt-2">
                <a href="{{ route('pengurus.akuntansi.jurnal.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300">Batal</a>
                <button type="submit" class="px-6 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700">
                    <i class="fas fa-save mr-2"></i>Simpan Jurnal
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
