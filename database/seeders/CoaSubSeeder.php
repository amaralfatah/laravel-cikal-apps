<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Modules\Accounting\Entities\BusinessLocation;
use Modules\Accounting\Entities\ChartOfAccount;
use Modules\Accounting\Entities\CoaSub;

class CoaSubSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {


        $lebakBulus =
            [
            [
                "gl_code" => "60-10-01-00",
                "entity_type" => "YAYASAN",
                "name" => "Guest Speaker, kebutuhan program,"
            ],
            [
                "gl_code" => "60-10-02-00",
                "entity_type" => "YAYASAN",
                "name" => "Exhibition,"
            ],
            [
                "gl_code" => "60-10-04-00",
                "entity_type" => "YAYASAN",
                "name" => "biaya pendaftaran lomba, sensory profile, allowance guru"
            ],
            [
                "gl_code" => "60-10-07-00",
                "entity_type" => "YAYASAN",
                "name" => "pembayaran vendor (taekwondo 376.000/anak)"
            ],
            [
                "gl_code" => "60-10-09-00",
                "entity_type" => "YAYASAN",
                "name" => "buku yang baru tersedia di MRC dengan rasio 1:7
COA MRC mencakup : Laundry bantal dan boneka, teaching aids, ATK (tali rami, sampul plastik, dll), pembelian buku/anak 100rb"
            ],
            [
                "gl_code" => "60-10-11-00",
                "entity_type" => "YAYASAN",
                "name" => "in school workshop, training dengan KK, other workshop (ANPS, Toodle,training with Dr Tan,etc)"
            ],
            [
                "gl_code" => "60-10-18-00",
                "entity_type" => "YAYASAN",
                "name" => "kertas, pensil, spidol, buku tulis, kertas karton, kertas asturo, dll"
            ],
            [
                "gl_code" => "60-10-20-00",
                "entity_type" => "YAYASAN",
                "name" => "Sentra Vaksin"
            ],
            [
                "gl_code" => "60-10-20-00",
                "entity_type" => "YAYASAN",
                "name" => "Pengadaan Vaksin (BIAS, Obat Cacing, Vit A, konsumsi tenaga medis)"
            ],
            [
                "gl_code" => "60-10-20-00",
                "entity_type" => "YAYASAN",
                "name" => "Pengobatan RS"
            ],
            [
                "gl_code" => "60-10-21-00",
                "entity_type" => "YAYASAN",
                "name" => "PYP Annual Fee"
            ],
            [
                "gl_code" => "60-10-21-00",
                "entity_type" => "YAYASAN",
                "name" => "Kontribusi acara kedinasan - PMI, perayaan hari besar"
            ],
            [
                "gl_code" => "60-10-21-00",
                "entity_type" => "YAYASAN",
                "name" => "Visitasi Pengawas"
            ],
            [
                "gl_code" => "60-10-21-00",
                "entity_type" => "YAYASAN",
                "name" => "Izin operasional  (pindah lokasi)"
            ],
            [
                "gl_code" => "60-10-21-00",
                "entity_type" => "YAYASAN",
                "name" => "LMS sekolah.mu (40.000/bulan,138 murid)"
            ],
            [
                "gl_code" => "60-10-21-00",
                "entity_type" => "YAYASAN",
                "name" => "Iuran Gugus"
            ],
            [
                "gl_code" => "60-10-21-00",
                "entity_type" => "YAYASAN",
                "name" => "ANPS Institutional Membership"
            ],
            [
                "gl_code" => "60-10-21-00",
                "entity_type" => "YAYASAN",
                "name" => "PYP Dunia membership"
            ],
            [
                "gl_code" => "60-10-21-00",
                "entity_type" => "YAYASAN",
                "name" => "SKTB"
            ],
            [
                "gl_code" => "60-10-21-00",
                "entity_type" => "YAYASAN",
                "name" => "KOSP"
            ],
            [
                "gl_code" => "60-10-21-00",
                "entity_type" => "YAYASAN",
                "name" => "ANBK kelas 5 ( Konsumsi, transport pengawas silang, dll)"
            ],
            [
                "gl_code" => "60-10-21-00",
                "entity_type" => "YAYASAN",
                "name" => "Iuran gudep pramuka"
            ],
            [
                "gl_code" => "60-10-21-00",
                "entity_type" => "YAYASAN",
                "name" => "Akreditasi"
            ],
            [
                "gl_code" => "60-10-21-00",
                "entity_type" => "YAYASAN",
                "name" => "Kunjungan tamu dinas"
            ],
            [
                "gl_code" => "60-10-21-00",
                "entity_type" => "YAYASAN",
                "name" => "Pengurusan mutasi, rapat wilayah"
            ],
            [
                "gl_code" => "60-10-21-00",
                "entity_type" => "YAYASAN",
                "name" => "ATK (amplop, kertas berlogo, materai, dll)"
            ],
            [
                "gl_code" => "60-10-09-00",
                "entity_type" => "YAYASAN",
                "name" => "Annual Printed Subscription
Langganan Majalah (natgeo, bobo, bee magazine)"
            ],
            [
                "gl_code" => "60-10-09-00",
                "entity_type" => "YAYASAN",
                "name" => "ATK (tali rami,label buku,sampul plastik , dll)"
            ],
            [
                "gl_code" => "60-10-09-00",
                "entity_type" => "YAYASAN",
                "name" => "Annual Digital Subscription (education.com, book creator, brain pop, dll)"
            ],
            [
                "gl_code" => "60-10-09-00",
                "entity_type" => "YAYASAN",
                "name" => "E-book ( RAZ Kids)"
            ],
            [
                "gl_code" => "60-10-09-00",
                "entity_type" => "YAYASAN",
                "name" => "Teaching Aids (Finger Puppet/set, Papan Tulis/ Papan Big Book, Board Games,Kartu bergambar belajar membaca, dll"
            ],
            [
                "gl_code" => "60-10-09-00",
                "entity_type" => "YAYASAN",
                "name" => "Laundry bantal dan boneka"
            ],
            [
                "gl_code" => "60-10-09-00",
                "entity_type" => "YAYASAN",
                "name" => "Student librarian"
            ],
            [
                "gl_code" => "60-10-09-00",
                "entity_type" => "YAYASAN",
                "name" => "Pembelian buku"
            ],
            [
                "gl_code" => "60-10-23-00",
                "entity_type" => "YAYASAN",
                "name" => "New parents gathering & 5 stars PMW (konsumsi, dekorasi)"
            ],
            [
                "gl_code" => "60-10-23-00",
                "entity_type" => "YAYASAN",
                "name" => "Parents Mandatory Workshop (konsumsi, kit)"
            ],
            [
                "gl_code" => "60-10-23-00",
                "entity_type" => "YAYASAN",
                "name" => "Parents Mandatory Workshop (konsumsi, kit, sewa gedung)"
            ],
            [
                "gl_code" => "60-10-23-00",
                "entity_type" => "YAYASAN",
                "name" => "Ceramah Pintar (bincang agama,workshop dengan KK, snack, fee narasumber, hampers)"
            ],
            [
                "gl_code" => "60-10-23-00",
                "entity_type" => "YAYASAN",
                "name" => "Ceramah Pintar (snack, fee narasumber, hampers)"
            ],
            [
                "gl_code" => "60-10-24-00",
                "entity_type" => "YAYASAN",
                "name" => "Pesta rakyat, house activity, assembly"
            ],
            [
                "gl_code" => "60-10-24-00",
                "entity_type" => "YAYASAN",
                "name" => "Pesta rakyat, house activity, assembly"
            ],
            [
                "gl_code" => "60-10-24-00",
                "entity_type" => "YAYASAN",
                "name" => "PYP Exhibition (konsumsi tamu, orangtua, fee student usher, sewa gedung)"
            ],
            [
                "gl_code" => "60-10-24-00",
                "entity_type" => "YAYASAN",
                "name" => "Moving up (snack, sewa perlengkapan, sewa gedung)"
            ],
            [
                "gl_code" => "60-10-24-00",
                "entity_type" => "YAYASAN",
                "name" => "moving up (panggung, back drop, sewa Ac, sewa lighting, snack, sewa gedung)"
            ],
            [
                "gl_code" => "60-10-24-00",
                "entity_type" => "YAYASAN",
                "name" => "Breakfast club"
            ],
            [
                "gl_code" => "60-10-24-00",
                "entity_type" => "YAYASAN",
                "name" => "Presentasi kurikulum crucial levels (konsumsi, hampers)"
            ],
            [
                "gl_code" => "60-10-24-00",
                "entity_type" => "YAYASAN",
                "name" => "Perayaan hari besar keagamaan, nasional, internasional, olahraga"
            ],
            [
                "gl_code" => "60-10-24-00",
                "entity_type" => "YAYASAN",
                "name" => "Parents orientation Day, Program Briefing session, Parents rep meeting, three-way conference, student-led conference"
            ],
            [
                "gl_code" => "60-10-24-00",
                "entity_type" => "YAYASAN",
                "name" => "Bazaar sosial"
            ],
            [
                "gl_code" => "60-10-24-00",
                "entity_type" => "YAYASAN",
                "name" => "Bazaar sosial"
            ],
            [
                "gl_code" => "60-10-24-00",
                "entity_type" => "YAYASAN",
                "name" => "Meal With Parents (teh kopi)"
            ],
            [
                "gl_code" => "60-10-24-00",
                "entity_type" => "YAYASAN",
                "name" => "Bonding with teacher (allowance, snack, tools)"
            ],
            [
                "gl_code" => "60-10-28-00",
                "entity_type" => "YAYASAN",
                "name" => "Bahan batik  (diberikan)"
            ],
            [
                "gl_code" => "60-10-25-00",
                "entity_type" => "YAYASAN",
                "name" => "Bahan batik  (dijual)"
            ],
            [
                "gl_code" => "60-10-28-00",
                "entity_type" => "YAYASAN",
                "name" => "Kaos PE  (diberikan)"
            ],
            [
                "gl_code" => "60-10-25-00",
                "entity_type" => "YAYASAN",
                "name" => "Kaos PE  (dijual)"
            ],
            [
                "gl_code" => "60-10-28-00",
                "entity_type" => "YAYASAN",
                "name" => "Bahan Krem  (diberikan)"
            ],
            [
                "gl_code" => "60-10-25-00",
                "entity_type" => "YAYASAN",
                "name" => "Bahan Krem  (dijual)"
            ],
            [
                "gl_code" => "60-10-25-00",
                "entity_type" => "YAYASAN",
                "name" => "Kaos House"
            ],
            [
                "gl_code" => "60-10-28-00",
                "entity_type" => "YAYASAN",
                "name" => "Kaos Polo  (diberikan)"
            ],
            [
                "gl_code" => "60-10-25-00",
                "entity_type" => "YAYASAN",
                "name" => "Kaos Polo  (dijual)"
            ],
            [
                "gl_code" => "60-10-25-00",
                "entity_type" => "YAYASAN",
                "name" => "Seragam Pencak Silat"
            ],
            [
                "gl_code" => "60-10-25-00",
                "entity_type" => "YAYASAN",
                "name" => "Seragam Taekwondo"
            ],
            [
                "gl_code" => "60-10-25-00",
                "entity_type" => "YAYASAN",
                "name" => "Seragam mini soccer"
            ],
            [
                "gl_code" => "60-10-25-00",
                "entity_type" => "YAYASAN",
                "name" => "Seragam Basket"
            ],
            [
                "gl_code" => "60-10-25-00",
                "entity_type" => "YAYASAN",
                "name" => "Seragam pramuka"
            ],
            [
                "gl_code" => "60-10-25-00",
                "entity_type" => "YAYASAN",
                "name" => "Merchandise moving up ceremony"
            ],
            [
                "gl_code" => "60-10-25-00",
                "entity_type" => "YAYASAN",
                "name" => "plastik packaging seragam"
            ],
            [
                "gl_code" => "60-10-28-00",
                "entity_type" => "YAYASAN",
                "name" => "Pembayaran XL Pasca Bayar nomor Sekolah Cikal"
            ],
            [
                "gl_code" => "60-10-28-00",
                "entity_type" => "YAYASAN",
                "name" => "Reflective Journal"
            ],
            [
                "gl_code" => "60-10-28-00",
                "entity_type" => "YAYASAN",
                "name" => "Reflective Journal"
            ],
            [
                "gl_code" => "60-10-28-00",
                "entity_type" => "YAYASAN",
                "name" => "Kartu Penjemput"
            ],
            [
                "gl_code" => "60-10-28-00",
                "entity_type" => "YAYASAN",
                "name" => "Kartu penjemput"
            ],
            [
                "gl_code" => "60-10-28-00",
                "entity_type" => "YAYASAN",
                "name" => "Sticker Penjemput"
            ],
            [
                "gl_code" => "60-10-28-00",
                "entity_type" => "YAYASAN",
                "name" => "Sticker Penjemput"
            ],
            [
                "gl_code" => "60-10-28-00",
                "entity_type" => "YAYASAN",
                "name" => "Kartu ID Card"
            ],
            [
                "gl_code" => "60-10-28-00",
                "entity_type" => "YAYASAN",
                "name" => "Kartu ID Card"
            ],
            [
                "gl_code" => "60-10-28-00",
                "entity_type" => "YAYASAN",
                "name" => "Tinta ID Card Black"
            ],
            [
                "gl_code" => "60-10-28-00",
                "entity_type" => "YAYASAN",
                "name" => "Tinta ID Card YMCKO"
            ],
            [
                "gl_code" => "60-10-28-00",
                "entity_type" => "YAYASAN",
                "name" => "Tas PVC"
            ],
            [
                "gl_code" => "60-10-28-00",
                "entity_type" => "YAYASAN",
                "name" => "Karangan Bunga Duka"
            ],
            [
                "gl_code" => "60-10-28-00",
                "entity_type" => "YAYASAN",
                "name" => "Buku Kerja Siswa"
            ],
            [
                "gl_code" => "60-10-28-00",
                "entity_type" => "YAYASAN",
                "name" => "Sertifikat PYP, Cikal"
            ],
            [
                "gl_code" => "60-10-28-00",
                "entity_type" => "YAYASAN",
                "name" => "ATK (amplop logo, kertas logo, dll)"
            ],
            [
                "gl_code" => "60-10-28-00",
                "entity_type" => "YAYASAN",
                "name" => "Buku rapor"
            ],
            [
                "gl_code" => "60-10-28-00",
                "entity_type" => "YAYASAN",
                "name" => "Web book"
            ],
            [
                "gl_code" => "60-10-28-00",
                "entity_type" => "YAYASAN",
                "name" => "Psikotest (akan dibayar oleh calon ortu baru)"
            ],
            [
                "gl_code" => "60-10-28-00",
                "entity_type" => "YAYASAN",
                "name" => "Binder"
            ],
            [
                "gl_code" => "70-20-32-00",
                "entity_type" => "YAYASAN",
                "name" => "Flight/Transportation"
            ],
            [
                "gl_code" => "70-20-32-00",
                "entity_type" => "YAYASAN",
                "name" => "Accomodation / Hotel"
            ],
            [
                "gl_code" => "70-20-32-00",
                "entity_type" => "YAYASAN",
                "name" => "Allowance / BTO"
            ],
            [
                "gl_code" => "70-20-32-00",
                "entity_type" => "YAYASAN",
                "name" => "Flight/Transportation"
            ],
            [
                "gl_code" => "70-20-32-00",
                "entity_type" => "YAYASAN",
                "name" => "Accomodation / Hotel"
            ],
            [
                "gl_code" => "70-20-32-00",
                "entity_type" => "YAYASAN",
                "name" => "Allowance / BTO"
            ],
            [
                "gl_code" => "70-20-32-00",
                "entity_type" => "YAYASAN",
                "name" => "Flight/Transportation"
            ],
            [
                "gl_code" => "70-20-32-00",
                "entity_type" => "YAYASAN",
                "name" => "Accomodation / Hotel"
            ],
            [
                "gl_code" => "70-20-32-00",
                "entity_type" => "YAYASAN",
                "name" => "Allowance / BTO"
            ],
            [
                "gl_code" => "70-20-32-00",
                "entity_type" => "YAYASAN",
                "name" => "Flight/Transportation"
            ],
            [
                "gl_code" => "70-20-32-00",
                "entity_type" => "YAYASAN",
                "name" => "Accomodation / Hotel"
            ],
            [
                "gl_code" => "70-20-32-00",
                "entity_type" => "YAYASAN",
                "name" => "Allowance / BTO"
            ],
            [
                "gl_code" => "70-20-30-00",
                "entity_type" => "YAYASAN",
                "name" => "Ngemsor"
            ],
            [
                "gl_code" => "50-64-00-00",
                "entity_type" => "YAYASAN",
                "name" => "Revenue Psikotes"
            ],
            [
                "gl_code" => "60-10-22-00",
                "entity_type" => "YAYASAN",
                "name" => "Biaya Psikotes"
            ]
        ];

