<?php

namespace Database\Seeders;

use App\Models\Dinas;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $emails = [

            'Dinas Pendidikan' => 'admin.disdik@dashboardgresik.id',
            'Dinas Kesehatan' => 'admin.dinkes@dashboardgresik.id',
            'Dinas Kependudukan dan Pencatatan Sipil' => 'admin.disdukcapil@dashboardgresik.id',
            'Dinas Penanaman Modal dan Pelayanan Terpadu Satu Pintu' => 'admin.dpmptsp@dashboardgresik.id',
            'Dinas Tenaga Kerja' => 'admin.disnaker@dashboardgresik.id',
            'Dinas Koperasi, Usaha Mikro, Perindustrian dan Perdagangan' => 'admin.diskoperindag@dashboardgresik.id',
            'Dinas Pertanian' => 'admin.dispertan@dashboardgresik.id',
            'Dinas Kelautan, Perikanan dan Peternakan' => 'admin.dkpp@dashboardgresik.id',
            'Dinas Pariwisata, Ekonomi Kreatif, Kebudayaan, Kepemudaan dan Olahraga' => 'admin.disparekraf@dashboardgresik.id',
            'Dinas Pekerjaan Umum dan Tata Ruang' => 'admin.dputr@dashboardgresik.id',
            'Dinas Cipta Karya, Perumahan dan Kawasan Permukiman' => 'admin.ciptakarya@dashboardgresik.id',
            'Dinas Lingkungan Hidup' => 'admin.dlh@dashboardgresik.id',
            'Dinas Perhubungan' => 'admin.dishub@dashboardgresik.id',
            'Dinas Perumahan, Kawasan Permukiman dan Pertanahan' => 'admin.perkimtan@dashboardgresik.id',
            'Dinas Komunikasi dan Informatika' => 'admin.diskominfo@dashboardgresik.id',
            'Dinas Keluarga Berencana, Pemberdayaan Perempuan dan Perlindungan Anak' => 'admin.dkbpppa@dashboardgresik.id',
            'Dinas Sosial' => 'admin.dinsos@dashboardgresik.id',
            'Dinas Pemberdayaan Masyarakat dan Desa' => 'admin.dpmd@dashboardgresik.id',
            'Dinas Pemadam Kebakaran dan Penyelamatan' => 'admin.damkar@dashboardgresik.id',

            'Badan Kepegawaian dan Pengembangan Sumber Daya Manusia' => 'admin.bkpsdm@dashboardgresik.id',
            'Badan Pendapatan, Pengelolaan Keuangan dan Aset Daerah' => 'admin.bppkad@dashboardgresik.id',
            'Badan Perencanaan Pembangunan, Penelitian dan Pengembangan Daerah' => 'admin.bappeda@dashboardgresik.id',
            'Badan Kesatuan Bangsa dan Politik' => 'admin.kesbangpol@dashboardgresik.id',
            'Badan Penanggulangan Bencana Daerah' => 'admin.bpbd@dashboardgresik.id',

        ];

        foreach (Dinas::all() as $dinas) {

            User::updateOrCreate(

                [
                    'email' => $emails[$dinas->nama_dinas],
                ],

                [
                    'name' => 'Admin ' . $dinas->nama_dinas,

                    'password' => Hash::make('password123'),

                    'role' => 'admin',

                    'is_active' => true,

                    'dinas_id' => $dinas->id,
                ]

            );

        }
    }
}