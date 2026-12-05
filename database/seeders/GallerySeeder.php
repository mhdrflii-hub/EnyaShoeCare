<?php

namespace Database\Seeders;

use App\Models\Gallery;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class GallerySeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $galleries = [
            [
                'title' => 'Ilustrasi Before-After: Deep Clean',
                'description' => 'Ilustrasi demonstrasi untuk kategori Deep Clean; gambar ini bukan dokumentasi hasil pekerjaan nyata EnyaShoeCare. Deep Clean merupakan pembersihan menyeluruh yang disesuaikan dengan material dan kondisi sepatu.',
                'category' => 'Deep Clean',
                'before_image' => 'services/fast-clean.jpg',
                'after_image' => 'services/deep-clean.jpg',
                'status' => 'published',
            ],
            [
                'title' => 'Ilustrasi Before-After: Unyellowing',
                'description' => 'Ilustrasi demonstrasi untuk kategori Unyellowing; gambar ini bukan dokumentasi hasil pekerjaan nyata EnyaShoeCare. Treatment ini ditujukan untuk membantu mengurangi tampilan kekuningan pada sol tertentu, dengan hasil bergantung pada kondisi material.',
                'category' => 'Unyellowing',
                'before_image' => 'services/whitening.jpg',
                'after_image' => 'services/unyellowing.jpg',
                'status' => 'published',
            ],
            [
                'title' => 'Ilustrasi Before-After: Repaint',
                'description' => 'Ilustrasi demonstrasi untuk kategori Repaint; gambar ini bukan dokumentasi hasil pekerjaan nyata EnyaShoeCare. Pengecatan ulang memerlukan pemeriksaan bahan dan persiapan permukaan sebelum warna diaplikasikan.',
                'category' => 'Repaint',
                'before_image' => 'services/repaint-midsole.jpg',
                'after_image' => 'services/repaint.jpg',
                'status' => 'published',
            ],
            [
                'title' => 'Ilustrasi Before-After: Suede Care',
                'description' => 'Ilustrasi demonstrasi untuk kategori Suede Care; gambar ini bukan dokumentasi hasil pekerjaan nyata EnyaShoeCare. Suede perlu ditangani dengan alat dan metode yang menjaga tekstur seratnya.',
                'category' => 'Suede Care',
                'before_image' => 'services/suede-care.jpg',
                'after_image' => 'services/fast-clean.jpg',
                'status' => 'published',
            ],
            [
                'title' => 'Ilustrasi Before-After: Leather Care',
                'description' => 'Ilustrasi demonstrasi untuk kategori Leather Care; gambar ini bukan dokumentasi hasil pekerjaan nyata EnyaShoeCare. Pembersih dan conditioner sebaiknya dipilih sesuai jenis kulit dan diuji pada area tersembunyi.',
                'category' => 'Leather Care',
                'before_image' => 'services/leather-care.jpg',
                'after_image' => 'services/repaint-midsole.jpg',
                'status' => 'published',
            ],
            [
                'title' => 'Ilustrasi Before-After: Bag Cleaning',
                'description' => 'Ilustrasi demonstrasi untuk kategori Bag Cleaning; gambar ini bukan dokumentasi hasil pekerjaan nyata EnyaShoeCare. Bahan tas perlu diperiksa terlebih dahulu agar metode pembersihan sesuai dan tidak merusak warna maupun lapisan.',
                'category' => 'Bag Cleaning',
                'before_image' => 'services/bag-cleaning.jpg',
                'after_image' => 'gallery/bag-clean-after.svg',
                'status' => 'published',
            ],
        ];

        foreach ($galleries as $gallery) {
            Gallery::query()->updateOrCreate(
                ['title' => $gallery['title']],
                $gallery,
            );
        }
    }
}