        $serpong = [

            [
                "gl_code" => "60-10-01-00",
                "entity_type" => "YAYASAN",
                "name" => "Bahan/Material Mengajar siswa (learning kit) untuk program belajar Kakak dan Pre Kindie.
Cost per anak Rp. 25.000/bulan"
            ],
            [
                "gl_code" => "60-10-02-00",
                "entity_type" => "YAYASAN",
                "name" => "Acara assembly/Exhibition per term (4x/tahun)
Cost per anak Rp. 25.000/term"
            ],
            [
                "gl_code" => "60-10-03-00",
                "entity_type" => "YAYASAN",
                "name" => "Kostum dan Props Rp. 150.000/anak"
            ],
            [
                "gl_code" => "60-10-05-00",
                "entity_type" => "YAYASAN",
                "name" => "Field Trip 2x/tahun (survey, tiket, transportasi, snack anak dan snack guru)
Biaya per anak Rp. 250.000/anak/fieldtrip

Guest speaker 2x/tahun untuk jenjang Kakak - Kakak dan Pre Kindie
Biaya per site/tahun Rp. 6.000.000"
            ],
            [
                "gl_code" => "60-10-09-00",
                "entity_type" => "YAYASAN",
                "name" => "Buku, media ajar, mainan kelas dan laundry boneka atau mainan"
            ],
            [
                "gl_code" => "60-10-11-00",
                "entity_type" => "YAYASAN",
                "name" => "Pelatihan Guru 
6 guru x Rp. 1.000.000"
            ],
            [
                "gl_code" => "60-10-15-00",
                "entity_type" => "YAYASAN",
                "name" => "Evaluasi program dan operasional sekolah 4x/tahun
10 tim RMC x 50000 x 4 term"
            ],
            [
                "gl_code" => "60-10-17-00",
                "entity_type" => "YAYASAN",
                "name" => "Dekorasi dan display kelas
3 kelas x Rp.500.000 x 2 (semester 1 dan semester 2)"
            ],
            [
                "gl_code" => "60-10-18-00",
                "entity_type" => "YAYASAN",
                "name" => "ATK : kertas HVS, crayon, pensil warna, lem stik, gunting, rautan, spidol warna, spidol papan tulis, penghapus papan tulis, pulpen
Rp.100.000 x 72 "
            ],
            [
                "gl_code" => "60-10-20-00",
                "entity_type" => "YAYASAN",
                "name" => "Biaya rumah sakit untuk pengobatan anak yang jatuh di sekolah (kecelakaan di sekolah)"
            ],
            [
                "gl_code" => "60-10-21-00",
                "entity_type" => "YAYASAN",
                "name" => "LMS sekolah.mu
12 bulan x Rp. 30.000"
            ],
            [
                "gl_code" => "60-10-22-00",
                "entity_type" => "YAYASAN",
                "name" => "POP UP class, Kelas paket Adik-Adik, After School Program, Pop Up Day Care"
            ],
            [
                "gl_code" => "60-10-23-00",
                "entity_type" => "YAYASAN",
                "name" => "PMW 4x/tahun (sewa tempat dan snack)"
            ],
            [
                "gl_code" => "60-10-24-00",
                "entity_type" => "YAYASAN",
                "name" => "Moving up (medali, snack, sewa perlengkapan, sewa gedung), Breakfast Club, Parents Orientation Day, Parents Representatives"
            ],
            [
                "gl_code" => "60-10-25-00",
                "entity_type" => "YAYASAN",
                "name" => "Kaos cikal dan merchandise untuk souvenir"
            ],
            [
                "gl_code" => "60-10-28-00",
                "entity_type" => "YAYASAN",
                "name" => "Binder, reflective Journal, web book, amplop A4, stiker penjemput, kartu penjemput, ID card, kertas HVS logo"
            ],
            [
                "gl_code" => "60-10-05-00",
                "entity_type" => "YAYASAN",
                "name" => "Fieldtrip semester 1"
            ],
            [
                "gl_code" => "60-10-05-00",
                "entity_type" => "YAYASAN",
                "name" => "Feidltrip semester 2"
            ],
            [
                "gl_code" => "60-10-05-00",
                "entity_type" => "YAYASAN",
                "name" => "Guest Speaker semester 1"
            ],
            [
                "gl_code" => "60-10-05-00",
                "entity_type" => "YAYASAN",
                "name" => "Guest Speaker semester 2"
            ],
            [
                "gl_code" => "60-10-22-00",
                "entity_type" => "YAYASAN",
                "name" => "Cikal Playdate (Learning kit, teacher fee, admin fee, transport) 
Rp. 2.500.000/10 anak/sesi (durasi 90 menit)
4x/tahun"
            ],
            [
                "gl_code" => "70-20-23-00",
                "entity_type" => "YAYASAN",
                "name" => "Home visit"
            ],
            [
                "gl_code" => "60-10-22-00",
                "entity_type" => "YAYASAN",
                "name" => "Pop up Class (Learning kit, makan siang, media ajar) dan fee (untuk guru part time, membership, koordinator & lembur GA)"
            ],
            [
                "gl_code" => "60-10-22-00",
                "entity_type" => "YAYASAN",
                "name" => "Kelas AA Paket (Learning kit, guru tamu, fieldtrip) dan fee (untuk guru part time, membership, koordinator & lembur GA)"
            ],
            [
                "gl_code" => "60-10-22-00",
                "entity_type" => "YAYASAN",
                "name" => "After School Program (Learning kit, media ajar)"
            ],
            [
                "gl_code" => "60-10-22-00",
                "entity_type" => "YAYASAN",
                "name" => "Pop Up Day Care (Learning kit, sewa mainan dan perlengkapan, biaya transportasi) dan fee (untuk guru part time, membership, koordinator & lembur GA)
B2B - 1 company Rp. 50.000.000/company"
            ],
            [
                "gl_code" => "60-10-22-00",
                "entity_type" => "YAYASAN",
                "name" => "Holiday Program (Learning kit, makan siang, media ajar) dan fee (untuk guru part time, membership, koordinator & lembur GA) 
2x/tahun Rp"
            ],
            [
                "gl_code" => "60-10-23-00",
                "entity_type" => "YAYASAN",
                "name" => "New parents gathering & 5 stars PMW (konsumsi, sewa gedung, dll)
Sewa gedung Rp. 2.000.000, Konsumsi Rp.30.000/siswa"
            ],
            [
                "gl_code" => "60-10-23-00",
                "entity_type" => "YAYASAN",
                "name" => "Parents Mandatory Workshop semester 1 (konsumsi, kit)"
            ],
            [
                "gl_code" => "60-10-23-00",
                "entity_type" => "YAYASAN",
                "name" => "Parents Mandatory Workshop semester 2 (konsumsi, kit, sewa gedung)"
            ],
            [
                "gl_code" => "60-10-23-00",
                "entity_type" => "YAYASAN",
                "name" => "Ceramah Pintar (snack, fee narasumber, hampers)"
            ],
            [
                "gl_code" => "60-10-23-00",
                "entity_type" => "YAYASAN",
                "name" => "Ceramah Pintar (snack, fee narasumber, hampers)"
            ],
            [
                "gl_code" => "60-10-23-00",
                "entity_type" => "YAYASAN",
                "name" => "Biaya Transportasi Nara Sumber 2x PMW"
            ],
            [
                "gl_code" => "60-10-25-00",
                "entity_type" => "YAYASAN",
                "name" => "Kaos Cikal Rp. 45.000/pcs x 200 siswa (dijual)"
            ],
            [
                "gl_code" => "60-10-25-00",
                "entity_type" => "YAYASAN",
                "name" => "Souvenir Rp. 150.000/pcs x 20 pcs"
            ],
            [
                "gl_code" => "60-10-25-00",
                "entity_type" => "YAYASAN",
                "name" => "Bucket hat Cikal Rp. 45.000/pcs x 100 siswa (dijual)"
            ],
            [
                "gl_code" => "60-10-28-00",
                "entity_type" => "YAYASAN",
                "name" => "Pembayaran XL Pasca Bayar nomor Sekolah Cikal
Rp. 150.000 x 12 bulan"
            ],
            [
                "gl_code" => "60-10-28-00",
                "entity_type" => "YAYASAN",
                "name" => "Reflective journal
Rp. 35.0000/pcs (1 murid/tahun = 4 buku)"
            ],
            [
                "gl_code" => "60-10-28-00",
                "entity_type" => "YAYASAN",
                "name" => "Kartu penjemput 
Rp.10.000/siswa"
            ],
            [
                "gl_code" => "60-10-28-00",
                "entity_type" => "YAYASAN",
                "name" => "Sticker penjemput
Rp. 10.000/2 stiker/siswa"
            ],
            [
                "gl_code" => "60-10-28-00",
                "entity_type" => "YAYASAN",
                "name" => "ID Card
(1 keluarga = 4 ID card) Rp. 40.000/siswa"
            ],
            [
                "gl_code" => "60-10-28-00",
                "entity_type" => "YAYASAN",
                "name" => "Web Book
Rp. 20.000/pcs (1 murid/tahun = 2 buku)"
            ],
            [
                "gl_code" => "60-10-28-00",
                "entity_type" => "YAYASAN",
                "name" => "Binder
Rp. 25.000/pcs (1 murid/tahun = 1 binder)"
            ],
            [
                "gl_code" => "60-10-24-00",
                "entity_type" => "YAYASAN",
                "name" => "Moving up (medali, snack, sewa perlengkapan, sewa gedung)
Rp. 250.000/siswa (untuk siswa Pre Kindie) "
            ],
            [
                "gl_code" => "60-10-24-00",
                "entity_type" => "YAYASAN",
                "name" => "Acara Tutup tahun kelas Rp.25.000/siswa"
            ],
            [
                "gl_code" => "60-10-24-00",
                "entity_type" => "YAYASAN",
                "name" => "Parents Orientation Day
Rp. 30.000/keluarga"
            ],
            [
                "gl_code" => "60-10-24-00",
                "entity_type" => "YAYASAN",
                "name" => "Parents Representatives meeting
4x meeting/tahun, Rp.150.000/orang (6 orang tua)"
            ],
            [
                "gl_code" => "60-10-24-00",
                "entity_type" => "YAYASAN",
                "name" => "Breakfast Club
4x/tahun Rp. 25.000/orang tua "
            ],
            [
                "gl_code" => "50-56-00-00",
                "entity_type" => "YAYASAN",
                "name" => "Pop Up Class Rp.250.000/siswa"
            ],
            [
                "gl_code" => "50-56-00-00",
                "entity_type" => "YAYASAN",
                "name" => "Kelas Paket Adik-Adik Rp. 2.500.000/paket
1 tahun = 8 paket tema (durasi 1,5 bulan)"
            ],
            [
                "gl_code" => "50-56-00-00",
                "entity_type" => "YAYASAN",
                "name" => "After School Program 4x per tahun, 2 kelas/site
harga jual per kelas Rp. 2 500.000/siswa/term max 10 siswa/kelas"
            ],
            [
                "gl_code" => "50-56-00-00",
                "entity_type" => "YAYASAN",
                "name" => "Pop Up Day Care (B2B) Rp. 150.000.000/company (target 1 company di term 3)"
            ],
            [
                "gl_code" => "50-56-00-00",
                "entity_type" => "YAYASAN",
                "name" => "Holiday Program (konsep half day daycare Rp. 1000000/anak x 10 anak x 3 hari"
            ],
            [
                "gl_code" => "50-56-00-00",
                "entity_type" => "YAYASAN",
                "name" => "Cikal Playdate Rp. 2.500.000/10 anak/sesi (durasi 90 menit)
4x/tahun"
            ]
        ];


