<?php

namespace Database\Seeders;

use App\Models\Hobby;
use App\Models\Profile;
use App\Models\Project;
use App\Models\Skill;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        Profile::create([
            'nama_lengkap'      => 'Ahsani Taqwim Sabiq',
            'nama_panggilan'    => 'Tio Kojima',
            'sapaan'            => 'Halo, saya Tio Kojima',
            'deskripsi_singkat' => 'Saya baru memulai menggunakan teknologi web untuk membuat website.',
            'foto_url'          => 'https://i.redd.it/mm7ysy982v4g1.jpg',
            'tempat_lahir'      => 'Karawang, Jawa Barat',
            'tanggal_lahir'     => '2005-06-26',
            'tentang'           => 'Saya sedang mempelajari dunia teknologi informasi dan pemrograman.',
        ]);

        foreach (['Bermain game', 'Belajar pemrograman', 'Mendengarkan musik', 'Menonton film'] as $nama) {
            Hobby::create(['nama' => $nama]);
        }

        foreach (['HTML', 'CSS', 'Python', 'C++'] as $nama) {
            Skill::create(['nama' => $nama, 'tingkat' => 'Dasar']);
        }

        $projects = [
            ['Website Portofolio', 'Website sederhana menggunakan HTML, CSS, dan Bootstrap.'],
            ['Kalkulator C++', 'Program untuk menghitung operasi matematika dasar.'],
            ['Sorting Python', 'Program latihan untuk mengurutkan data sederhana.'],
        ];
        foreach ($projects as [$judul, $deskripsi]) {
            Project::create(['judul' => $judul, 'deskripsi' => $deskripsi]);
        }
    }
}
