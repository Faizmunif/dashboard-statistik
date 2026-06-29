<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Dinas;

class DinasSeeder extends Seeder
{
    public function run(): void
    {
        $dinas = [

            "Dinas Pendidikan",
            "Dinas Kesehatan",
            "Dinas Kependudukan dan Pencatatan Sipil",
            "Dinas Penanaman Modal dan Pelayanan Terpadu Satu Pintu",
            "Dinas Tenaga Kerja",
            "Dinas Koperasi, Usaha Mikro, Perindustrian dan Perdagangan",
            "Dinas Pertanian",
            "Dinas Kelautan, Perikanan dan Peternakan",
            "Dinas Pariwisata, Ekonomi Kreatif, Kebudayaan, Kepemudaan dan Olahraga",
            "Dinas Pekerjaan Umum dan Tata Ruang",
            "Dinas Cipta Karya, Perumahan dan Kawasan Permukiman",
            "Dinas Lingkungan Hidup",
            "Dinas Perhubungan",
            "Dinas Perumahan, Kawasan Permukiman dan Pertanahan",
            "Dinas Komunikasi dan Informatika",
            "Dinas Keluarga Berencana, Pemberdayaan Perempuan dan Perlindungan Anak",
            "Dinas Sosial",
            "Dinas Pemberdayaan Masyarakat dan Desa",
            "Dinas Pemadam Kebakaran dan Penyelamatan",

            "Badan Kepegawaian dan Pengembangan Sumber Daya Manusia",
            "Badan Pendapatan, Pengelolaan Keuangan dan Aset Daerah",
            "Badan Perencanaan Pembangunan, Penelitian dan Pengembangan Daerah",
            "Badan Kesatuan Bangsa dan Politik",
            "Badan Penanggulangan Bencana Daerah",

        ];

        foreach ($dinas as $nama) {

            Dinas::firstOrCreate([
                'nama_dinas' => $nama,
            ]);

        }
    }
}