        $surabaya = [
            [
                "gl_code" => "60-10-01-00",
                "entity_type" => "YAYASAN",
                "name" => "Learning Resources/Materials"
            ],
            [
                "gl_code" => "60-10-03-00",
                "entity_type" => "YAYASAN",
                "name" => "Angka menunggu dari Bu Tari tahun depan mau budget berapa?"
            ],
            [
                "gl_code" => "60-10-17-00",
                "entity_type" => "YAYASAN",
                "name" => "Display kelas"
            ],
            [
                "gl_code" => "60-10-18-00",
                "entity_type" => "YAYASAN",
                "name" => "ATK kelas"
            ],
            [
                "gl_code" => "60-10-02-00",
                "entity_type" => "YAYASAN",
                "name" => "Assembly"
            ],
            [
                "gl_code" => "60-10-02-00",
                "entity_type" => "YAYASAN",
                "name" => "Boys Talk Girls Talk"
            ],
            [
                "gl_code" => "60-10-01-00",
                "entity_type" => "YAYASAN",
                "name" => "Learning Resources & Materials (MLP)"
            ],
            [
                "gl_code" => "60-10-01-00",
                "entity_type" => "YAYASAN",
                "name" => "Learning Resources & Materials (Program Reguler)"
            ],
            [
                "gl_code" => "60-10-01-00",
                "entity_type" => "YAYASAN",
                "name" => "Homevisit"
            ],
            [
                "gl_code" => "60-10-01-00",
                "entity_type" => "YAYASAN",
                "name" => "Guest Speaker"
            ],
            [
                "gl_code" => "60-10-03-00",
                "entity_type" => "YAYASAN",
                "name" => "Playground of"
            ],
            [
                "gl_code" => "60-10-04-00",
                "entity_type" => "YAYASAN",
                "name" => "Competitions (Dinas & External) , fee pendaftaran, snack murid, transportasi guru pendamping"
            ],
            [
                "gl_code" => "60-10-04-00",
                "entity_type" => "YAYASAN",
                "name" => "Kompensasi Mentor & pendamping lomba"
            ],
            [
                "gl_code" => "60-10-04-00",
                "entity_type" => "YAYASAN",
                "name" => "Kompensasi Mentor & pendamping lomba MLP"
            ],
            [
                "gl_code" => "60-10-05-00",
                "entity_type" => "YAYASAN",
                "name" => "Rent bus, food & drinks, entry tickets, parking, certificate frame, learning materials/activity fee, contigency"
            ],
            [
                "gl_code" => "60-10-05-00",
                "entity_type" => "YAYASAN",
                "name" => "Survey (transportation,entry tickets)"
            ],
            [
                "gl_code" => "60-10-07-00",
                "entity_type" => "YAYASAN",
                "name" => "Fee guru Vendor Taekwondo"
            ],
            [
                "gl_code" => "60-10-09-00",
                "entity_type" => "YAYASAN",
                "name" => "Annual Printed Subscription
Langganan Majalah"
            ],
            [
                "gl_code" => "60-10-09-00",
                "entity_type" => "YAYASAN",
                "name" => "ATK (label buku,sampul plastik , dll)"
            ],
            [
                "gl_code" => "60-10-09-00",
                "entity_type" => "YAYASAN",
                "name" => "E-book ( RAZ Kids)"
            ],
            [
                "gl_code" => "60-10-09-00",
                "entity_type" => "YAYASAN",
                "name" => "Teaching Aids (Finger Puppet/set, Papan Tulis/ Papan Big Book, Board Games,Kartu bergambar belajar membaca, dll"
            ],
            [
                "gl_code" => "60-10-09-00",
                "entity_type" => "YAYASAN",
                "name" => "Pembelian buku"
            ],
            [
                "gl_code" => "60-10-09-00",
                "entity_type" => "YAYASAN",
                "name" => "Aplikasi Asc"
            ],
            [
                "gl_code" => "60-10-11-00",
                "entity_type" => "YAYASAN",
                "name" => "IB mandatory workshop"
            ],
            [
                "gl_code" => "60-10-11-00",
                "entity_type" => "YAYASAN",
                "name" => "Training with Keluarga Kita"
            ],
            [
                "gl_code" => "60-10-11-00",
                "entity_type" => "YAYASAN",
                "name" => "First aid training (fee pembicara, kits, food & drink)"
            ],
            [
                "gl_code" => "60-10-11-00",
                "entity_type" => "YAYASAN",
                "name" => "PD day (fee pembicara, kits, food & drink)"
            ],
            [
                "gl_code" => "60-10-11-00",
                "entity_type" => "YAYASAN",
                "name" => "Training for Dinas (transportation, fee)"
            ],
            [
                "gl_code" => "60-10-23-00",
                "entity_type" => "YAYASAN",
                "name" => "New parents gathering & 5 stars PMW (konsumsi,kit,  sewa kursi, dll)"
            ],
            [
                "gl_code" => "60-10-23-00",
                "entity_type" => "YAYASAN",
                "name" => "Parents Mandatory Workshop per level (konsumsi, kit, sewa kursi)"
            ],
            [
                "gl_code" => "60-10-12-00",
                "entity_type" => "YAYASAN",
                "name" => "Flight/Transportation"
            ],
            [
                "gl_code" => "60-10-12-00",
                "entity_type" => "YAYASAN",
                "name" => "Accomodation / Hotel"
            ],
            [
                "gl_code" => "60-10-12-00",
                "entity_type" => "YAYASAN",
                "name" => "Allowance / BTO"
            ],
            [
                "gl_code" => "70-20-30-00",
                "entity_type" => "YAYASAN",
                "name" => "Refleksi awal tahun"
            ],
            [
                "gl_code" => "70-20-30-00",
                "entity_type" => "YAYASAN",
                "name" => "Refleksi tengah tahun"
            ],
            [
                "gl_code" => "70-20-30-00",
                "entity_type" => "YAYASAN",
                "name" => "Refleksi Akhir tahun"
            ],
            [
                "gl_code" => "60-10-15-00",
                "entity_type" => "YAYASAN",
                "name" => "Homeroom meeting"
            ],
            [
                "gl_code" => "60-10-15-00",
                "entity_type" => "YAYASAN",
                "name" => "Program Meeting"
            ],
            [
                "gl_code" => "60-10-15-00",
                "entity_type" => "YAYASAN",
                "name" => "Leaders meeting"
            ],
            [
                "gl_code" => "60-10-15-00",
                "entity_type" => "YAYASAN",
                "name" => "Meeting koordinasi dengan divisi non akademik"
            ],
            [
                "gl_code" => "60-10-17-00",
                "entity_type" => "YAYASAN",
                "name" => "Display kelas (frame 5 stars, IB PYP displays)"
            ],
            [
                "gl_code" => "60-10-18-00",
                "entity_type" => "YAYASAN",
                "name" => "ATK kelas"
            ],
            [
                "gl_code" => "60-10-20-00",
                "entity_type" => "YAYASAN",
                "name" => "Sentra Vaksin"
            ],
            [
                "gl_code" => "60-10-20-00",
                "entity_type" => "YAYASAN",
                "name" => "Pengobatan RS & tindakan medis"
            ],
            [
                "gl_code" => "60-10-21-00",
                "entity_type" => "YAYASAN",
                "name" => "PYP Annual Fee"
            ],
            [
                "gl_code" => "60-10-21-00",
                "entity_type" => "YAYASAN",
                "name" => "Visitasi Pengawas"
            ],
            [
                "gl_code" => "60-10-21-00",
                "entity_type" => "YAYASAN",
                "name" => "Izin operasional"
            ],
            [
                "gl_code" => "60-10-21-00",
                "entity_type" => "YAYASAN",
                "name" => "LMS sekolah.mu"
            ],
            [
                "gl_code" => "60-10-21-00",
                "entity_type" => "YAYASAN",
                "name" => "IB Remote Evaluation Visit"
            ],
            [
                "gl_code" => "60-10-21-00",
                "entity_type" => "YAYASAN",
                "name" => "PYP Dunia membership"
            ],
            [
                "gl_code" => "60-10-21-00",
                "entity_type" => "YAYASAN",
                "name" => "SKTB (ijazah, legalisir, rapor nasional)"
            ],
            [
                "gl_code" => "60-10-21-00",
                "entity_type" => "YAYASAN",
                "name" => "KOSP"
            ],
            [
                "gl_code" => "60-10-21-00",
                "entity_type" => "YAYASAN",
                "name" => "Akreditasi"
            ],
            [
                "gl_code" => "60-10-21-00",
                "entity_type" => "YAYASAN",
                "name" => "Kunjungan tamu dinas"
            ],
            [
                "gl_code" => "60-10-21-00",
                "entity_type" => "YAYASAN",
                "name" => "A (amplop, kertas berlogo, materai, dll)"
            ],
            [
                "gl_code" => "60-10-21-00",
                "entity_type" => "YAYASAN",
                "name" => "Iuran IGTKI"
            ],
            [
                "gl_code" => "60-10-21-00",
                "entity_type" => "YAYASAN",
                "name" => "Signage IB"
            ],
            [
                "gl_code" => "60-10-21-00",
                "entity_type" => "YAYASAN",
                "name" => "Sekolah Adiwiyata (tempat sampah, program sekolah, pemanfaatan lingkungan)"
            ],
            [
                "gl_code" => "60-10-21-00",
                "entity_type" => "YAYASAN",
                "name" => "Sekolah Ramah Anak (program anti kekerasan, anti perundungan, anti NAPZA, kesetaraan gender)"
            ],
            [
                "gl_code" => "60-10-22-00",
                "entity_type" => "YAYASAN",
                "name" => "Counselor expenses"
            ],
            [
                "gl_code" => "60-10-22-00",
                "entity_type" => "YAYASAN",
                "name" => "ATK Principal & Secretary ACA"
            ],
            [
                "gl_code" => "60-10-24-00",
                "entity_type" => "YAYASAN",
                "name" => "Parents Orientation Day"
            ],
            [
                "gl_code" => "60-10-24-00",
                "entity_type" => "YAYASAN",
                "name" => "Sport Day"
            ],
            [
                "gl_code" => "60-10-24-00",
                "entity_type" => "YAYASAN",
                "name" => "Kajian Agama"
            ],
            [
                "gl_code" => "60-10-24-00",
                "entity_type" => "YAYASAN",
                "name" => "Ceramah Pintar (snack, fee narasumber, hampers)"
            ],
            [
                "gl_code" => "60-10-24-00",
                "entity_type" => "YAYASAN",
                "name" => "Moving Up & Graduation"
            ],
            [
                "gl_code" => "60-10-24-00",
                "entity_type" => "YAYASAN",
                "name" => "Parents Rep meeting"
            ],
            [
                "gl_code" => "60-10-24-00",
                "entity_type" => "YAYASAN",
                "name" => "Pesta Rakyat"
            ],
            [
                "gl_code" => "60-10-24-00",
                "entity_type" => "YAYASAN",
                "name" => "Book Week"
            ],
            [
                "gl_code" => "60-10-24-00",
                "entity_type" => "YAYASAN",
                "name" => "Religion Celebration"
            ],
            [
                "gl_code" => "60-10-24-00",
                "entity_type" => "YAYASAN",
                "name" => "Konsumsi Guru open house"
            ],
            [
                "gl_code" => "60-10-24-00",
                "entity_type" => "YAYASAN",
                "name" => "Meal time with family"
            ],
            [
                "gl_code" => "60-10-24-00",
                "entity_type" => "YAYASAN",
                "name" => "Family Fun Day"
            ],
            [
                "gl_code" => "60-10-24-00",
                "entity_type" => "YAYASAN",
                "name" => "Training Parents Rep with Keluarga Kita"
            ],
            [
                "gl_code" => "60-10-24-00",
                "entity_type" => "YAYASAN",
                "name" => "Buka puasa bersama"
            ],
            [
                "gl_code" => "60-10-24-00",
                "entity_type" => "YAYASAN",
                "name" => "Curriculum Presentation"
            ],
            [
                "gl_code" => "60-10-24-00",
                "entity_type" => "YAYASAN",
                "name" => "Breakfast club assembly"
            ],
            [
                "gl_code" => "60-10-28-00",
                "entity_type" => "YAYASAN",
                "name" => "Bahan batik  (diberikan)"
            ],
            [
                "gl_code" => "60-10-25-00",
                "entity_type" => "YAYASAN",
                "name" => "Bahan batik  (dijual)"
            ],
            [
                "gl_code" => "60-10-28-00",
                "entity_type" => "YAYASAN",
                "name" => "Kaos PE  (diberikan)"
            ],
            [
                "gl_code" => "60-10-25-00",
                "entity_type" => "YAYASAN",
                "name" => "Kaos PE  (dijual)"
            ],
            [
                "gl_code" => "60-10-28-00",
                "entity_type" => "YAYASAN",
                "name" => "Bahan Krem  (diberikan)"
            ],
            [
                "gl_code" => "60-10-25-00",
                "entity_type" => "YAYASAN",
                "name" => "Bahan Krem  (dijual)"
            ],
            [
                "gl_code" => "60-10-28-00",
                "entity_type" => "YAYASAN",
                "name" => "Kaos House (diberikan)"
            ],
            [
                "gl_code" => "60-10-25-00",
                "entity_type" => "YAYASAN",
                "name" => "Kaos house (dijual)"
            ],
            [
                "gl_code" => "60-10-28-00",
                "entity_type" => "YAYASAN",
                "name" => "Kaos Polo  (diberikan)"
            ],
            [
                "gl_code" => "60-10-25-00",
                "entity_type" => "YAYASAN",
                "name" => "Kaos Polo  (dijual)"
            ],
            [
                "gl_code" => "60-10-25-00",
                "entity_type" => "YAYASAN",
                "name" => "Seragam Taekwondo (dijual)"
            ],
            [
                "gl_code" => "60-10-25-00",
                "entity_type" => "YAYASAN",
                "name" => "Seragam mini soccer (dijual)"
            ],
            [
                "gl_code" => "60-10-25-00",
                "entity_type" => "YAYASAN",
                "name" => "Seragam Basket (dijual)"
            ],
            [
                "gl_code" => "60-10-25-00",
                "entity_type" => "YAYASAN",
                "name" => "Seragam pramuka (dijual)"
            ],
            [
                "gl_code" => "60-10-28-00",
                "entity_type" => "YAYASAN",
                "name" => "Pembayaran XL Pasca Bayar nomor Sekolah Cikal"
            ],
            [
                "gl_code" => "60-10-28-00",
                "entity_type" => "YAYASAN",
                "name" => "Student Planner (diberikan)"
            ],
            [
                "gl_code" => "60-10-22-00",
                "entity_type" => "YAYASAN",
                "name" => "Student Planner (dijual)"
            ],
            [
                "gl_code" => "60-10-28-00",
                "entity_type" => "YAYASAN",
                "name" => "Kartu Penjemput  (diberikan)"
            ],
            [
                "gl_code" => "60-10-22-00",
                "entity_type" => "YAYASAN",
                "name" => "Kartu penjemput  (dijual)"
            ],
            [
                "gl_code" => "60-10-28-00",
                "entity_type" => "YAYASAN",
                "name" => "Sticker Penjemput  (diberikan)"
            ],
            [
                "gl_code" => "60-10-22-00",
                "entity_type" => "YAYASAN",
                "name" => "Sticker Penjemput   (dijual)"
            ],
            [
                "gl_code" => "60-10-28-00",
                "entity_type" => "YAYASAN",
                "name" => "Kartu ID Card (diberikan)"
            ],
            [
                "gl_code" => "60-10-22-00",
                "entity_type" => "YAYASAN",
                "name" => "Kartu ID Card (dijual)"
            ],
            [
                "gl_code" => "60-10-28-00",
                "entity_type" => "YAYASAN",
                "name" => "Kantong plastik/packaging"
            ],
            [
                "gl_code" => "60-10-28-00",
                "entity_type" => "YAYASAN",
                "name" => "Karangan Bunga Duka"
            ],
            [
                "gl_code" => "60-10-28-00",
                "entity_type" => "YAYASAN",
                "name" => "buku kerja siswa (workbook), diberikan"
            ],
            [
                "gl_code" => "60-10-22-00",
                "entity_type" => "YAYASAN",
                "name" => "buku kerja siswa (workbook), dijual"
            ],
            [
                "gl_code" => "60-10-28-00",
                "entity_type" => "YAYASAN",
                "name" => "Web book (diberikan)"
            ],
            [
                "gl_code" => "60-10-22-00",
                "entity_type" => "YAYASAN",
                "name" => "Web book (dijual)"
            ],
            [
                "gl_code" => "60-10-28-00",
                "entity_type" => "YAYASAN",
                "name" => "Reflective journal (diberikan)"
            ],
            [
                "gl_code" => "60-10-22-00",
                "entity_type" => "YAYASAN",
                "name" => "Reflective journal (dijual)"
            ],
            [
                "gl_code" => "50-61-00-00",
                "entity_type" => "YAYASAN",
                "name" => "Student Planner (dijual)"
            ],
            [
                "gl_code" => "50-61-00-00",
                "entity_type" => "YAYASAN",
                "name" => "Kartu penjemput  (dijual)"
            ],
            [
                "gl_code" => "50-61-00-00",
                "entity_type" => "YAYASAN",
                "name" => "Sticker Penjemput   (dijual)"
            ],
            [
                "gl_code" => "50-61-00-00",
                "entity_type" => "YAYASAN",
                "name" => "Kartu ID Card murid (dijual)"
            ],
            [
                "gl_code" => "50-61-00-00",
                "entity_type" => "YAYASAN",
                "name" => "buku kerja siswa (workbook), dijual"
            ],
            [
                "gl_code" => "50-61-00-00",
                "entity_type" => "YAYASAN",
                "name" => "Reflective journal (dijual)"
            ],
            [
                "gl_code" => "50-61-00-00",
                "entity_type" => "YAYASAN",
                "name" => "Bahan batik  (dijual)"
            ],
            [
                "gl_code" => "50-61-00-00",
                "entity_type" => "YAYASAN",
                "name" => "Kaos PE  (dijual)"
            ],
            [
                "gl_code" => "50-61-00-00",
                "entity_type" => "YAYASAN",
                "name" => "Bahan Krem  (dijual)"
            ],
            [
                "gl_code" => "50-61-00-00",
                "entity_type" => "YAYASAN",
                "name" => "Kaos house (dijual)"
            ],
            [
                "gl_code" => "50-61-00-00",
                "entity_type" => "YAYASAN",
                "name" => "Kaos Polo  (dijual)"
            ],
            [
                "gl_code" => "50-61-00-00",
                "entity_type" => "YAYASAN",
                "name" => "Seragam Taekwondo (dijual)"
            ],
            [
                "gl_code" => "50-61-00-00",
                "entity_type" => "YAYASAN",
                "name" => "Seragam mini soccer (dijual)"
            ],
            [
                "gl_code" => "50-61-00-00",
                "entity_type" => "YAYASAN",
                "name" => "Seragam Basket (dijual)"
            ],
            [
                "gl_code" => "50-61-00-00",
                "entity_type" => "YAYASAN",
                "name" => "Seragam pramuka (dijual)"
            ],
            [
                "gl_code" => "60-10-22-00",
                "entity_type" => "YAYASAN",
                "name" => "Pop-up activities art & craft class (4 sesi per bulan - durasi1 bulan)"
            ],
            [
                "gl_code" => "60-10-22-00",
                "entity_type" => "YAYASAN",
                "name" => "Pop-up activities holiday program"
            ],
            [
                "gl_code" => "50-65-00-00",
                "entity_type" => "YAYASAN",
                "name" => "Pop-up activities art & craft class (4 sesi per bulan - durasi1 bulan)"
            ],
            [
                "gl_code" => "50-65-00-00",
                "entity_type" => "YAYASAN",
                "name" => "Pop-up activities holiday program"
            ]
        ];


