@extends('layouts.app')

@section('title', 'Detail Jurnal')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('pengurus.akuntansi.jurnal.index') }}" class="text-gray-500 hover:text-gray-700 text-sm">
            <i class="fas fa-arrow-left mr-1"></i>Kembali ke Jurnal
        </a>
        <h1 class="text-2xl font-bold text-gray-900 mt-2">Detail Jurnal {{ $jurnal->kode_jurnal }}</h1>
    </div>

    <div class="bg-white rounded-lg shadow p-6 space-y-4">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <p class="text-sm text-gray-500">Tanggal</p>
                <p class="font-medium text-gray-900">{{ $jurnal->tanggal->format('d F Y') }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-500">Kode Jurnal</p>
                <p class="font-medium text-gray-900">{{ $jurnal->kode_jurnal }}</p>
            </div>
        </div>

        <table class="min-w-full border border-gray-200 rounded-lg overflow-hidden">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Akun</th>
                    <th class="px-4 py-2 text-right text-xs font-medium text-gray-500 uppercase">Debit</th>
                    <th class="px-4 py-2 text-right text-xs font-medium text-gray-500 uppercase">Kredit</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                <tr>
                    <td class="px-4 py-2 text-sm text-gray-900">{{ $jurnal->akunDebit->kode_akun ?? '' }} - {{ $jurnal->akunDebit->nama_akun ?? '' }}</td>
                    <td class="px-4 py-2 text-sm text-right text-gray-900">{{ number_format($jurnal->jumlah, 0, ',', '.') }}</td>
                    <td class="px-4 py-2 text-sm text-right text-gray-400">-</td>
                </tr>
                <tr>
                    <td class="px-4 py-2 text-sm text-gray-900 pl-8">{{ $jurnal->akunKredit->kode_akun ?? '' }} - {{ $jurnal->akunKredit->nama_akun ?? '' }}</td>
                    <td class="px-4 py-2 text-sm text-right text-gray-400">-</td>
                    <td class="px-4 py-2 text-sm text-right text-gray-900">{{ number_format($jurnal->jumlah, 0, ',', '.') }}</td>
                </tr>
            </tbody>
        </table>

        <div>
            <p class="text-sm text-gray-500">Keterangan</p>
            <p class="text-gray-900">{{ $jurnal->keterangan ?: '-' }}</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <p class="text-sm text-gray-500">Diinput oleh</p>
                <p class="text-gray-900">{{ $jurnal->pengurus->nama ?? $jurnal->pengurus->nama_lengkap ?? '-' }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-500">Bukti</p>
                @if($jurnal->bukti)
                    <a href="{{ asset('storage/' . $jurnal->bukti) }}" target="_blank" class="text-blue-600 hover:underline">
                        <i class="fas fa-paperclip mr-1"></i>Lihat Bukti
                    </a>
                @else
                    <p class="text-gray-400">-</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
