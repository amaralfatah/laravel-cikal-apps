<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Log;
use Modules\Accounting\Entities\Business;
use Modules\Accounting\Entities\TaxRate;
use Modules\Accounting\Entities\User;

class TaxRateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $data =
            [
                [
                    "tax_object_desc" => "Tanpa Pajak",
                    "tax_object_code" => "0-0-0",
                    "amount" => 0,
                    "amount_non_npwp" => 0,
                    "name" => "Tanpa Pajak"
                ],
                [
                    "tax_object_desc" => "Dividen",
                    "tax_object_code" => "24-101-01",
                    "amount" => 0.15,
                    "amount_non_npwp" => 0.3,
                    "name" => "PPH23"
                ],
                [
                    "tax_object_desc" => "Bunga Selain yang Dikenakan PPh Pasal 4 ayat (2)",
                    "tax_object_code" => "24-102-01",
                    "amount" => 0.15,
                    "amount_non_npwp" => 0.3,
                    "name" => "PPH23"
                ],
                [
                    "tax_object_desc" => "Royalti",
                    "tax_object_code" => "24-103-01",
                    "amount" => 0.15,
                    "amount_non_npwp" => 0.3,
                    "name" => "PPH23"
                ],
                [
                    "tax_object_desc" => "Hadiah, Penghargaan, Bonus dan Lainnya Selain yang Telah Dipotong PPh Pasal 21 Ayat (1) Huruf E UU PPh",
                    "tax_object_code" => "24-100-01",
                    "amount" => 0.15,
                    "amount_non_npwp" => 0.3,
                    "name" => "PPH23"
                ],
                [
                    "tax_object_desc" => "Sewa dan Penghasilan Lain Sehubungan dengan Penggunaan Harta Kecuali Sewa Tanah dan\/atau Bangunan yang Telah Dikenai PPh Pasal 4 Ayat (2) UU PPh.",
                    "tax_object_code" => "24-100-02",
                    "amount" => 0.02,
                    "amount_non_npwp" => 0.04,
                    "name" => "PPH23"
                ],
                [
                    "tax_object_desc" => "Jasa Teknik",
                    "tax_object_code" => "24-104-01",
                    "amount" => 0.02,
                    "amount_non_npwp" => 0.04,
                    "name" => "PPH23"
                ],
                [
                    "tax_object_desc" => "Jasa Manajemen",
                    "tax_object_code" => "24-104-02",
                    "amount" => 0.02,
                    "amount_non_npwp" => 0.04,
                    "name" => "PPH23"
                ],
                [
                    "tax_object_desc" => "Jasa Konsultan",
                    "tax_object_code" => "24-104-03",
                    "amount" => 0.02,
                    "amount_non_npwp" => 0.04,
                    "name" => "PPH23"
                ],
                [
                    "tax_object_desc" => "Jasa Penilai (Appraisal)",
                    "tax_object_code" => "24-104-04",
                    "amount" => 0.02,
                    "amount_non_npwp" => 0.04,
                    "name" => "PPH23"
                ],
                [
                    "tax_object_desc" => "Jasa Aktuaris",
                    "tax_object_code" => "24-104-05",
                    "amount" => 0.02,
                    "amount_non_npwp" => 0.04,
                    "name" => "PPH23"
                ],
                [
                    "tax_object_desc" => "Jasa Akuntansi, Pembukuan, dan Atestasi Laporan Keuangan",
                    "tax_object_code" => "24-104-06",
                    "amount" => 0.02,
                    "amount_non_npwp" => 0.04,
                    "name" => "PPH23"
                ],
                [
                    "tax_object_desc" => "Jasa Hukum",
                    "tax_object_code" => "24-104-07",
                    "amount" => 0.02,
                    "amount_non_npwp" => 0.04,
                    "name" => "PPH23"
                ],
                [
                    "tax_object_desc" => "Jasa Arsitektur",
                    "tax_object_code" => "24-104-08",
                    "amount" => 0.02,
                    "amount_non_npwp" => 0.04,
                    "name" => "PPH23"
                ],
                [
                    "tax_object_desc" => "Jasa Perencanaan Kota dan Arsitektur Landscape;",
                    "tax_object_code" => "24-104-09",
                    "amount" => 0.02,
                    "amount_non_npwp" => 0.04,
                    "name" => "PPH23"
                ],
                [
                    "tax_object_desc" => "Jasa Perancang (Design)",
                    "tax_object_code" => "24-104-10",
                    "amount" => 0.02,
                    "amount_non_npwp" => 0.04,
                    "name" => "PPH23"
                ],
                [
                    "tax_object_desc" => "Jasa Pengeboran (Drilling) di Bidang Penambangan Minyak dan Gas Bumi (Migas) Kecuali yang Dilakukan oleh Badan Usaha Tetap (BUT)",
                    "tax_object_code" => "24-104-11",
                    "amount" => 0.02,
                    "amount_non_npwp" => 0.04,
                    "name" => "PPH23"
                ],
                [
                    "tax_object_desc" => "Jasa Penunjang di Bidang Usaha Panas Bumi dan Penambangan Minyak dan Gas Bumi (Migas)",
                    "tax_object_code" => "24-104-12",
                    "amount" => 0.02,
                    "amount_non_npwp" => 0.04,
                    "name" => "PPH23"
                ],
                [
                    "tax_object_desc" => "Jasa Penambangan dan Jasa Penunjang di Bidang Usaha Panas Bumi dan Penambangan Minyak dan Gas Bumi (Migas)",
                    "tax_object_code" => "24-104-13",
                    "amount" => 0.02,
                    "amount_non_npwp" => 0.04,
                    "name" => "PPH23"
                ],
                [
                    "tax_object_desc" => "Jasa Penunjang di Bidang Penerbangan dan Bandar Udara",
                    "tax_object_code" => "24-104-14",
                    "amount" => 0.02,
                    "amount_non_npwp" => 0.04,
                    "name" => "PPH23"
                ],
                [
                    "tax_object_desc" => "Jasa Penebangan Hutan",
                    "tax_object_code" => "24-104-15",
                    "amount" => 0.02,
                    "amount_non_npwp" => 0.04,
                    "name" => "PPH23"
                ],
                [
                    "tax_object_desc" => "Jasa Pengolahan Limbah",
                    "tax_object_code" => "24-104-16",
                    "amount" => 0.02,
                    "amount_non_npwp" => 0.04,
                    "name" => "PPH23"
                ],
                [
                    "tax_object_desc" => "Jasa Penyedia Tenaga Kerja dan\/atau Tenaga Ahli (Outsourcing Services)",
                    "tax_object_code" => "24-104-17",
                    "amount" => 0.02,
                    "amount_non_npwp" => 0.04,
                    "name" => "PPH23"
                ],
                [
                    "tax_object_desc" => "Jasa Perantara dan\/atau Keagenan",
                    "tax_object_code" => "24-104-18",
                    "amount" => 0.02,
                    "amount_non_npwp" => 0.04,
                    "name" => "PPH23"
                ],
                [
                    "tax_object_desc" => "Jasa Bidang Perdagangan Surat-Surat Berharga, Kecuali yang Dilakukan Bursa Efek, Kustodian Sentral Efek Indonesia (KSEI) dan Kliring Penjaminan Efek Indonesia (KPEI)",
                    "tax_object_code" => "24-104-19",
                    "amount" => 0.02,
                    "amount_non_npwp" => 0.04,
                    "name" => "PPH23"
                ],
                [
                    "tax_object_desc" => "Jasa Kustodian\/Penyimpanan\/Penitipan, Kecuali yang Dilakukan Oleh KSEI",
                    "tax_object_code" => "24-104-20",
                    "amount" => 0.02,
                    "amount_non_npwp" => 0.04,
                    "name" => "PPH23"
                ],
                [
                    "tax_object_desc" => "Jasa Pengisian Suara (Dubbing) dan\/atau Sulih Suara",
                    "tax_object_code" => "24-104-21",
                    "amount" => 0.02,
                    "amount_non_npwp" => 0.04,
                    "name" => "PPH23"
                ],
                [
                    "tax_object_desc" => "Jasa Mixing Film",
                    "tax_object_code" => "24-104-22",
                    "amount" => 0.02,
                    "amount_non_npwp" => 0.04,
                    "name" => "PPH23"
                ],
                [
                    "tax_object_desc" => "Jasa Pembuatan Sarana Promosi Film, Iklan, Poster, Foto, Slide, Klise, Banner, Pamphlet, Baliho dan Folder",
                    "tax_object_code" => "24-104-23",
                    "amount" => 0.02,
                    "amount_non_npwp" => 0.04,
                    "name" => "PPH23"
                ],
                [
                    "tax_object_desc" => "Jasa Sehubungan Dengan Software Atau Hardware Atau Sistem Komputer, Termasuk Perawatan, Pemeliharaan dan Perbaikan.",
                    "tax_object_code" => "24-104-24",
                    "amount" => 0.02,
                    "amount_non_npwp" => 0.04,
                    "name" => "PPH23"
                ],
                [
                    "tax_object_desc" => "Jasa Pembuatan dan\/atau Pengelolaan Website",
                    "tax_object_code" => "24-104-25",
                    "amount" => 0.02,
                    "amount_non_npwp" => 0.04,
                    "name" => "PPH23"
                ],
                [
                    "tax_object_desc" => "Jasa Internet Termasuk Sambungannya",
                    "tax_object_code" => "24-104-26",
                    "amount" => 0.02,
                    "amount_non_npwp" => 0.04,
                    "name" => "PPH23"
                ],
                [
                    "tax_object_desc" => "Jasa Penyimpanan, Pengolahan dan\/atau Penyaluran Data, Informasi, dan\/atau Program",
                    "tax_object_code" => "24-104-27",
                    "amount" => 0.02,
                    "amount_non_npwp" => 0.04,
                    "name" => "PPH23"
                ],
                [
                    "tax_object_desc" => "Jasa Instalasi\/Pemasangan Mesin, Peralatan, Listrik, Telepon, Air, Gas, Ac dan\/atau Tv Kabel, Selain Yang Dilakukan Oleh Wajib Pajak Yang Ruang Lingkupnya Di Bidang Konstruksi dan Mempunyai Izin dan\/atau Sertifikasi Sebagai Pengusaha Konstruksi;",
                    "tax_object_code" => "24-104-28",
                    "amount" => 0.02,
                    "amount_non_npwp" => 0.04,
                    "name" => "PPH23"
                ],
                [
                    "tax_object_desc" => "Jasa Perawatan\/Perbaikan\/Pemeliharaan Mesin, Peralatan, Listrik, Telepon, Air, Gas, Ac dan\/atau Tv Kabel, Selain Yang Dilakukan Oleh Wajib Pajak Yang Ruang Lingkupnya di Bidang Konstruksi dan Mempunyai Izin dan\/atau Sertifikasi Sebagai Pengusaha Konstruksi",
                    "tax_object_code" => "24-104-29",
                    "amount" => 0.02,
                    "amount_non_npwp" => 0.04,
                    "name" => "PPH23"
                ],
                [
                    "tax_object_desc" => "Jasa Perawatan Kendaraan dan\/atau Alat Transportasi Darat, Laut dan Udara",
                    "tax_object_code" => "24-104-30",
                    "amount" => 0.02,
                    "amount_non_npwp" => 0.04,
                    "name" => "PPH23"
                ],
                [
                    "tax_object_desc" => "Jasa Maklon",
                    "tax_object_code" => "24-104-31",
                    "amount" => 0.02,
                    "amount_non_npwp" => 0.04,
                    "name" => "PPH23"
                ],
                [
                    "tax_object_desc" => "Jasa Penyelidikan dan Keamanan",
                    "tax_object_code" => "24-104-32",
                    "amount" => 0.02,
                    "amount_non_npwp" => 0.04,
                    "name" => "PPH23"
                ],
                [
                    "tax_object_desc" => "Jasa Penyelenggara Kegiatan Atau Event Organizer",
                    "tax_object_code" => "24-104-33",
                    "amount" => 0.02,
                    "amount_non_npwp" => 0.04,
                    "name" => "PPH23"
                ],
                [
                    "tax_object_desc" => "Jasa Penyediaan Tempat dan\/atau Waktu Dalam Media Massa, Media Luar Ruang Atau Media Lain Untuk Penyampaian Informasi, dan\/atau Jasa Periklanan",
                    "tax_object_code" => "24-104-34",
                    "amount" => 0.02,
                    "amount_non_npwp" => 0.04,
                    "name" => "PPH23"
                ],
                [
                    "tax_object_desc" => "Jasa Pembasmian Hama",
                    "tax_object_code" => "24-104-35",
                    "amount" => 0.02,
                    "amount_non_npwp" => 0.04,
                    "name" => "PPH23"
                ],
                [
                    "tax_object_desc" => "Jasa Kebersihan Atau Cleaning Service",
                    "tax_object_code" => "24-104-36",
                    "amount" => 0.02,
                    "amount_non_npwp" => 0.04,
                    "name" => "PPH23"
                ],
                [
                    "tax_object_desc" => "Jasa Sedot Septic Tank",
                    "tax_object_code" => "24-104-37",
                    "amount" => 0.02,
                    "amount_non_npwp" => 0.04,
                    "name" => "PPH23"
                ],
                [
                    "tax_object_desc" => "Jasa Pemeliharaan Kolam",
                    "tax_object_code" => "24-104-38",
                    "amount" => 0.02,
                    "amount_non_npwp" => 0.04,
                    "name" => "PPH23"
                ],
                [
                    "tax_object_desc" => "Jasa Katering Atau Tata Boga",
                    "tax_object_code" => "24-104-39",
                    "amount" => 0.02,
                    "amount_non_npwp" => 0.04,
                    "name" => "PPH23"
                ],
                [
                    "tax_object_desc" => "Jasa Freight Forwarding",
                    "tax_object_code" => "24-104-40",
                    "amount" => 0.02,
                    "amount_non_npwp" => 0.04,
                    "name" => "PPH23"
                ],
                [
                    "tax_object_desc" => "Jasa Logistik",
                    "tax_object_code" => "24-104-41",
                    "amount" => 0.02,
                    "amount_non_npwp" => 0.04,
                    "name" => "PPH23"
                ],
                [
                    "tax_object_desc" => "Jasa Pengurusan Dokumen",
                    "tax_object_code" => "24-104-42",
                    "amount" => 0.02,
                    "amount_non_npwp" => 0.04,
                    "name" => "PPH23"
                ],
                [
                    "tax_object_desc" => "Jasa Pengepakan",
                    "tax_object_code" => "24-104-43",
                    "amount" => 0.02,
                    "amount_non_npwp" => 0.04,
                    "name" => "PPH23"
                ],
                [
                    "tax_object_desc" => "Jasa Loading dan Unloading",
                    "tax_object_code" => "24-104-44",
                    "amount" => 0.02,
                    "amount_non_npwp" => 0.04,
                    "name" => "PPH23"
                ],
                [
                    "tax_object_desc" => "Jasa Laboratorium dan\/atau Pengujian Kecuali yang Dilakukan Oleh Lembaga atau Institusi Pendidikan Dalam Rangka Penelitian Akademis",
                    "tax_object_code" => "24-104-45",
                    "amount" => 0.02,
                    "amount_non_npwp" => 0.04,
                    "name" => "PPH23"
                ],
                [
                    "tax_object_desc" => "Jasa Pengelolaan Parkir",
                    "tax_object_code" => "24-104-46",
                    "amount" => 0.02,
                    "amount_non_npwp" => 0.04,
                    "name" => "PPH23"
                ],
                [
                    "tax_object_desc" => "Jasa Penyondiran Tanah",
                    "tax_object_code" => "24-104-47",
                    "amount" => 0.02,
                    "amount_non_npwp" => 0.04,
                    "name" => "PPH23"
                ],
                [
                    "tax_object_desc" => "Jasa Penyiapan dan\/atau Pengolahan Lahan",
                    "tax_object_code" => "24-104-48",
                    "amount" => 0.02,
                    "amount_non_npwp" => 0.04,
                    "name" => "PPH23"
                ],
                [
                    "tax_object_desc" => "Jasa Pembibitan dan\/atau Penanaman Bibit",
                    "tax_object_code" => "24-104-49",
                    "amount" => 0.02,
                    "amount_non_npwp" => 0.04,
                    "name" => "PPH23"
                ],
                [
                    "tax_object_desc" => "Jasa Pemeliharaan Tanaman",
                    "tax_object_code" => "24-104-50",
                    "amount" => 0.02,
                    "amount_non_npwp" => 0.04,
                    "name" => "PPH23"
                ],
                [
                    "tax_object_desc" => "Jasa Pemanenan",
                    "tax_object_code" => "24-104-51",
                    "amount" => 0.02,
                    "amount_non_npwp" => 0.04,
                    "name" => "PPH23"
                ],
                [
                    "tax_object_desc" => "Jasa Pengolahan Hasil Pertanian, Perkebunan, Perikanan, Peternakan dan\/atau Perhutanan",
                    "tax_object_code" => "24-104-52",
                    "amount" => 0.02,
                    "amount_non_npwp" => 0.04,
                    "name" => "PPH23"
                ],
                [
                    "tax_object_desc" => "Jasa Dekorasi",
                    "tax_object_code" => "24-104-53",
                    "amount" => 0.02,
                    "amount_non_npwp" => 0.04,
                    "name" => "PPH23"
                ],
                [
                    "tax_object_desc" => "Jasa Pencetakan\/Penerbitan",
                    "tax_object_code" => "24-104-54",
                    "amount" => 0.02,
                    "amount_non_npwp" => 0.04,
                    "name" => "PPH23"
                ],
                [
                    "tax_object_desc" => "Jasa Penerjemahan",
                    "tax_object_code" => "24-104-55",
                    "amount" => 0.02,
                    "amount_non_npwp" => 0.04,
                    "name" => "PPH23"
                ],
                [
                    "tax_object_desc" => "Jasa Pengangkutan\/Ekspedisi Kecuali Yang Telah Diatur Dalam Pasal 15 Undang-Undang Pajak Penghasilan",
                    "tax_object_code" => "24-104-56",
                    "amount" => 0.02,
                    "amount_non_npwp" => 0.04,
                    "name" => "PPH23"
                ],
                [
                    "tax_object_desc" => "Jasa Pelayanan Pelabuhan",
                    "tax_object_code" => "24-104-57",
                    "amount" => 0.02,
                    "amount_non_npwp" => 0.04,
                    "name" => "PPH23"
                ],
                [
                    "tax_object_desc" => "Jasa Pengangkutan Melalui Jalur Pipa",
                    "tax_object_code" => "24-104-58",
                    "amount" => 0.02,
                    "amount_non_npwp" => 0.04,
                    "name" => "PPH23"
                ],
                [
                    "tax_object_desc" => "Jasa Pengelolaan Penitipan Anak",
                    "tax_object_code" => "24-104-59",
                    "amount" => 0.02,
                    "amount_non_npwp" => 0.04,
                    "name" => "PPH23"
                ],
                [
                    "tax_object_desc" => "Jasa Pelatihan dan\/atau Kursus",
                    "tax_object_code" => "24-104-60",
                    "amount" => 0.02,
                    "amount_non_npwp" => 0.04,
                    "name" => "PPH23"
                ],
                [
                    "tax_object_desc" => "Jasa Pengiriman dan Pengisian Uang Ke ATM",
                    "tax_object_code" => "24-104-61",
                    "amount" => 0.02,
                    "amount_non_npwp" => 0.04,
                    "name" => "PPH23"
                ],
                [
                    "tax_object_desc" => "Jasa Sertifikasi",
                    "tax_object_code" => "24-104-62",
                    "amount" => 0.02,
                    "amount_non_npwp" => 0.04,
                    "name" => "PPH23"
                ],
                [
                    "tax_object_desc" => "Jasa Survey",
                    "tax_object_code" => "24-104-63",
                    "amount" => 0.02,
                    "amount_non_npwp" => 0.04,
                    "name" => "PPH23"
                ],
                [
                    "tax_object_desc" => "Jasa Tester",
                    "tax_object_code" => "24-104-64",
                    "amount" => 0.02,
                    "amount_non_npwp" => 0.04,
                    "name" => "PPH23"
                ],
                [
                    "tax_object_desc" => "Jasa Selain Jasa-Jasa Tersebut di Atas yang Pembayarannya Dibebankan pada APBN (Anggaran Pendapatan dan Belanja Negara) Atau APBD (Anggaran Pendapatan dan Belanja Daerah).",
                    "tax_object_code" => "24-104-65",
                    "amount" => 0.02,
                    "amount_non_npwp" => 0.04,
                    "name" => "PPH23"
                ],
                [
                    "tax_object_desc" => "Jasa Penyelenggaraan Layanan Transaksi Pembayaran Terkait dengan Distribusi Token Oleh Penyelenggara Distribusi",
                    "tax_object_code" => "24-104-66",
                    "amount" => 0.02,
                    "amount_non_npwp" => 0.04,
                    "name" => "PPH23"
                ],
                [
                    "tax_object_desc" => "Jasa Pemasaran dengan Media Voucer Oleh Penyelenggara Voucer",
                    "tax_object_code" => "24-104-67",
                    "amount" => 0.02,
                    "amount_non_npwp" => 0.04,
                    "name" => "PPH23"
                ],
                [
                    "tax_object_desc" => "Jasa Penyelenggaraan Layanan Transaksi Pembayaran Terkait dengan Distribusi Voucer Oleh Penyelenggara Voucer dan Penyelenggara Distribusi",
                    "tax_object_code" => "24-104-68",
                    "amount" => 0.02,
                    "amount_non_npwp" => 0.04,
                    "name" => "PPH23"
                ],
                [
                    "tax_object_desc" => "Jasa Penyelenggaraan Program Loyalitas dan Penghargaan Pelanggan (Consumer Loyalty\/Reward Program) Oleh Penyelenggara Voucer",
                    "tax_object_code" => "24-104-69",
                    "amount" => 0.02,
                    "amount_non_npwp" => 0.04,
                    "name" => "PPH23"
                ],
                [
                    "tax_object_desc" => "Bunga Obligasi yang Diterima Wajib Pajak Dalam Negeri dan Bentuk Usaha Tetap",
                    "tax_object_code" => "28-401-03",
                    "amount" => 0,
                    "amount_non_npwp" => 0,
                    "name" => "PPH4-2"
                ],
                [
                    "tax_object_desc" => "Persewaan Tanah dan\/atau Bangunan",
                    "tax_object_code" => "28-403-02",
                    "amount" => 0.1,
                    "amount_non_npwp" => 0.1,
                    "name" => "PPH4-2"
                ],
                [
                    "tax_object_desc" => "Hadiah Undian (yang diterima Wajib Pajak dalam negeri)",
                    "tax_object_code" => "28-405-01",
                    "amount" => 0.25,
                    "amount_non_npwp" => 0.25,
                    "name" => "PPH4-2"
                ],
                [
                    "tax_object_desc" => "Hadiah Undian (yang diterima Wajib Pajak luar negeri)",
                    "tax_object_code" => "28-405-02",
                    "amount" => 0.25,
                    "amount_non_npwp" => 0.25,
                    "name" => "PPH4-2"
                ],
                [
                    "tax_object_desc" => "Perencanaan Konstruksi (Dengan Kualifikasi Usaha)",
                    "tax_object_code" => "28-409-08",
                    "amount" => 0,
                    "amount_non_npwp" => 0,
                    "name" => "PPH4-2"
                ],
                [
                    "tax_object_desc" => "Perencanaan Konstruksi (Tanpa Kualifikasi Usaha)",
                    "tax_object_code" => "28-409-09",
                    "amount" => 0,
                    "amount_non_npwp" => 0,
                    "name" => "PPH4-2"
                ],
                [
                    "tax_object_desc" => "Pelaksanaan Konstruksi (Kualifikasi Usaha Kecil)",
                    "tax_object_code" => "28-409-10",
                    "amount" => 0,
                    "amount_non_npwp" => 0,
                    "name" => "PPH4-2"
                ],
                [
                    "tax_object_desc" => "Pelaksanaan Konstruksi (Kualifikasi Usaha Menengah dan Besar)",
                    "tax_object_code" => "28-409-11",
                    "amount" => 0,
                    "amount_non_npwp" => 0,
                    "name" => "PPH4-2"
                ],
                [
                    "tax_object_desc" => "Pelaksanaan Konstruksi (Tanpa Kualifikasi Usaha)",
                    "tax_object_code" => "28-409-12",
                    "amount" => 0,
                    "amount_non_npwp" => 0,
                    "name" => "PPH4-2"
                ],
                [
                    "tax_object_desc" => "Pengawasan Konstruksi (Dengan Kualifikasi Usaha)",
                    "tax_object_code" => "28-409-13",
                    "amount" => 0,
                    "amount_non_npwp" => 0,
                    "name" => "PPH4-2"
                ],
                [
                    "tax_object_desc" => "Pengawasan Konstruksi (Tanpa Kualifikasi Usaha)",
                    "tax_object_code" => "28-409-14",
                    "amount" => 0,
                    "amount_non_npwp" => 0,
                    "name" => "PPH4-2"
                ],
                [
                    "tax_object_desc" => "Bunga Simpanan yang Dibayarkan oleh Koperasi kepada Anggota Wajib Pajak Orang Pribadi (bunga sampai dengan Rp240.000,00)",
                    "tax_object_code" => "28-417-01",
                    "amount" => 0,
                    "amount_non_npwp" => 0,
                    "name" => "PPH4-2"
                ],
                [
                    "tax_object_desc" => "Bunga Simpanan yang Dibayarkan oleh Koperasi kepada Anggota Wajib Pajak Orang Pribadi (bunga di atas Rp240.000,00)",
                    "tax_object_code" => "28-417-02",
                    "amount" => 0,
                    "amount_non_npwp" => 0,
                    "name" => "PPH4-2"
                ],
                [
                    "tax_object_desc" => "Dividen yang Diterima\/Diperoleh Wajib Pajak Orang Pribadi Dalam Negeri",
                    "tax_object_code" => "28-419-01",
                    "amount" => 0.1,
                    "amount_non_npwp" => 0.1,
                    "name" => "PPH4-2"
                ],
                [
                    "tax_object_desc" => "Transaksi dengan Wajib Pajak yang menggunakan tarif Peraturan Pemerintah Nomor 23 Tahun 2018",
                    "tax_object_code" => "28-423-01",
                    "amount" => 0.005,
                    "amount_non_npwp" => 0.005,
                    "name" => "PPH4-2"
                ],
                [
                    "tax_object_desc" => "Uplift Hulu Migas",
                    "tax_object_code" => "28-421-01",
                    "amount" => 0,
                    "amount_non_npwp" => 0,
                    "name" => "PPH4-2"
                ],
                [
                    "tax_object_desc" => "Participating Interest Eksplorasi Hulu Migas",
                    "tax_object_code" => "28-421-02",
                    "amount" => 0,
                    "amount_non_npwp" => 0,
                    "name" => "PPH4-2"
                ],
                [
                    "tax_object_desc" => "Participating Interest Eksploitasi Hulu Migas",
                    "tax_object_code" => "28-421-03",
                    "amount" => 0,
                    "amount_non_npwp" => 0,
                    "name" => "PPH4-2"
                ],
                [
                    "tax_object_desc" => "Penghasilan yang Diterima atau Diperoleh Sehubungan dengan Kerja Sama dengan Lembaga Pengelola Investasi (LPI)",
                    "tax_object_code" => "28-499-02",
                    "amount" => 0,
                    "amount_non_npwp" => 0,
                    "name" => "PPH4-2"
                ],
                [
                    "tax_object_desc" => "Pengalihan Hak atas Tanah dan\/atau Bangunan",
                    "tax_object_code" => "28-402-01",
                    "amount" => 0,
                    "amount_non_npwp" => 0,
                    "name" => "PPH4-2"
                ],
                [
                    "tax_object_desc" => "Pengalihan Rumah Sederhana dan Rumah Susun Sederhana yang Dilakukan oleh WP yang Usaha Pokoknya Mengalihkan Hak atas Tanah dan\/atau Bangunan",
                    "tax_object_code" => "28-402-02",
                    "amount" => 0,
                    "amount_non_npwp" => 0,
                    "name" => "PPH4-2"
                ],
                [
                    "tax_object_desc" => "Pengalihan Hak atas Tanah dan\/atau Bangunan kepada Pemerintah, BUMN yang Mendapat Penugasan Khusus dari Pemerintah, atau BUMD yang Mendapat Penugasan Khusus dari Kepala Daerah, sesuai UU mengenai Pengadaan Tanah bagi Pembangunan untuk Kepentingan Umum",
                    "tax_object_code" => "28-402-03",
                    "amount" => 0,
                    "amount_non_npwp" => 0,
                    "name" => "PPH4-2"
                ],
                [
                    "tax_object_desc" => "Perencanaan Konstruksi (Dengan Kualifikasi Usaha)",
                    "tax_object_code" => "28-409-01",
                    "amount" => 0,
                    "amount_non_npwp" => 0,
                    "name" => "PPH4-2"
                ],
                [
                    "tax_object_desc" => "Perencanaan Konstruksi (Tanpa Kualifikasi Usaha)",
                    "tax_object_code" => "28-409-02",
                    "amount" => 0,
                    "amount_non_npwp" => 0,
                    "name" => "PPH4-2"
                ],
                [
                    "tax_object_desc" => "Pelaksanaan Konstruksi (Kualifikasi Usaha Kecil)",
                    "tax_object_code" => "28-409-03",
                    "amount" => 0,
                    "amount_non_npwp" => 0,
                    "name" => "PPH4-2"
                ],
                [
                    "tax_object_desc" => "Pelaksanaan Konstruksi (Kualifikasi Usaha Menengah dan Besar)",
                    "tax_object_code" => "28-409-04",
                    "amount" => 0,
                    "amount_non_npwp" => 0,
                    "name" => "PPH4-2"
                ],
                [
                    "tax_object_desc" => "Pelaksanaan Konstruksi (Tanpa Kualifikasi Usaha)",
                    "tax_object_code" => "28-409-05",
                    "amount" => 0,
                    "amount_non_npwp" => 0,
                    "name" => "PPH4-2"
                ],
                [
                    "tax_object_desc" => "Pengawasan Konstruksi (Dengan Kualifikasi Usaha)",
                    "tax_object_code" => "28-409-06",
                    "amount" => 0,
                    "amount_non_npwp" => 0,
                    "name" => "PPH4-2"
                ],
                [
                    "tax_object_desc" => "Pengawasan Konstruksi (Tanpa Kualifikasi Usaha)",
                    "tax_object_code" => "28-409-07",
                    "amount" => 0,
                    "amount_non_npwp" => 0,
                    "name" => "PPH4-2"
                ],
                [
                    "tax_object_desc" => "Persewaan Tanah dan\/atau Bangunan",
                    "tax_object_code" => "28-403-01",
                    "amount" => 0,
                    "amount_non_npwp" => 0,
                    "name" => "PPH4-2"
                ],
                [
                    "tax_object_desc" => "Participating Interest Ekplorasi Hulu Migas",
                    "tax_object_code" => "28-421-04",
                    "amount" => 0,
                    "amount_non_npwp" => 0,
                    "name" => "PPH4-2"
                ],
                [
                    "tax_object_desc" => "Participating Interest Eksploitasi Hulu Migas",
                    "tax_object_code" => "28-421-05",
                    "amount" => 0,
                    "amount_non_npwp" => 0,
                    "name" => "PPH4-2"
                ],
                [
                    "tax_object_desc" => "Pekerjaan Konstruksi yang Dilakukan oleh Penyedia Jasa yang Memiliki Sertifikat Badan Usaha Kualifikasi Kecil atau Sertifikat Kompetensi Kerja untuk Usaha Orang Perseorangan",
                    "tax_object_code" => "28-409-22",
                    "amount" => 0.0175,
                    "amount_non_npwp" => 0.0175,
                    "name" => "PPH4-2"
                ],
                [
                    "tax_object_desc" => "Pekerjaan Konstruksi yang Dilakukan oleh Penyedia Jasa yang Tidak Memiliki Sertifikat Badan Usaha Atau Sertifikat Kompetensi Kerja untuk Usaha Orang Perseorangan",
                    "tax_object_code" => "28-409-23",
                    "amount" => 0.04,
                    "amount_non_npwp" => 0.04,
                    "name" => "PPH4-2"
                ],
                [
                    "tax_object_desc" => "Pekerjaan Konstruksi yang Dilakukan oleh Penyedia Jasa yang Memiliki Sertifikat Selain Sertifikat Badan Usaha Kualifikasi Kecil atau Sertifikat Kompetensi Kerja untuk Usaha Orang Perseorangan",
                    "tax_object_code" => "28-409-24",
                    "amount" => 0.0265,
                    "amount_non_npwp" => 0.0265,
                    "name" => "PPH4-2"
                ],
                [
                    "tax_object_desc" => "Pekerjaan Konstruksi Terintegrasi yang Dilakukan oleh Penyedia Jasa yang Memiliki Sertifikat Badan Usaha",
                    "tax_object_code" => "28-409-25",
                    "amount" => 0.0265,
                    "amount_non_npwp" => 0.0265,
                    "name" => "PPH4-2"
                ],
                [
                    "tax_object_desc" => "Pekerjaan Konstruksi Terintegrasi yang Dilakukan oleh Penyedia Jasa yang Tidak Memiliki Sertifikat Badan Usaha",
                    "tax_object_code" => "28-409-26",
                    "amount" => 0.04,
                    "amount_non_npwp" => 0.04,
                    "name" => "PPH4-2"
                ],
                [
                    "tax_object_desc" => "Jasa Konsultansi Konstruksi yang Dilakukan oleh Penyedia Jasa yang Memiliki Sertifikat Badan Usaha atau Sertifikat Kompetensi Kerja untuk Usaha Orang Perseorangan",
                    "tax_object_code" => "28-409-27",
                    "amount" => 0.035,
                    "amount_non_npwp" => 0.035,
                    "name" => "PPH4-2"
                ],
                [
                    "tax_object_desc" => "Jasa Konsultansi Konstruksi yang Dilakukan oleh Penyedia Jasa yang Tidak Memiliki Sertifikat Badan Usaha atau Sertifikat Kompetensi Kerja untuk Usaha Orang Perseorangan",
                    "tax_object_code" => "28-409-28",
                    "amount" => 0.06,
                    "amount_non_npwp" => 0.06,
                    "name" => "PPH4-2"
                ],
                [
                    "tax_object_desc" => "Dividen (PPh Pasal 26)",
                    "tax_object_code" => "27-101-01",
                    "amount" => 0.2,
                    "amount_non_npwp" => 0.2,
                    "name" => "PPH26"
                ],
                [
                    "tax_object_desc" => "Bunga Selain Bunga Obligasi (PPh Pasal 26)",
                    "tax_object_code" => "27-102-01",
                    "amount" => 0.2,
                    "amount_non_npwp" => 0.2,
                    "name" => "PPH26"
                ],
                [
                    "tax_object_desc" => "Royalti (PPh Pasal 26)",
                    "tax_object_code" => "27-103-01",
                    "amount" => 0.2,
                    "amount_non_npwp" => 0.2,
                    "name" => "PPH26"
                ],
                [
                    "tax_object_desc" => "Sewa dan Penghasilan Lain Sehubungan dengan Penggunaan Harta (PPh Pasal 26)",
                    "tax_object_code" => "27-100-01",
                    "amount" => 0.2,
                    "amount_non_npwp" => 0.2,
                    "name" => "PPH26"
                ],
                [
                    "tax_object_desc" => "Imbalan Sehubungan dengan Jasa, Pekerjaan dan Kegiatan (PPh Pasal 26)",
                    "tax_object_code" => "27-104-01",
                    "amount" => 0.2,
                    "amount_non_npwp" => 0.2,
                    "name" => "PPH26"
                ],
                [
                    "tax_object_desc" => "Hadiah dan Penghargaan (PPh Pasal 26)",
                    "tax_object_code" => "27-100-02",
                    "amount" => 0.2,
                    "amount_non_npwp" => 0.2,
                    "name" => "PPH26"
                ],
                [
                    "tax_object_desc" => "Premi Swap dan Transaksi Lindung Nilai Lainnya (PPh Pasal 26)",
                    "tax_object_code" => "27-102-02",
                    "amount" => 0,
                    "amount_non_npwp" => 0,
                    "name" => "PPH26"
                ],
                [
                    "tax_object_desc" => "Pensiun dan Pembayaran Berkala Lainnya",
                    "tax_object_code" => "27-100-03",
                    "amount" => 0,
                    "amount_non_npwp" => 0,
                    "name" => "PPH26"
                ],
                [
                    "tax_object_desc" => "Keuntungan Karena Pembebasan Utang (PPh Pasal 26)",
                    "tax_object_code" => "27-100-04",
                    "amount" => 0,
                    "amount_non_npwp" => 0,
                    "name" => "PPH26"
                ],
                [
                    "tax_object_desc" => "Penghasilan Dari Penjualan atau Pengalihan Harta di Indonesia (PPh Pasal 26)",
                    "tax_object_code" => "27-100-05",
                    "amount" => 0,
                    "amount_non_npwp" => 0,
                    "name" => "PPH26"
                ],
                [
                    "tax_object_desc" => "Premi Asuransi\/Reasuransi (PPh Pasal 26)",
                    "tax_object_code" => "27-100-06",
                    "amount" => 0,
                    "amount_non_npwp" => 0,
                    "name" => "PPH26"
                ],
                [
                    "tax_object_desc" => "Penghasilan Kena Pajak BUT Setelah Pajak (PPh Pasal 26)",
                    "tax_object_code" => "27-105-01",
                    "amount" => 0,
                    "amount_non_npwp" => 0,
                    "name" => "PPH26"
                ],
                [
                    "tax_object_desc" => "Pembayaran atas Pembelian Barang dan\/atau Bahan untuk Kegiatan Usahanya oleh BUMN\/Badan Usaha Tertentu",
                    "tax_object_code" => "22-100-06",
                    "amount" => 0,
                    "amount_non_npwp" => 0,
                    "name" => "PPH22"
                ],
                [
                    "tax_object_desc" => "Pembayaran atas Pembelian Barang dan\/atau Bahan untuk Kegiatan Usahanya oleh BUMN\/Badan Usaha Tertentu",
                    "tax_object_code" => "22-900-01",
                    "amount" => 0,
                    "amount_non_npwp" => 0,
                    "name" => "PPH22"
                ],
                [
                    "tax_object_desc" => "Penjualan Hasil Produksi Kepada Distributor di Dalam Negeri oleh Badan Usaha\/Industri Tertentu (Industri Semen)",
                    "tax_object_code" => "22-100-07",
                    "amount" => 0,
                    "amount_non_npwp" => 0,
                    "name" => "PPH22"
                ],
                [
                    "tax_object_desc" => "Penjualan Hasil Produksi Kepada Distributor di Dalam Negeri oleh Badan Usaha\/Industri Tertentu (Industri Baja)",
                    "tax_object_code" => "22-100-08",
                    "amount" => 0,
                    "amount_non_npwp" => 0,
                    "name" => "PPH22"
                ],
                [
                    "tax_object_desc" => "Penjualan Hasil Produksi Kepada Distributor di Dalam Negeri oleh Badan Usaha\/Industri Tertentu (Industri Otomotif)",
                    "tax_object_code" => "22-100-09",
                    "amount" => 0,
                    "amount_non_npwp" => 0,
                    "name" => "PPH22"
                ],
                [
                    "tax_object_desc" => "Penjualan Hasil Produksi Kepada Distributor di Dalam Negeri oleh Badan Usaha\/Industri Tertentu (Industri Farmasi)",
                    "tax_object_code" => "22-100-10",
                    "amount" => 0,
                    "amount_non_npwp" => 0,
                    "name" => "PPH22"
                ],
                [
                    "tax_object_desc" => "Penjualan Hasil Produksi Kepada Distributor di Dalam Negeri oleh Badan Usaha\/Industri Tertentu (industri Kertas)",
                    "tax_object_code" => "22-100-11",
                    "amount" => 0,
                    "amount_non_npwp" => 0,
                    "name" => "PPH22"
                ],
                [
                    "tax_object_desc" => "Penjualan Kendaraan Bermotor di Dalam Negeri oleh ATPM, APM dan Importir Umum Kendaraan Bermotor",
                    "tax_object_code" => "22-100-12",
                    "amount" => 0,
                    "amount_non_npwp" => 0,
                    "name" => "PPH22"
                ],
                [
                    "tax_object_desc" => "Pembelian oleh Badan Usaha Berupa Komoditas Tambang Batubara, Mineral Logam dan Mineral Bukan Logam dari Badan atau Orang Pribadi Pemegang IUP",
                    "tax_object_code" => "22-100-13",
                    "amount" => 0,
                    "amount_non_npwp" => 0,
                    "name" => "PPH22"
                ],
                [
                    "tax_object_desc" => "Penjualan Emas Batangan di Dalam Negeri oleh Badan Usaha",
                    "tax_object_code" => "22-100-14",
                    "amount" => 0,
                    "amount_non_npwp" => 0,
                    "name" => "PPH22"
                ],
                [
                    "tax_object_desc" => "Pembelian Bahan Hasil Kehutanan yang Belum Melalui Proses Industri Manufaktur, untuk Keperluan Industrinya\/Ekspornya oleh Badan Usaha Industri\/Eksportir",
                    "tax_object_code" => "22-100-15",
                    "amount" => 0,
                    "amount_non_npwp" => 0,
                    "name" => "PPH22"
                ],
                [
                    "tax_object_desc" => "Pembelian Bahan Hasil Perkebunan yang Belum Melalui Proses Industri Manufaktur, untuk Keperluan Industrinya\/Ekspornya Oleh Badan Usaha Industri\/Eksportir",
                    "tax_object_code" => "22-100-16",
                    "amount" => 0,
                    "amount_non_npwp" => 0,
                    "name" => "PPH22"
                ],
                [
                    "tax_object_desc" => "Pembelian Bahan Hasil Pertanian yang Belum Melalui Proses Industri Manufaktur, untuk Keperluan Industrinya\/Ekspornya Oleh Badan Usaha Industri\/Eksportir",
                    "tax_object_code" => "22-100-17",
                    "amount" => 0,
                    "amount_non_npwp" => 0,
                    "name" => "PPH22"
                ],
                [
                    "tax_object_desc" => "Pembelian Bahan Hasil Peternakan yang Belum Melalui Proses Industri Manufaktur, untuk Keperluan Industrinya\/Ekspornya Oleh Badan Usaha Industri\/Eksportir",
                    "tax_object_code" => "22-100-18",
                    "amount" => 0,
                    "amount_non_npwp" => 0,
                    "name" => "PPH22"
                ],
                [
                    "tax_object_desc" => "Pembelian Bahan Hasil Perikanan yang Belum Melalui Proses Industri Manufaktur, untuk Keperluan Industrinya\/Ekspornya Oleh Badan Usaha Industri\/Eksportir",
                    "tax_object_code" => "22-100-19",
                    "amount" => 0,
                    "amount_non_npwp" => 0,
                    "name" => "PPH22"
                ],
                [
                    "tax_object_desc" => "Penjualan BBM oleh Pertamina atau Anak Perusahaan Pertamina Kepada SPBU\/Agen\/Penyalur (Final)",
                    "tax_object_code" => "22-401-01",
                    "amount" => 0,
                    "amount_non_npwp" => 0,
                    "name" => "PPH22"
                ],
                [
                    "tax_object_desc" => "Penjualan BBM oleh Pertamina atau Anak Perusahaan Pertamina Kepada Selain SPBU\/Agen\/Penyalur (Tidak Final)",
                    "tax_object_code" => "22-100-20",
                    "amount" => 0,
                    "amount_non_npwp" => 0,
                    "name" => "PPH22"
                ],
                [
                    "tax_object_desc" => "Penjualan BBM oleh Badan Usaha Selain Pertamina atau Anak Perusahaan Pertamina Kepada SPBU\/Agen\/Penyalur (Final)",
                    "tax_object_code" => "22-401-02",
                    "amount" => 0,
                    "amount_non_npwp" => 0,
                    "name" => "PPH22"
                ],
                [
                    "tax_object_desc" => "Penjualan BBM oleh Badan Usaha Selain Pertamina atau Anak Perusahaan Pertamina Kepada Selain SPBU\/Agen\/Penyalur (Tidak Final)",
                    "tax_object_code" => "22-100-21",
                    "amount" => 0,
                    "amount_non_npwp" => 0,
                    "name" => "PPH22"
                ],
                [
                    "tax_object_desc" => "Penjualan Pelumas oleh Importir\/Produsen",
                    "tax_object_code" => "22-100-22",
                    "amount" => 0,
                    "amount_non_npwp" => 0,
                    "name" => "PPH22"
                ],
                [
                    "tax_object_desc" => "Penjualan Pulsa dan Kartu Perdana oleh Penyelenggara Distribusi Tingkat Kedua",
                    "tax_object_code" => "22-100-23",
                    "amount" => 0,
                    "amount_non_npwp" => 0,
                    "name" => "PPH22"
                ],
                [
                    "tax_object_desc" => "Penjualan BBG oleh Produsen\/Importir Kepada Selain SPBU\/Agen\/Penyalur (Tidak Final)",
                    "tax_object_code" => "22-100-24",
                    "amount" => 0,
                    "amount_non_npwp" => 0,
                    "name" => "PPH22"
                ],
                [
                    "tax_object_desc" => "Penjualan BBG oleh produsen\/importir Kepada SPBU\/Agen\/Penyalur (Final)",
                    "tax_object_code" => "22-401-03",
                    "amount" => 0,
                    "amount_non_npwp" => 0,
                    "name" => "PPH22"
                ],
                [
                    "tax_object_desc" => "Penjualan Barang yang Tergolong Sangat Mewah",
                    "tax_object_code" => "22-403-01",
                    "amount" => 0,
                    "amount_non_npwp" => 0,
                    "name" => "PPH22"
                ],
                [
                    "tax_object_desc" => "Penjualan Barang yang Tergolong Sangat Mewah Untuk Rumah Beserta Tanahnya, Apartemen, Kondominium dan Sejenisnya",
                    "tax_object_code" => "22-403-02",
                    "amount" => 0,
                    "amount_non_npwp" => 0,
                    "name" => "PPH22"
                ],
                [
                    "tax_object_desc" => "Ekspor Komoditas Tambang Batubara, Mineral Logam, dan Mineral Bukan Logam yang Dilakukan Oleh Eksportir, Kecuali WP yang Terikat Dalam PKP2B dan KK",
                    "tax_object_code" => "22-404-01",
                    "amount" => 0,
                    "amount_non_npwp" => 0,
                    "name" => "PPH22"
                ],
                [
                    "tax_object_desc" => "Impor yang Dipungut Ditjen Bea dan Cukai yang Dikenakan tarif 10%",
                    "tax_object_code" => "23-100-01",
                    "amount" => 0,
                    "amount_non_npwp" => 0,
                    "name" => "PPH22"
                ],
                [
                    "tax_object_desc" => "Impor yang Dipungut Ditjen Bea dan Cukai yang Dikenakan tarif 7,5%",
                    "tax_object_code" => "23-100-02",
                    "amount" => 0,
                    "amount_non_npwp" => 0,
                    "name" => "PPH22"
                ],
                [
                    "tax_object_desc" => "Impor yang Dipungut Ditjen Bea dan Cukai yang Dikenakan tarif 0,5%",
                    "tax_object_code" => "23-100-03",
                    "amount" => 0,
                    "amount_non_npwp" => 0,
                    "name" => "PPH22"
                ],
                [
                    "tax_object_desc" => "Impor yang Dipungut Ditjen Bea dan Cukai atas Importir\/Pemilik Barang yang Memiliki API",
                    "tax_object_code" => "23-100-04",
                    "amount" => 0,
                    "amount_non_npwp" => 0,
                    "name" => "PPH22"
                ],
                [
                    "tax_object_desc" => "Impor yang Dipungut Ditjen Bea dan Cukai atas Importir\/Pemilik Barang yang Tidak Memiliki API",
                    "tax_object_code" => "23-100-05",
                    "amount" => 0,
                    "amount_non_npwp" => 0,
                    "name" => "PPH22"
                ],
                [
                    "tax_object_desc" => "Imbalan yang Diterima\/Diperoleh Sehubungan dengan Pengangkutan Orang dan\/atau Barang Termasuk Penyewaan Kapal Laut Oleh Perusahaan Pelayaran Dalam Negeri",
                    "tax_object_code" => "28-410-01",
                    "amount" => 0,
                    "amount_non_npwp" => 0,
                    "name" => "PPH15"
                ],
                [
                    "tax_object_desc" => "Imbalan yang Dibayarkan\/Terutang kepada Perusahaan Pelayaran dan\/atau Penerbangan Luar Negeri Sehubungan dengan Pengangkutan Orang dan\/atau Barang (Selain Berdasarkan Perjanjian Charter)",
                    "tax_object_code" => "28-411-01",
                    "amount" => 0,
                    "amount_non_npwp" => 0,
                    "name" => "PPH15"
                ],
                [
                    "tax_object_desc" => "Penghasilan Wajib Pajak Luar Negeri yang Mempunyai Kantor Perwakilan Dagang di Indonesia",
                    "tax_object_code" => "28-413-01",
                    "amount" => 0,
                    "amount_non_npwp" => 0,
                    "name" => "PPH15"
                ],
                [
                    "tax_object_desc" => "Penghasilan Wajib Pajak yang Melakukan Kegiatan Usaha Jasa Maklon (Contract Manufacturing) Internasional di Bidang Produksi Mainan Anak-Anak",
                    "tax_object_code" => "28-499-01",
                    "amount" => 0,
                    "amount_non_npwp" => 0,
                    "name" => "PPH15"
                ],
                [
                    "tax_object_desc" => "Imbalan yang Dibayarkan\/Terutang kepada Perusahaan Pelayaran Dalam Negeri",
                    "tax_object_code" => "28-410-02",
                    "amount" => 0,
                    "amount_non_npwp" => 0,
                    "name" => "PPH15"
                ],
                [
                    "tax_object_desc" => "Imbalan Charter Kapal Laut dan\/atau Pesawat Udara yang Dibayarkan\/Terutang kepada Perusahaan Pelayaran dan\/atau Penerbangan Luar Negeri melalui BUT di Indonesia",
                    "tax_object_code" => "28-411-02",
                    "amount" => 0,
                    "amount_non_npwp" => 0,
                    "name" => "PPH15"
                ],
                [
                    "tax_object_desc" => "Imbalan Charter Pesawat Udara yang Dibayarkan\/Terutang kepada Perusahaan Penerbangan Dalam Negeri oleh Pemotong Pajak",
                    "tax_object_code" => "29-101-01",
                    "amount" => 0,
                    "amount_non_npwp" => 0,
                    "name" => "PPH15"
                ],
                [
                    "tax_object_desc" => "Pegawai Tetap",
                    "tax_object_code" => "21-100-01",
                    "amount" => 0,
                    "amount_non_npwp" => 0,
                    "name" => "PPH21"
                ],
                [
                    "tax_object_desc" => "Penerima Pensiun",
                    "tax_object_code" => "21-100-02",
                    "amount" => 0,
                    "amount_non_npwp" => 0,
                    "name" => "PPH21"
                ],
                [
                    "tax_object_desc" => "Upah Pegawai Tidak Tetap atau Tenaga Kerja Lepas",
                    "tax_object_code" => "21-100-03",
                    "amount" => 0,
                    "amount_non_npwp" => 0,
                    "name" => "PPH21"
                ],
                [
                    "tax_object_desc" => "Imbalan Kepada Distributor Multi Level Marketing (MLM)",
                    "tax_object_code" => "21-100-04",
                    "amount" => 0,
                    "amount_non_npwp" => 0,
                    "name" => "PPH21"
                ],
                [
                    "tax_object_desc" => "Imbalan Kepada Petugas Dinas Luar Asuransi",
                    "tax_object_code" => "21-100-05",
                    "amount" => 0,
                    "amount_non_npwp" => 0,
                    "name" => "PPH21"
                ],
                [
                    "tax_object_desc" => "Imbalan Kepada Penjaja Barang Dagangan",
                    "tax_object_code" => "21-100-06",
                    "amount" => 0,
                    "amount_non_npwp" => 0,
                    "name" => "PPH21"
                ],
                [
                    "tax_object_desc" => "Imbalan Kepada Tenaga Ahli",
                    "tax_object_code" => "21-100-07",
                    "amount" => 0.025,
                    "amount_non_npwp" => 0.03,
                    "name" => "PPH21"
                ],
                [
                    "tax_object_desc" => "Imbalan Kepada Bukan Pegawai yang Menerima Penghasilan yang Bersifat Berkesinambungan",
                    "tax_object_code" => "21-100-08",
                    "amount" => 0.025,
                    "amount_non_npwp" => 0.03,
                    "name" => "PPH21"
                ],
                [
                    "tax_object_desc" => "Imbalan Kepada Bukan Pegawai yang Menerima Penghasilan yang Tidak Bersifat Berkesinambungan",
                    "tax_object_code" => "21-100-09",
                    "amount" => 0.025,
                    "amount_non_npwp" => 0.03,
                    "name" => "PPH21"
                ],
                [
                    "tax_object_desc" => "Honorarium atau Imbalan Kepada Anggota Dewan Komisaris atau Dewan Pengawas yang tidak Merangkap sebagai Pegawai Tetap",
                    "tax_object_code" => "21-100-10",
                    "amount" => 0,
                    "amount_non_npwp" => 0,
                    "name" => "PPH21"
                ],
                [
                    "tax_object_desc" => "Jasa Produksi, Tantiem, Bonus atau Imbalan Kepada Mantan Pegawai",
                    "tax_object_code" => "21-100-11",
                    "amount" => 0,
                    "amount_non_npwp" => 0,
                    "name" => "PPH21"
                ],
                [
                    "tax_object_desc" => "Penarikan Dana Pensiun oleh Pegawai",
                    "tax_object_code" => "21-100-12",
                    "amount" => 0,
                    "amount_non_npwp" => 0,
                    "name" => "PPH21"
                ],
                [
                    "tax_object_desc" => "Imbalan Kepada Peserta Kegiatan",
                    "tax_object_code" => "21-100-13",
                    "amount" => 0,
                    "amount_non_npwp" => 0,
                    "name" => "PPH21"
                ],
                [
                    "tax_object_desc" => "Objek PPh Pasal 21 Tidak Final Lainnya",
                    "tax_object_code" => "21-100-99",
                    "amount" => 0,
                    "amount_non_npwp" => 0,
                    "name" => "PPH21"
                ],
                [
                    "tax_object_desc" => "Imbalan sehubungan dengan jasa, pekerjaan dan kegiatan, hadiah dan penghargaan, pensiun dan pembayaran berkala lainnya yang dipotong PPh Pasal 26",
                    "tax_object_code" => "27-100-99",
                    "amount" => 0,
                    "amount_non_npwp" => 0,
                    "name" => "PPH21"
                ],
                [
                    "tax_object_desc" => "PPN",
                    "tax_object_code" => "PPN",
                    "amount" => 0.11,
                    "amount_non_npwp" => 0.11,
                    "name" => "PPN"
                ]
            ];

        // $user = User::first();
        // foreach (Business::get() ?? [] as $item) {
        //     $newData = collect($data)->map(function ($datum) use ($user, $item) {
        //         $datum['business_id'] = $item->id;
        //         $datum['created_by'] = $user->id;
        //         return $datum;
        //     })->toArray();
        // TaxRate::insert($newData);
        // }

        $ppn = [
            [
                "id" => '1',
                "tax_object_desc" => "PPN",
                "tax_object_code" => "PPN",
                "amount" => 0.11,
                "amount_non_npwp" => 0.11,
                "name" => "PPN",
                "coa_id" => 1582
            ]
        ];
        $updateTax =     [
            [
                "id" => '1',
                "name" => "PPN",
                "coa_id" => 1582
            ],
            [
                "id" => '2',
                "name" => "PPH21",
                "coa_id" => 1668
            ],
            [
                "id" => '3',
                "name" => "PPH23",
                "coa_id" => 1669
            ],
            [
                "id" => '4',
                "name" => "PPH23",
                "coa_id" => 1669
            ],
            [
                "id" => '5',
                "name" => "PPH23",
                "coa_id" => 1669
            ],
            [
                "id" => '6',
                "name" => "PPH23",
                "coa_id" => 1669
            ],
            [
                "id" => '7',
                "name" => "PPH23",
                "coa_id" => 1669
            ],
            [
                "id" => '8',
                "name" => "PPH23",
                "coa_id" => 1669
            ],
            [
                "id" => '9',
                "name" => "PPH23",
                "coa_id" => 1669
            ],
            [
                "id" => '10',
                "name" => "PPH23",
                "coa_id" => 1669
            ],
            [
                "id" => '11',
                "name" => "PPH23",
                "coa_id" => 1669
            ],
            [
                "id" => '33',
                "name" => "PPH23",
                "coa_id" => 1669
            ],
            [
                "id" => '48',
                "name" => "PPH23",
                "coa_id" => 1669
            ],
            [
                "id" => '49',
                "name" => "PPH23",
                "coa_id" => 1669
            ],
            [
                "id" => '50',
                "name" => "PPH23",
                "coa_id" => 1669
            ],
            [
                "id" => '69',
                "name" => "PPH23",
                "coa_id" => 1669
            ],
            [
                "id" => '91',
                "name" => "PPH4-2",
                "coa_id" => 1670
            ],
            [
                "id" => '99',
                "name" => "PPH4-2",
                "coa_id" => 1670
            ],
            [
                "id" => '109',
                "name" => "PPH4-2",
                "coa_id" => 1670
            ],
            [
                "id" => '110',
                "name" => "PPH4-2",
                "coa_id" => 1670
            ],
            [
                "id" => '111',
                "name" => "PPH4-2",
                "coa_id" => 1670
            ],
            [
                "id" => '112',
                "name" => "PPH4-2",
                "coa_id" => 1670
            ],
            [
                "id" => '113',
                "name" => "PPH4-2",
                "coa_id" => 1670
            ],
            [
                "id" => '114',
                "name" => "PPH4-2",
                "coa_id" => 1670
            ],
            [
                "id" => '120',
                "name" => "PPH4-2",
                "coa_id" => 1669
            ],
        ];


        foreach ($updateTax as $item) {
            \DB::table('tax_rates')
                ->where('id', $item['id'])
                ->update([
                    'coa_id' => $item['coa_id']
                    // 'amount' => $item['amount'],
                    // 'amount_non_npwp' => $item['amount_non_npwp'],
                ]);
        }
    }
}