        $bandung = [
            [
                "gl_code" => "60-10-01-00",
                "entity_type" => "YAYASAN",
                "name" => "64 X 50,000/bulanx12  = 38,400,000
kertas, lem, masking tape, solasi bening, plastik laminating, kertas manila, asturo, origami, pom-pom,  kertas linen, kertas semen, kertas gambar, canvas, cat air, cat acrylic, kuas, alat musik, alat olah raga, alat peraga Science, PSE, Religion, 

"
            ],
            [
                "gl_code" => "60-10-02-00",
                "entity_type" => "YAYASAN",
                "name" => "Bookweek, IP assembly, Religion assembly, Music assembly, Math assembly, PHE assembly 
64 x 25,000 x 6 = 9,600,000"
            ],
            [
                "gl_code" => "60-10-03-00",
                "entity_type" => "YAYASAN",
                "name" => "sewa gedung, kostum, props, lighting, AC, clip on"
            ],
            [
                "gl_code" => "60-10-04-00",
                "entity_type" => "YAYASAN",
                "name" => "drawing competition : 75,000 x 5 = 375,000
transport + allowance guru :  750,000
music competition  :  250,000 x 5 = 1,250,000
transport + allowance guru : 750,000
swimming competition : 150,000 x10 = 1,500,000
transport + allowance guru :  750,000
-------------------------------------------------------------------------
                                               5,375,000"
            ],
            [
                "gl_code" => "60-10-05-00",
                "entity_type" => "YAYASAN",
                "name" => "RJ , RS (2 kali /tahun) 
sewa mobil : 1,500,000 x 4 = 6,000,000
snack siswa : 64x10,000x4 = 2,560,000
tiket masuk venue : 64 x30,000x4 = 7,680,000
                                -----------------------------------
                                 16,240,000"
            ],
            [
                "gl_code" => "60-10-06-00",
                "entity_type" => "YAYASAN"
            ],
            [
                "gl_code" => "60-10-07-00",
                "entity_type" => "YAYASAN",
                "name" => "Qur'anic beginner (RJ&RS)
Al Quran, Iqro  :   300,000
Drawing beginner (RJ&RS)
kertas gambar : 10,000 x10 = 100,000
crayon  : 63,000 x 10 = 630,000
spidol :  49,500 x 10 = 495,000
cat air : 54,000 x 10 =  540,000
ongkir : 100,000
   -----------------------------------------
                 2,165,000"
            ],
            [
                "gl_code" => "60-10-07-00",
                "entity_type" => "YAYASAN",
                "name" => "Swimming beginner (RJ&RS), Taekwondo beginner (RJ&RS)

vendor swimming : 10x 700,000x12  = 84,000,000
vendor taekwondo : 10x 500,000x12 = 60,000,000
shuttled car : 1,000,000/bulanx12 = 12,000,000
ujian kenaikan : 1,000,000/tahun 
alat taekwondo : 1.000.000/tahun
drawing  : 4 sesix200,000x12  = 9,600,000"
            ],
            [
                "gl_code" => "60-10-09-00",
                "entity_type" => "YAYASAN",
                "name" => "246 buku x 50,000 = 12,300,000"
            ],
            [
                "gl_code" => "60-10-10-00",
                "entity_type" => "YAYASAN"
            ],
            [
                "gl_code" => "60-10-11-00",
                "entity_type" => "YAYASAN",
                "name" => "PD Day 
guest  speaker : 3,500,000 
snack guru : 9 x 25,000 = 225,000
lunch pembicara = 75,000
------------------------------------------------------------------------
                        3,800,000"
            ],
            [
                "gl_code" => "60-10-12-00",
                "entity_type" => "YAYASAN",
                "name" => "Rakor ACA : 
 KA  : 600,000
 akomodasi : 500,000
 uang saku  : 600,000
 hotel : 1,500,000

Unplanned Meeting 
KA  : 600,000
akomodasi : 500,000
uang saku  : 600,000
hotel : 1,500,000
---------------------------------------
         6,400,000"
            ],
            [
                "gl_code" => "60-10-13-00",
                "entity_type" => "YAYASAN"
            ],
            [
                "gl_code" => "60-10-14-00",
                "entity_type" => "YAYASAN"
            ],
            [
                "gl_code" => "60-10-15-00",
                "entity_type" => "YAYASAN",
                "name" => "12x 35,000 = 420,000"
            ],
            [
                "gl_code" => "60-10-16-00",
                "entity_type" => "YAYASAN"
            ],

            [
                "gl_code" => "60-10-17-00",
                "entity_type" => "YAYASAN",
                "name" => "4 ruang kelas x 1,000,000
boxes, cat, printing (agreement, timetable, tag), karton, kertas origami, impra board, lem kertas, masking tape,
trolley, drawer, glue tag"
            ],
            [
                "gl_code" => "60-10-18-00",
                "entity_type" => "YAYASAN",
                "name" => "64x 250,000 = 16,000,000
krayon, pensil, pensil warna, spidol, kapur tulis, rautan, penghapus, rautan, gunting, penggaris, stationary boxes, baterai, sapu kecil, sticky notes"
            ],
            [
                "gl_code" => "60-10-19-00",
                "entity_type" => "YAYASAN"
            ],
            [
                "gl_code" => "60-10-20-00",
                "entity_type" => "YAYASAN"
            ],
            [
                "gl_code" => "60-10-21-00",
                "entity_type" => "YAYASAN",
                "name" => "Diknas (pemberkasan KOSP, pelatihan operator dapodik, pertemuan diknas, rapat IGTKI)"
            ],
            [
                "gl_code" => "60-10-22-00",
                "entity_type" => "YAYASAN"
            ],
            [
                "gl_code" => "60-10-23-00",
                "entity_type" => "YAYASAN"
            ],
            [
                "gl_code" => "60-10-24-00",
                "entity_type" => "YAYASAN",
                "name" => "Pesta Rakyat, Heroes Day, Father's Day, Mother's Day, Teacher's Day, Christmas,Bukber, Earth Day, TPN, Family Gathering  
64x25,000x10 = 16,000,000"
            ],
            [
                "gl_code" => "60-10-25-00",
                "entity_type" => "YAYASAN"
            ],
            [
                "gl_code" => "60-10-26-00",
                "entity_type" => "YAYASAN"
            ],
            [
                "gl_code" => "60-10-27-00",
                "entity_type" => "YAYASAN"
            ],
            [
                "gl_code" => "60-10-28-00",
                "entity_type" => "YAYASAN"
            ],

            [
                "gl_code" => "60-10-20-00",
                "entity_type" => "YAYASAN",
                "name" => "Sentra Vaksin"
            ],
            [
                "gl_code" => "60-10-20-00",
                "entity_type" => "YAYASAN",
                "name" => "Pengadaan Vaksin (BIAS, Obat Cacing, Vit A) - 
konsumsi tenaga medis : 250,000 x 4 sesi "
            ],
            [
                "gl_code" => "60-10-20-00",
                "entity_type" => "YAYASAN",
                "name" => "Pengobatan RS : 64x43,500 = 2,784, 000"
            ],
            [
                "gl_code" => "60-10-20-00",
                "entity_type" => "YAYASAN"
            ],

            [
                "gl_code" => "60-10-21-00",
                "entity_type" => "YAYASAN",
                "name" => "PYP Annual Fee"
            ],
            [
                "gl_code" => "60-10-21-00",
                "entity_type" => "YAYASAN",
                "name" => "Kontribusi acara kedinasan - PMI, perayaan hari besar
PMI : 2000/anak x 64 x 12 = 1,536,000
Transport ke diknas = 464,000"
            ],
            [
                "gl_code" => "60-10-21-00",
                "entity_type" => "YAYASAN",
                "name" => "Visitasi Pengawas 
250,000 x 12 = 3,000,000
"
            ],
            [
                "gl_code" => "60-10-21-00",
                "entity_type" => "YAYASAN",
                "name" => "Izin operasional = 5,000,000"
            ],
            [
                "gl_code" => "60-10-21-00",
                "entity_type" => "YAYASAN",
                "name" => "LMS sekolah.mu 
64 x 30,000 x 12 = 23,040,000"
            ],
            [
                "gl_code" => "60-10-21-00",
                "entity_type" => "YAYASAN",
                "name" => "Iuran Gugus : 10 (guru) x 20,000 x12  = 2,400,000
IGTKI           : 10 x 5,000x12               =     600,000
PGRI            :  10x 6,000x12               =     720,000
---------------------------------------------------------------------------
                                                                3,720,000
"
            ],
            [
                "gl_code" => "60-10-21-00",
                "entity_type" => "YAYASAN",
                "name" => "ANPS Institutional Membership"
            ],
            [
                "gl_code" => "60-10-21-00",
                "entity_type" => "YAYASAN",
                "name" => "PYP Dunia membership"
            ],
            [
                "gl_code" => "60-10-21-00",
                "entity_type" => "YAYASAN",
                "name" => "SKTB (ijazah, legalisir, rapor nasional)"
            ],
            [
                "gl_code" => "60-10-21-00",
                "entity_type" => "YAYASAN",
                "name" => "KOSP"
            ],
            [
                "gl_code" => "60-10-21-00",
                "entity_type" => "YAYASAN",
                "name" => "ANBK kelas 5 ( Konsumsi, transport pengawas silang, dll)"
            ],
            [
                "gl_code" => "60-10-21-00",
                "entity_type" => "YAYASAN",
                "name" => "Iuran gudep pramuka"
            ],
            [
                "gl_code" => "60-10-21-00",
                "entity_type" => "YAYASAN",
                "name" => "Akreditasi"
            ],
            [
                "gl_code" => "60-10-21-00",
                "entity_type" => "YAYASAN",
                "name" => "Kunjungan tamu dinas
snack : 100,000 x 12  = 1,200,000
Audiensi RT/RW dan warga 
25 KK x 2 x 10,000  (snack )  =  500,000
"
            ],
            [
                "gl_code" => "60-10-21-00",
                "entity_type" => "YAYASAN",
                "name" => "Pengurusan mutasi, rapat wilayah
transport cikal-diknas pp : 50,000x12 = 600,000
seragam batik IGTKI  : 250,000
acara pisah sambut & akhir tahun   : 2,500,000
-------------------------------------------------------------------------
                                                           3,350,000"
            ],
            [
                "gl_code" => "60-10-21-00",
                "entity_type" => "YAYASAN",
                "name" => "A (amplop, kertas berlogo, materai, dll)
amplop kecil  (1 rim) = 200,000
amplop besar (1 rim) = 200, 000
kertas kop TK (1 rim)  = 200,000
materai 10 x 10,000 = 100,000"
            ],

            [
                "gl_code" => "70-20-23-00",
                "entity_type" => "YAYASAN",
                "name" => "Home visit 
30x100,000 = 3,000,000"
            ],
            [
                "gl_code" => "60-10-22-00",
                "entity_type" => "YAYASAN"
            ],
            [
                "gl_code" => "60-10-22-00",
                "entity_type" => "YAYASAN",
                "name" => "Psikotest (akan dibayar oleh calon ortu baru)
48x850,000 (psikotest arsaya) = 40,850,000"
            ],
            [
                "gl_code" => "60-10-22-00",
                "entity_type" => "YAYASAN"
            ],
            [
                "gl_code" => "60-10-22-00",
                "entity_type" => "YAYASAN"
            ],
            [
                "gl_code" => "60-10-22-00",
                "entity_type" => "YAYASAN"
            ],
            [
                "gl_code" => "60-10-22-00",
                "entity_type" => "YAYASAN"
            ],
            [
                "gl_code" => "60-10-22-00",
                "entity_type" => "YAYASAN"
            ],
            [
                "gl_code" => "60-10-22-00",
                "entity_type" => "YAYASAN"
            ],

            [
                "gl_code" => "60-10-09-00",
                "entity_type" => "YAYASAN",
                "name" => "Annual Printed Subscription
Langganan Majalah (natgeo, bobo, bee magazine)"
            ],
            [
                "gl_code" => "60-10-09-00",
                "entity_type" => "YAYASAN",
                "name" => "ATK (tali rami,label buku,sampul plastik , dll)"
            ],
            [
                "gl_code" => "60-10-09-00",
                "entity_type" => "YAYASAN"
            ],
            [
                "gl_code" => "60-10-09-00",
                "entity_type" => "YAYASAN",
                "name" => "SLIM (senayan library management system)"
            ],
            [
                "gl_code" => "60-10-09-00",
                "entity_type" => "YAYASAN",
                "name" => "Annual Digital Subscription (get.epic)"
            ],
            [
                "gl_code" => "60-10-09-00",
                "entity_type" => "YAYASAN",
                "name" => "E-book ( RAZ Kids)"
            ],
            [
                "gl_code" => "60-10-09-00",
                "entity_type" => "YAYASAN",
                "name" => "Teaching Aids (Finger Puppet/set, Papan Tulis/ Papan Big Book, Board Games,Kartu bergambar belajar membaca, dll"
            ],
            [
                "gl_code" => "60-10-09-00",
                "entity_type" => "YAYASAN",
                "name" => "Laundry bantal dan boneka"
            ],
            [
                "gl_code" => "60-10-09-00",
                "entity_type" => "YAYASAN",
                "name" => "Student librarian"
            ],
            [
                "gl_code" => "60-10-09-00",
                "entity_type" => "YAYASAN",
                "name" => "Pembelian buku
326 buku x 50,000 = 16,300,000"
            ],

            [
                "gl_code" => "60-10-23-00",
                "entity_type" => "YAYASAN",
                "name" => "New parents gathering & 5 stars PMW, Parents Briefing Session (4 kali), curpress 
Konsumsi : 64x2x6x10,000 = 7,680,000
Sewa Kursi : 750,000 x 6  = 4,500,000
                                            ------------------
                                             12,180,000"
            ],
            [
                "gl_code" => "60-10-23-00",
                "entity_type" => "YAYASAN",
                "name" => "Positive Discipline (RJ), Early Reading (RJ)  Writing Traits (RS) 
sewa kursi : 750,000x3 = 2,250,000
snack : 64x2x3x10,000 = 3,840,000
                                        -------------------
                                       6,090,000"
            ],
            [
                "gl_code" => "60-10-23-00",
                "entity_type" => "YAYASAN",
                "name" => "Fee Keluarga Kita : 2 (guru) x 75,000 = 150,000
                                4 (parep)  x 75,000 = 150,000
snack dan lunch  CTM : 2 x 40,000 = 80,000
snack and lunch pembicara : 2 x 50,000 = 100,000
Fee Pengajian (5x10,000,000x50%) :  25,000,000
snack parents : 64x2x6x10,000  = 7,680,000
Fee Pendeta (4x) : 10,000,000
snack = 10x2x6x10,000  = 1,200,000
------------------------------------------------------------------
                       44,360,000"
            ],
            [
                "gl_code" => "60-10-23-00",
                "entity_type" => "YAYASAN",
                "name" => "Ceramah Pintar (snack, fee narasumber, hampers)"
            ],
            [
                "gl_code" => "60-10-23-00",
                "entity_type" => "YAYASAN",
                "name" => "Ceramah Pintar (snack, fee narasumber, hampers)"
            ],

            [
                "gl_code" => "60-10-24-00",
                "entity_type" => "YAYASAN",
                "name" => "Pesta rakyat, house activity, assembly"
            ],
            [
                "gl_code" => "60-10-24-00",
                "entity_type" => "YAYASAN",
                "name" => "Pesta rakyat, house activity, assembly"
            ],
            [
                "gl_code" => "60-10-24-00",
                "entity_type" => "YAYASAN",
                "name" => "PYP Exhibition (konsumsi tamu, orangtua, fee student usher, sewa gedung)"
            ],
            [
                "gl_code" => "60-10-24-00",
                "entity_type" => "YAYASAN",
                "name" => "Moving up (snack, goodie bag) 
snack : 23x2x15,000 = 690,000
goodie bag : 23x50,000 = 1,150,000
ongkir : 250,000"
            ],
            [
                "gl_code" => "60-10-24-00",
                "entity_type" => "YAYASAN",
                "name" => "Moving up (panggung, back drop) 
Panggung ; 5,000,000
Backdrop : 1,000,000"
            ],
            [
                "gl_code" => "60-10-24-00",
                "entity_type" => "YAYASAN",
                "name" => "Breakfast club dengan parents reps 
4 (parents rep x 100,000 x 4 = 1,600,000"
            ],
            [
                "gl_code" => "60-10-24-00",
                "entity_type" => "YAYASAN",
                "name" => "Presentasi kurikulum crucial levels (konsumsi) 
30 x 15,000"
            ],
            [
                "gl_code" => "60-10-24-00",
                "entity_type" => "YAYASAN",
                "name" => "Perayaan hari besar keagamaan, nasional, internasional, olahraga"
            ],
            [
                "gl_code" => "60-10-24-00",
                "entity_type" => "YAYASAN",
                "name" => "Parents orientation Day, Program Briefing session, Parents rep meeting, three-way conference, student-led conference"
            ],
            [
                "gl_code" => "60-10-24-00",
                "entity_type" => "YAYASAN",
                "name" => "Bazaar sosial"
            ],
            [
                "gl_code" => "60-10-24-00",
                "entity_type" => "YAYASAN",
                "name" => "Bazaar sosial"
            ],

            [
                "gl_code" => "60-10-25-00",
                "entity_type" => "YAYASAN",
                "name" => "Bahan batik  (diberikan)"
            ],
            [
                "gl_code" => "60-10-25-00",
                "entity_type" => "YAYASAN",
                "name" => "Bahan batik  (dijual) 69,000/pcs x 45 = 3,105,000"
            ],
            [
                "gl_code" => "60-10-25-00",
                "entity_type" => "YAYASAN",
                "name" => "Kaos PE  (diberikan)"
            ],
            [
                "gl_code" => "60-10-25-00",
                "entity_type" => "YAYASAN",
                "name" => "Kaos PE  (dijual) 115,000/pcs x 45 = 5,175,000"
            ],
            [
                "gl_code" => "60-10-25-00",
                "entity_type" => "YAYASAN",
                "name" => "Bahan Krem  (diberikan)"
            ],
            [
                "gl_code" => "60-10-25-00",
                "entity_type" => "YAYASAN",
                "name" => "Bahan Krem  (dijual) 40,000/pcs x 45 = 1,800,000"
            ],
            [
                "gl_code" => "60-10-25-00",
                "entity_type" => "YAYASAN",
                "name" => "Kaos House 86,500/pcs x 45 = 3,892,500"
            ],
            [
                "gl_code" => "60-10-25-00",
                "entity_type" => "YAYASAN",
                "name" => "Kaos Polo  (diberikan)"
            ],
            [
                "gl_code" => "60-10-25-00",
                "entity_type" => "YAYASAN",
                "name" => "Kaos Polo  (dijual) 86,500/pcs x 45 = 3,892,500"
            ],
            [
                "gl_code" => "60-10-25-00",
                "entity_type" => "YAYASAN",
                "name" => "Seragam Pencak Silat"
            ],
            [
                "gl_code" => "60-10-25-00",
                "entity_type" => "YAYASAN",
                "name" => "Seragam Taekwondo 250,000/pcs x 10 = 2,500,000"
            ],
            [
                "gl_code" => "60-10-25-00",
                "entity_type" => "YAYASAN",
                "name" => "Seragam mini soccer"
            ],
            [
                "gl_code" => "60-10-25-00",
                "entity_type" => "YAYASAN",
                "name" => "Seragam Basket"
            ],
            [
                "gl_code" => "60-10-25-00",
                "entity_type" => "YAYASAN",
                "name" => "Seragam pramuka"
            ],
            [
                "gl_code" => "60-10-25-00",
                "entity_type" => "YAYASAN",
                "name" => "Merchandise moving up ceremony
"
            ],
            [
                "gl_code" => "60-10-25-00",
                "entity_type" => "YAYASAN"
            ],
            [
                "gl_code" => "60-10-25-00",
                "entity_type" => "YAYASAN"
            ],
            [
                "gl_code" => "60-10-25-00",
                "entity_type" => "YAYASAN"
            ],

            [
                "gl_code" => "60-10-28-00",
                "entity_type" => "YAYASAN",
                "name" => "Pembayaran XL Pasca Bayar nomor Sekolah Cikal 
50,000 x 12 = 600,000"
            ],
            [
                "gl_code" => "60-10-28-00",
                "entity_type" => "YAYASAN",
                "name" => "Reflective Journal 
15,000 x 64 = 960,000"
            ],
            [
                "gl_code" => "60-10-28-00",
                "entity_type" => "YAYASAN",
                "name" => "Writers Folder"
            ],
            [
                "gl_code" => "60-10-28-00",
                "entity_type" => "YAYASAN",
                "name" => "Kartu Penjemput"
            ],
            [
                "gl_code" => "60-10-28-00",
                "entity_type" => "YAYASAN",
                "name" => "Kartu penjemput"
            ],
            [
                "gl_code" => "60-10-28-00",
                "entity_type" => "YAYASAN",
                "name" => "Sticker Penjemput 
10,000 x 64 = 640,000"
            ],
            [
                "gl_code" => "60-10-28-00",
                "entity_type" => "YAYASAN",
                "name" => "Sticker Penjemput"
            ],
            [
                "gl_code" => "60-10-28-00",
                "entity_type" => "YAYASAN",
                "name" => "Kartu ID Card 
12,000 x 48 (murid baru) x5  = 2,880,000"
            ],
            [
                "gl_code" => "60-10-28-00",
                "entity_type" => "YAYASAN",
                "name" => "Kartu ID Card"
            ],
            [
                "gl_code" => "60-10-28-00",
                "entity_type" => "YAYASAN",
                "name" => "Tinta ID Card Black"
            ],
            [
                "gl_code" => "60-10-28-00",
                "entity_type" => "YAYASAN",
                "name" => "Tinta ID Card YMCKO"
            ],
            [
                "gl_code" => "60-10-28-00",
                "entity_type" => "YAYASAN",
                "name" => "Kantong plastik/packaging
2 pak x 17, 000"
            ],
            [
                "gl_code" => "60-10-28-00",
                "entity_type" => "YAYASAN",
                "name" => "Karangan Bunga Duka"
            ],
            [
                "gl_code" => "60-10-28-00",
                "entity_type" => "YAYASAN",
                "name" => "buku kerja siswa"
            ],
            [
                "gl_code" => "60-10-28-00",
                "entity_type" => "YAYASAN",
                "name" => "Sertifikat PYP, Cikal"
            ],
            [
                "gl_code" => "60-10-28-00",
                "entity_type" => "YAYASAN",
                "name" => "A (amplop logo, kertas logo, dll)"
            ],
            [
                "gl_code" => "60-10-28-00",
                "entity_type" => "YAYASAN",
                "name" => "Buku rapor"
            ],
            [
                "gl_code" => "60-10-28-00",
                "entity_type" => "YAYASAN",
                "name" => "Web book
61,000 x 64 = 3,904,000"
            ],
            [
                "gl_code" => "60-10-28-00",
                "entity_type" => "YAYASAN"
            ],

            [
                "gl_code" => "60-10-15-00",
                "entity_type" => "YAYASAN"
            ],
            [
                "gl_code" => "60-10-15-00",
                "entity_type" => "YAYASAN"
            ],
            [
                "gl_code" => "60-10-15-00",
                "entity_type" => "YAYASAN"
            ],
            [
                "gl_code" => "60-10-15-00",
                "entity_type" => "YAYASAN"
            ],

            [
                "gl_code" => "70-20-32-00",
                "entity_type" => "YAYASAN",
                "name" => "Flight/Transportation"
            ],
            [
                "gl_code" => "70-20-32-00",
                "entity_type" => "YAYASAN",
                "name" => "Accomodation / Hotel"
            ],
            [
                "gl_code" => "70-20-32-00",
                "entity_type" => "YAYASAN",
                "name" => "Allowance / BTO"
            ],
            [
                "gl_code" => "70-20-32-00",
                "entity_type" => "YAYASAN",
                "name" => "Flight/Transportation"
            ],
            [
                "gl_code" => "70-20-32-00",
                "entity_type" => "YAYASAN",
                "name" => "Accomodation / Hotel"
            ],
            [
                "gl_code" => "70-20-32-00",
                "entity_type" => "YAYASAN",
                "name" => "Allowance / BTO"
            ],
            [
                "gl_code" => "70-20-32-00",
                "entity_type" => "YAYASAN",
                "name" => "Flight/Transportation"
            ],
            [
                "gl_code" => "70-20-32-00",
                "entity_type" => "YAYASAN",
                "name" => "Accomodation / Hotel"
            ],
            [
                "gl_code" => "70-20-32-00",
                "entity_type" => "YAYASAN",
                "name" => "Allowance / BTO"
            ],
            [
                "gl_code" => "70-20-32-00",
                "entity_type" => "YAYASAN",
                "name" => "Flight/Transportation"
            ],
            [
                "gl_code" => "70-20-32-00",
                "entity_type" => "YAYASAN",
                "name" => "Accomodation / Hotel"
            ],
            [
                "gl_code" => "70-20-32-00",
                "entity_type" => "YAYASAN",
                "name" => "Allowance / BTO"
            ],

            [
                "gl_code" => "70-20-30-00",
                "entity_type" => "YAYASAN"
            ],
            [
                "gl_code" => "70-20-30-00",
                "entity_type" => "YAYASAN"
            ],
            [
                "gl_code" => "70-20-30-00",
                "entity_type" => "YAYASAN"
            ],

            [
                "gl_code" => "50-61-00-00",
                "entity_type" => "YAYASAN"
            ],
            [
                "gl_code" => "50-62-00-00",
                "entity_type" => "YAYASAN"
            ],
            [
                "gl_code" => "50-63-00-00",
                "entity_type" => "YAYASAN"
            ],
            [
                "gl_code" => "50-64-00-00",
                "entity_type" => "YAYASAN",
                "name" => "Psikotest (akan dibayar oleh calon ortu baru)
48x850,000 (psikotest arsaya) = 40,850,000"
            ],
            [
                "gl_code" => "50-65-00-00",
                "entity_type" => "YAYASAN"
            ],
            [
                "gl_code" => "50-66-00-00",
                "entity_type" => "YAYASAN"
            ],
            [
                "gl_code" => "50-67-00-00",
                "entity_type" => "YAYASAN"
            ],
            [
                "gl_code" => "50-73-00-00",
                "entity_type" => "YAYASAN"
            ],

            [
                "gl_code" => "50-61-00-00",
                "entity_type" => "YAYASAN",
                "name" => "Bahan batik  (dijual) 69,000/pcs x 45 = 3,105,000"
            ],

            [
                "gl_code" => "50-61-00-00",
                "entity_type" => "YAYASAN",
                "name" => "Kaos PE  (dijual) 115,000/pcs x 45 = 5,175,000"
            ],

            [
                "gl_code" => "50-61-00-00",
                "entity_type" => "YAYASAN",
                "name" => "Bahan Krem  (dijual) 40,000/pcs x 45 = 1,800,000"
            ],
            [
                "gl_code" => "50-61-00-00",
                "entity_type" => "YAYASAN",
                "name" => "Kaos House 86,500/pcs x 45 = 3,892,500"
            ],

            [
                "gl_code" => "50-61-00-00",
                "entity_type" => "YAYASAN",
                "name" => "Kaos Polo  (dijual) 86,500/pcs x 45 = 3,892,500"
            ],

            [
                "gl_code" => "50-61-00-00",
                "entity_type" => "YAYASAN",
                "name" => "Seragam Taekwondo 250,000/pcs x 10 = 2,500,000"
            ]
        ];

        try {
            DB::beginTransaction();
            $this->createCoaSub($lebakBulus, 'Cilandak Barat');
            $this->createCoaSub($serpong, 'Setu');
            $this->createCoaSub($bandung, 'Taman Sari');
            $this->createCoaSub($surabaya, 'Lontar');
            DB::commit();
        }catch (\Exception $e){
            DB::rollBack();
            dd($e->getMessage());
        }



    }

    public function createCoaSub($coaSubs, $subdistrict){
        $businessId = 1;
        $locations = BusinessLocation::query()
            ->where('sub_district', $subdistrict)
            ->get();
        foreach ($coaSubs as $coaSub){
            $coa = ChartOfAccount::query()
                ->where('gl_code', $coaSub['gl_code'])
                ->where('entity_type', $coaSub['entity_type'])
                ->first();
            foreach ($locations as $location){
                if(!blank($coa)){
                    $site['business_entities_id'] = $location->id;
                    $site['coa_id'] = $coa->id;
                    $site['business_id'] = $businessId;
                    CoaSub::create($site);
                }
            }
        }
    }
}
