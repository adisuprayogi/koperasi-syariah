<?php

/*
|--------------------------------------------------------------------------
| Konfigurasi Posting Jurnal Otomatis (DRAF DEFAULT)
|--------------------------------------------------------------------------
| Pemetaan tiap jenis transaksi ke KODE AKUN (lihat Bagan Akun / AkunSeeder).
| Ubah kode di sini bila ingin memetakan ke akun yang berbeda.
| Set 'auto_posting' => false untuk mematikan posting otomatis sementara.
*/

return [
    // Master switch posting otomatis.
    'auto_posting' => true,

    'akun' => [
        // Kas/bank tempat uang masuk-keluar (sisi lawan semua transaksi tunai).
        'kas' => '1101', // Kas

        // Simpanan anggota berdasarkan tipe_simpanan (modal/pokok/wajib/sukarela).
        'simpanan' => [
            'pokok'    => '3101', // Simpanan Pokok
            'wajib'    => '3102', // Simpanan Wajib
            'sukarela' => '3103', // Simpanan Sukarela
            'modal'    => '3104', // Simpanan Modal
        ],
        // Dipakai bila tipe_simpanan tidak dikenali.
        'simpanan_default' => '3103', // Simpanan Sukarela

        // Override per KODE jenis simpanan (prioritas tertinggi, paling akurat).
        // Isi dengan kode_jenis dari master Jenis Simpanan. Contoh: 'TQ' => '3105'.
        'simpanan_per_kode' => [
            // 'TQ' => '3105',
        ],

        // Pemetaan otomatis berdasarkan KATA KUNCI pada nama simpanan. Dipakai
        // saat tipe_simpanan tidak cukup membedakan (mis. Tabungan Qurban yang
        // tipenya 'sukarela' tetapi harus masuk ke akun 3105).
        'simpanan_per_nama' => [
            'qurban' => '3105', // Tabungan Qurban
            'kurban' => '3105',
        ],

        // Akun PIUTANG pencairan pembiayaan, mengikuti akad (tipe_pembiayaan).
        'piutang' => [
            'murabahah'  => '1105', // Piutang Murabahah
            'ijarah'     => '1106', // Piutang Ijarah
            'qardh'      => '1107', // Piutang Qardh
            'mudharabah' => '1111', // Piutang Anggota (tidak ada akun khusus)
            'musyarakah' => '1111', // Piutang Anggota
        ],
        // Dipakai bila tipe_pembiayaan tidak dikenali.
        'piutang_default' => '1105', // Piutang Murabahah

        // Akun PENDAPATAN dari porsi margin/bagi hasil angsuran, mengikuti akad.
        'pendapatan' => [
            'murabahah'  => '4101', // Margin Murabahah
            'ijarah'     => '4102', // Pendapatan Ijarah
            'mudharabah' => '4103', // Bagi Hasil Mudharabah
            'musyarakah' => '4104', // Bagi Hasil Musyarakah
            'qardh'      => null,   // Qardh tanpa margin (pinjaman kebajikan)
        ],
        // Dipakai bila tipe_pembiayaan tidak dikenali.
        'pendapatan_default' => '4101', // Margin Murabahah
    ],
];
