<?php

namespace Database\Seeders;

use App\Models\RefJenisLayanan;
use App\Models\RefLayanan;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Jenis layanan berdasarkan permintaan: A (Latihan & Pemulihan), B (Digital), C (Home Visit)
        $jenis_layanan = [
            'Latihan & Pemulihan',
            'Digital / Aplikasi',
            'Home Visit'
        ];

        foreach ($jenis_layanan as $value) {
            RefJenisLayanan::firstOrCreate(['nama' => $value]);
        }

        // Ambil ID dari jenis layanan yang baru dibuat
        $idA = RefJenisLayanan::where('nama', 'Latihan & Pemulihan')->first()->id;
        $idB = RefJenisLayanan::where('nama', 'Digital / Aplikasi')->first()->id;
        $idC = RefJenisLayanan::where('nama', 'Home Visit')->first()->id;

        $layanan = [
            // A. Latihan & Pemulihan
            ['nama' => 'Latihan untuk Nyeri Punggung', 'jenis_layanan_id' => $idA, 'deskripsi' => 'Program latihan untuk mengurangi nyeri punggung dan memperkuat otot inti.', 'biaya' => 0],
            ['nama' => 'Latihan untuk Nyeri Leher', 'jenis_layanan_id' => $idA, 'deskripsi' => 'Latihan peregangan dan penguatan untuk mengurangi nyeri leher.', 'biaya' => 0],
            ['nama' => 'Latihan untuk Nyeri Lutut', 'jenis_layanan_id' => $idA, 'deskripsi' => 'Program rehabilitasi lutut pasca cedera atau operasi.', 'biaya' => 0],
            ['nama' => 'Latihan untuk Cedera Bahu', 'jenis_layanan_id' => $idA, 'deskripsi' => 'Progresif program rehabilitasi bahu.', 'biaya' => 0],
            ['nama' => 'Latihan Pasca Operasi', 'jenis_layanan_id' => $idA, 'deskripsi' => 'Latihan yang disesuaikan untuk pemulihan pasca operasi.', 'biaya' => 0],
            ['nama' => 'Rehabilitasi Olahraga', 'jenis_layanan_id' => $idA, 'deskripsi' => 'Program untuk atlet kembali ke performa optimal.', 'biaya' => 0],

            // B. Digital / Aplikasi
            ['nama' => 'Video Latihan Interaktif', 'jenis_layanan_id' => $idB, 'deskripsi' => 'Video latihan berbasis bagian tubuh melalui fitur Body Region.', 'biaya' => 0],
            ['nama' => 'Jadwal & Progress Harian', 'jenis_layanan_id' => $idB, 'deskripsi' => 'Fitur penjadwalan dan monitoring progress harian.', 'biaya' => 0],
            ['nama' => 'Konsultasi Online', 'jenis_layanan_id' => $idB, 'deskripsi' => 'Sesi konsultasi dengan terapis via video call.', 'biaya' => 0],

            // C. Home Visit
            ['nama' => 'Home Visit - Pemeriksaan & Terapi', 'jenis_layanan_id' => $idC, 'deskripsi' => 'Terapis datang ke rumah untuk pemeriksaan dan terapi.', 'biaya' => 150000],
            ['nama' => 'Home Visit - Sesi Lanjutan', 'jenis_layanan_id' => $idC, 'deskripsi' => 'Sesi lanjutan dengan jadwal fleksibel.', 'biaya' => 125000],
            ['nama' => 'Home Visit - Paket Mingguan', 'jenis_layanan_id' => $idC, 'deskripsi' => 'Paket terapi mingguan dengan biaya transparan.', 'biaya' => 500000],
        ];

        foreach ($layanan as $value) {
            RefLayanan::updateOrCreate(
                ['nama' => $value['nama']],
                ['jenis_layanan_id' => $value['jenis_layanan_id'], 'deskripsi' => $value['deskripsi'], 'biaya' => $value['biaya']]
            );
        }
    }
}
