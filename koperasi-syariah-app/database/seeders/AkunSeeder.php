<?php

namespace Database\Seeders;

use App\Models\Akun;
use Illuminate\Database\Seeder;

class AkunSeeder extends Seeder
{
    /**
     * Bagan Akun (Chart of Account) standar koperasi syariah.
     *
     * Format tiap baris: [kode, nama, is_induk, parent_kode, sub_kategori, tipe_normal_override]
     * Kategori & tipe normal default ditentukan dari digit pertama kode akun.
     * tipe_normal_override dipakai untuk akun kontra (mis. akumulasi penyusutan).
     */
    public function run()
    {
        $akun = [
            // ================= ASET (1000) =================
            ['1000', 'ASET', true, null, null, null],
            ['1100', 'Aset Lancar', true, '1000', 'Aset Lancar', null],
            ['1101', 'Kas', false, '1100', 'Aset Lancar', null],
            ['1102', 'Kas Kecil', false, '1100', 'Aset Lancar', null],
            ['1103', 'Bank Syariah Operasional', false, '1100', 'Aset Lancar', null],
            ['1104', 'Bank Syariah Dana Sosial', false, '1100', 'Aset Lancar', null],
            ['1105', 'Piutang Murabahah', false, '1100', 'Aset Lancar', null],
            ['1106', 'Piutang Ijarah', false, '1100', 'Aset Lancar', null],
            ['1107', 'Piutang Qardh', false, '1100', 'Aset Lancar', null],
            ['1108', 'Cadangan Kerugian Piutang', false, '1100', 'Aset Lancar', 'kredit'],
            ['1109', 'Persediaan Barang Murabahah', false, '1100', 'Aset Lancar', null],
            ['1110', 'Persediaan Unit Toko', false, '1100', 'Aset Lancar', null],
            ['1111', 'Piutang Anggota', false, '1100', 'Aset Lancar', null],
            ['1112', 'Uang Muka Pembelian', false, '1100', 'Aset Lancar', null],
            ['1113', 'Biaya Dibayar Dimuka', false, '1100', 'Aset Lancar', null],

            ['1200', 'Aset Tidak Lancar', true, '1000', 'Aset Tidak Lancar', null],
            ['1201', 'Tanah', false, '1200', 'Aset Tidak Lancar', null],
            ['1202', 'Bangunan', false, '1200', 'Aset Tidak Lancar', null],
            ['1203', 'Kendaraan', false, '1200', 'Aset Tidak Lancar', null],
            ['1204', 'Inventaris Kantor', false, '1200', 'Aset Tidak Lancar', null],
            ['1205', 'Peralatan Komputer', false, '1200', 'Aset Tidak Lancar', null],
            ['1206', 'Akumulasi Penyusutan Bangunan', false, '1200', 'Aset Tidak Lancar', 'kredit'],
            ['1207', 'Akumulasi Penyusutan Kendaraan', false, '1200', 'Aset Tidak Lancar', 'kredit'],
            ['1208', 'Akumulasi Penyusutan Inventaris', false, '1200', 'Aset Tidak Lancar', 'kredit'],
            ['1209', 'Aset Tak Berwujud', false, '1200', 'Aset Tidak Lancar', null],

            // ================= LIABILITAS (2000) =================
            ['2000', 'LIABILITAS', true, null, null, null],
            ['2100', 'Liabilitas Jangka Pendek', true, '2000', 'Liabilitas Jangka Pendek', null],
            ['2101', 'Utang Usaha', false, '2100', 'Liabilitas Jangka Pendek', null],
            ['2102', 'Utang Bagi Hasil Simpanan Berjangka', false, '2100', 'Liabilitas Jangka Pendek', null],
            ['2103', 'Utang Gaji', false, '2100', 'Liabilitas Jangka Pendek', null],
            ['2104', 'Utang Pajak', false, '2100', 'Liabilitas Jangka Pendek', null],
            ['2105', 'Utang Listrik dan Air', false, '2100', 'Liabilitas Jangka Pendek', null],
            ['2106', 'Dana Titipan Anggota', false, '2100', 'Liabilitas Jangka Pendek', null],
            ['2107', 'Simpanan Wadiah Anggota', false, '2100', 'Liabilitas Jangka Pendek', null],
            ['2108', 'Dana Zakat Belum Disalurkan', false, '2100', 'Liabilitas Jangka Pendek', null],
            ['2109', 'Dana Infak/Sedekah Belum Disalurkan', false, '2100', 'Liabilitas Jangka Pendek', null],

            ['2200', 'Liabilitas Jangka Panjang', true, '2000', 'Liabilitas Jangka Panjang', null],
            ['2201', 'Simpanan Berjangka Mudharabah', false, '2200', 'Liabilitas Jangka Panjang', null],
            ['2202', 'Pembiayaan dari Lembaga Keuangan Syariah', false, '2200', 'Liabilitas Jangka Panjang', null],
            ['2203', 'Utang Jangka Panjang Lainnya', false, '2200', 'Liabilitas Jangka Panjang', null],

            // ================= EKUITAS (3000) =================
            ['3000', 'EKUITAS', true, null, null, null],
            ['3100', 'Modal Anggota', true, '3000', 'Modal Anggota', null],
            ['3101', 'Simpanan Pokok', false, '3100', 'Modal Anggota', null],
            ['3102', 'Simpanan Wajib', false, '3100', 'Modal Anggota', null],
            ['3103', 'Simpanan Sukarela', false, '3100', 'Modal Anggota', null],
            ['3104', 'Simpanan Modal', false, '3100', 'Modal Anggota', null],
            ['3105', 'Tabungan Qurban', false, '3100', 'Modal Anggota', null],

            ['3200', 'Cadangan dan SHU', true, '3000', 'Cadangan dan SHU', null],
            ['3201', 'Cadangan Koperasi', false, '3200', 'Cadangan dan SHU', null],
            ['3202', 'SHU Tahun Berjalan', false, '3200', 'Cadangan dan SHU', null],
            ['3203', 'SHU Belum Dibagikan', false, '3200', 'Cadangan dan SHU', null],
            ['3204', 'Dana Pengurus', false, '3200', 'Cadangan dan SHU', null],
            ['3205', 'Dana Pengawas', false, '3200', 'Cadangan dan SHU', null],
            ['3206', 'Dana Pendidikan', false, '3200', 'Cadangan dan SHU', null],
            ['3207', 'Dana Sosial', false, '3200', 'Cadangan dan SHU', null],
            ['3208', 'Dana Pengembangan Usaha', false, '3200', 'Cadangan dan SHU', null],

            // ================= PENDAPATAN OPERASIONAL (4000) =================
            ['4000', 'PENDAPATAN', true, null, null, null],
            ['4100', 'Pendapatan Pembiayaan', true, '4000', 'Pendapatan Pembiayaan', null],
            ['4101', 'Margin Murabahah', false, '4100', 'Pendapatan Pembiayaan', null],
            ['4102', 'Pendapatan Ijarah', false, '4100', 'Pendapatan Pembiayaan', null],
            ['4103', 'Bagi Hasil Mudharabah', false, '4100', 'Pendapatan Pembiayaan', null],
            ['4104', 'Bagi Hasil Musyarakah', false, '4100', 'Pendapatan Pembiayaan', null],
            ['4105', 'Pendapatan Administrasi Pembiayaan', false, '4100', 'Pendapatan Pembiayaan', null],

            ['4200', 'Pendapatan Unit Usaha', true, '4000', 'Pendapatan Unit Usaha', null],
            ['4201', 'Penjualan Toko', false, '4200', 'Pendapatan Unit Usaha', null],
            ['4202', 'Pendapatan Jasa Printing', false, '4200', 'Pendapatan Unit Usaha', null],
            ['4203', 'Pendapatan Sewa', false, '4200', 'Pendapatan Unit Usaha', null],
            ['4204', 'Pendapatan Layanan Lainnya', false, '4200', 'Pendapatan Unit Usaha', null],

            ['4300', 'Pendapatan Non Operasional', true, '4000', 'Pendapatan Non Operasional', null],
            ['4301', 'Pendapatan Bank Syariah', false, '4300', 'Pendapatan Non Operasional', null],
            ['4302', 'Pendapatan Lain-lain', false, '4300', 'Pendapatan Non Operasional', null],
            ['4303', 'Keuntungan Penjualan Aset', false, '4300', 'Pendapatan Non Operasional', null],

            // ================= BEBAN OPERASIONAL (5000) =================
            ['5000', 'BEBAN', true, null, null, null],
            ['5100', 'Beban SDM', true, '5000', 'Beban SDM', null],
            ['5101', 'Gaji Karyawan', false, '5100', 'Beban SDM', null],
            ['5102', 'Tunjangan Karyawan', false, '5100', 'Beban SDM', null],
            ['5103', 'Honor Pengurus', false, '5100', 'Beban SDM', null],
            ['5104', 'Honor Pengawas', false, '5100', 'Beban SDM', null],
            ['5105', 'BPJS dan Kesejahteraan Karyawan', false, '5100', 'Beban SDM', null],

            ['5200', 'Beban Kantor', true, '5000', 'Beban Kantor', null],
            ['5201', 'ATK', false, '5200', 'Beban Kantor', null],
            ['5202', 'Listrik', false, '5200', 'Beban Kantor', null],
            ['5203', 'Air', false, '5200', 'Beban Kantor', null],
            ['5204', 'Telepon dan Internet', false, '5200', 'Beban Kantor', null],
            ['5205', 'Transportasi', false, '5200', 'Beban Kantor', null],
            ['5206', 'Konsumsi Rapat', false, '5200', 'Beban Kantor', null],
            ['5207', 'Pemeliharaan Gedung', false, '5200', 'Beban Kantor', null],
            ['5208', 'Pemeliharaan Kendaraan', false, '5200', 'Beban Kantor', null],

            ['5300', 'Beban Penyusutan', true, '5000', 'Beban Penyusutan', null],
            ['5301', 'Penyusutan Bangunan', false, '5300', 'Beban Penyusutan', null],
            ['5302', 'Penyusutan Kendaraan', false, '5300', 'Beban Penyusutan', null],
            ['5303', 'Penyusutan Inventaris', false, '5300', 'Beban Penyusutan', null],
            ['5304', 'Penyusutan Peralatan', false, '5300', 'Beban Penyusutan', null],

            ['5400', 'Beban Operasional Lain', true, '5000', 'Beban Operasional Lain', null],
            ['5401', 'Beban Pendidikan dan Pelatihan', false, '5400', 'Beban Operasional Lain', null],
            ['5402', 'Beban Promosi', false, '5400', 'Beban Operasional Lain', null],
            ['5403', 'Beban Audit', false, '5400', 'Beban Operasional Lain', null],
            ['5404', 'Beban RAT', false, '5400', 'Beban Operasional Lain', null],
            ['5405', 'Beban ZIS Operasional', false, '5400', 'Beban Operasional Lain', null],
            ['5406', 'Kerugian Piutang Tak Tertagih', false, '5400', 'Beban Operasional Lain', null],
        ];

        foreach ($akun as $row) {
            [$kode, $nama, $isInduk, $parentKode, $subKategori, $tipeOverride] = $row;

            $kategori = Akun::kategoriDariKode($kode);
            $tipeNormal = $tipeOverride ?: Akun::tipeNormalDariKategori($kategori);

            Akun::updateOrCreate(
                ['kode_akun' => $kode],
                [
                    'nama_akun' => $nama,
                    'kategori' => $kategori,
                    'tipe_normal' => $tipeNormal,
                    'parent_kode' => $parentKode,
                    'sub_kategori' => $subKategori,
                    'is_induk' => $isInduk,
                    'is_active' => true,
                ]
            );
        }
    }
}
