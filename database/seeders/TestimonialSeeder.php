<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Testimonial;

class TestimonialSeeder extends Seeder
{
    public function run(): void
    {
        $samples = [
            ['name' => 'Andi', 'comment' => 'Setelah 3 minggu menggunakan aplikasi, nyeri saya berkurang drastis.'],
            ['name' => 'Sari', 'comment' => 'Latihan yang jelas dan mudah diikuti. Sangat membantu.'],
            ['name' => 'Budi', 'comment' => 'Home visit membuat saya bisa terapi tanpa harus keluar rumah.'],
            ['name' => 'Rina', 'comment' => 'Terapisnya sabar dan memberikan panduan yang detail.'],
            ['name' => 'Lina', 'comment' => 'Program rehabilitasi pasca operasi sangat efektif.'],
        ];

        foreach ($samples as $s) {
            Testimonial::create(array_merge($s, ['approved' => true]));
        }
    }
}
