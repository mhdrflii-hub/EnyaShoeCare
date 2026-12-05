<?php

namespace Database\Seeders;

use App\Models\CompanyProfile;
use Illuminate\Database\Seeder;

class CompanyProfileSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        CompanyProfile::query()->firstOrCreate(
            ['name' => 'EnyaShoeCare'],
            [
                'tagline' => 'Premium Shoe Care',
                'description' => 'EnyaShoeCare menyediakan layanan perawatan sepatu mulai dari cleaning, treatment hingga repaint dengan perhatian pada material dan kebutuhan sepatu.',
                'history' => 'EnyaShoeCare membantu merawat sepatu agar tetap bersih, nyaman, dan siap menemani aktivitas. Setiap pasang ditangani dengan memperhatikan jenis bahan dan kebutuhan perawatannya.',
                'address' => 'Jl. H. Maksum, RT.04/RW.02, Sawangan Baru, Kec. Sawangan, Kota Depok, Jawa Barat.',
                'whatsapp' => '0857 7015 9694',
                'email' => 'enyashoecare@gmail.com',
                'operating_hours' => 'Senin–Sabtu, pukul 09.00–17.00 WIB.',
                'service_area' => 'Melayani area Sawangan dan sekitarnya.',
                'social_links' => null,
                'image' => null,
                'is_active' => true,
            ],
        );
    }
}
