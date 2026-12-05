<?php

namespace Database\Seeders;

use App\Models\Article;
use Illuminate\Database\Seeder;

class ArticleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $articles = [
            [
                'title' => '5 Tips Merawat Sepatu Putih agar Tetap Bersih.',
                'slug' => '5-tips-merawat-sepatu-putih-agar-tetap-bersih',
                'excerpt' => 'Kebiasaan sederhana untuk membantu sepatu putih tetap bersih dan terawat di antara pemakaian.',
                'content' => implode("\n\n", [
                    '1. Sikat debu dan kotoran kering setelah sepatu digunakan agar noda tidak menumpuk pada permukaan putih.',
                    '2. Lepas tali bila memungkinkan, lalu bersihkan tali dan bagian dalam secara terpisah.',
                    '3. Pilih pembersih yang sesuai dengan material dan uji dahulu pada area kecil yang tidak mencolok.',
                    '4. Gunakan kain atau sikat lembut. Hindari merendam sepatu dan memakai pemutih rumah tangga yang dapat merusak warna, lem, atau tekstur.',
                    '5. Keringkan di tempat teduh dengan sirkulasi udara baik. Simpan hanya setelah sepatu benar-benar kering.',
                ]),
                'category' => 'Tips Perawatan',
                'thumbnail' => 'services/whitening.jpg',
                'published_at' => '2026-11-25 09:00:00',
                'status' => 'published',
            ],
            [
                'title' => 'Perbedaan Fast Clean dan Deep Clean.',
                'slug' => 'perbedaan-fast-clean-dan-deep-clean',
                'excerpt' => 'Kenali cakupan Fast Clean dan Deep Clean agar pilihan perawatan sesuai dengan kondisi sepatu.',
                'content' => implode("\n\n", [
                    'Fast Clean umumnya ditujukan untuk debu dan kotoran ringan dari pemakaian sehari-hari. Prosesnya lebih ringkas dan cocok ketika sepatu hanya membutuhkan penyegaran pada bagian yang mudah dijangkau.',
                    'Deep Clean mencakup pembersihan yang lebih menyeluruh pada bagian luar dan area lain sesuai material serta konstruksi sepatu. Tingkat kotoran, bahan, dan kondisi lem dapat memengaruhi tahapan yang aman dilakukan.',
                    'Kedua layanan bukan jaminan semua noda atau perubahan warna akan hilang. Noda lama, jamur, oksidasi, dan kerusakan material mungkin memerlukan treatment berbeda atau tetap meninggalkan bekas.',
                    'Sampaikan kondisi sepatu kepada penyedia jasa sebelum memilih layanan. Pemeriksaan awal membantu menentukan proses dan estimasi waktu yang lebih sesuai.',
                ]),
                'category' => 'Layanan',
                'thumbnail' => 'services/fast-clean.jpg',
                'published_at' => '2026-11-27 09:00:00',
                'status' => 'published',
            ],
            [
                'title' => 'Cara Merawat Sepatu Berbahan Suede.',
                'slug' => 'cara-merawat-sepatu-berbahan-suede',
                'excerpt' => 'Langkah hati-hati untuk menjaga tekstur suede dan mengurangi risiko noda saat perawatan.',
                'content' => implode("\n\n", [
                    'Suede memiliki permukaan berserat yang mudah berubah jika digosok terlalu keras atau terkena banyak air. Setelah dipakai, biarkan sepatu kering lalu angkat debu dengan sikat khusus suede secara perlahan.',
                    'Untuk noda ringan, gunakan penghapus suede atau alat yang memang dirancang untuk material tersebut. Coba pada area tersembunyi terlebih dahulu karena warna dan hasilnya dapat berbeda pada tiap sepatu.',
                    'Jika terkena cairan, tekan perlahan menggunakan kain bersih dan kering; jangan menggosok noda atau menggunakan pengering panas. Isi sepatu dengan kertas bersih agar bentuknya terjaga selama proses pengeringan alami.',
                    'Lindungi sepatu dari hujan dan simpan di tempat kering dengan sirkulasi udara. Noda minyak atau noda yang sudah lama sebaiknya ditangani dengan metode khusus, bukan deterjen umum.',
                ]),
                'category' => 'Material',
                'thumbnail' => 'services/suede-care.jpg',
                'published_at' => '2026-11-29 09:00:00',
                'status' => 'published',
            ],
            [
                'title' => 'Mengenal Unyellowing untuk Sol Sepatu.',
                'slug' => 'mengenal-unyellowing-untuk-sol-sepatu',
                'excerpt' => 'Pahami penyebab sol menguning dan hal yang perlu diketahui sebelum memilih treatment unyellowing.',
                'content' => implode("\n\n", [
                    'Sol berwarna terang dapat menguning akibat usia material, paparan sinar, oksidasi, dan kondisi penyimpanan. Perubahan ini tidak selalu berasal dari kotoran di permukaan sehingga pencucian biasa belum tentu mengatasinya.',
                    'Unyellowing adalah treatment khusus yang ditujukan untuk membantu mengurangi tampilan kekuningan pada bagian sol tertentu. Hasilnya bergantung pada jenis bahan, tingkat oksidasi, usia sepatu, dan kondisi sebelumnya.',
                    'Proses biasanya memerlukan pemeriksaan material serta kontrol waktu dan paparan. Penggunaan bahan pemutih rumah tangga atau paparan matahari berlebihan dapat membuat warna tidak merata dan berisiko merusak sol.',
                    'Konsultasikan kondisi sepatu dan ekspektasi hasil sebelum treatment. Perubahan warna yang sangat dalam mungkin tidak dapat kembali seperti kondisi awal sepenuhnya.',
                ]),
                'category' => 'Treatment',
                'thumbnail' => 'services/unyellowing.jpg',
                'published_at' => '2026-12-01 09:00:00',
                'status' => 'published',
            ],
            [
                'title' => 'Pentingnya Perawatan Sepatu Kulit.',
                'slug' => 'pentingnya-perawatan-sepatu-kulit',
                'excerpt' => 'Perawatan yang tepat membantu sepatu kulit tetap bersih, lentur, dan nyaman digunakan.',
                'content' => implode("\n\n", [
                    'Sepatu kulit perlu dibersihkan secara berkala agar debu dan kotoran tidak menumpuk pada permukaan maupun jahitan. Gunakan kain lembut yang kering untuk mengangkat debu setelah pemakaian.',
                    'Pilih pembersih dan conditioner yang sesuai dengan jenis kulit. Uji produk pada bagian tersembunyi terlebih dahulu dan aplikasikan tipis mengikuti petunjuk produk, karena pemakaian berlebihan dapat mengubah warna atau kilap.',
                    'Hindari merendam sepatu kulit dan jauhkan dari panas langsung. Jika basah, tepuk perlahan dengan kain penyerap, isi dengan kertas bersih, lalu biarkan kering di tempat teduh.',
                    'Simpan sepatu dalam keadaan kering dan beri ruang agar sirkulasi udara tetap baik. Perawatan profesional dapat dipertimbangkan ketika ada noda membandel, kulit terasa sangat kering, atau warna mulai memudar.',
                ]),
                'category' => 'Material',
                'thumbnail' => 'services/leather-care.jpg',
                'published_at' => '2026-12-03 09:00:00',
                'status' => 'published',
            ],
            [
                'title' => 'Kapan Sepatu Membutuhkan Repaint?',
                'slug' => 'kapan-sepatu-membutuhkan-repaint',
                'excerpt' => 'Kenali tanda warna sepatu mulai memudar dan kapan repaint layak dipertimbangkan.',
                'content' => implode("\n\n", [
                    'Repaint dapat dipertimbangkan ketika warna sepatu memudar, terdapat goresan pada lapisan warna, atau tampilannya tidak lagi merata. Pemeriksaan perlu membedakan masalah cat dari kerusakan bahan atau struktur sepatu.',
                    'Sebelum pengecatan ulang, permukaan harus dibersihkan dan disiapkan sesuai jenis material. Warna, tingkat kilap, serta area yang akan dicat perlu disepakati agar hasil akhir sesuai kondisi dan karakter sepatu.',
                    'Repaint tidak memperbaiki sol yang terlepas, bahan yang robek, atau kerusakan struktur. Bagian tersebut memerlukan tindakan perbaikan lain dan sebaiknya diperiksa sebelum proses pengecatan.',
                    'Hasil dan daya tahan warna dipengaruhi kondisi awal, bahan, pemakaian, serta perawatan setelah pengerjaan. Minta penilaian terlebih dahulu dan ikuti petunjuk pengeringan sebelum sepatu digunakan kembali.',
                ]),
                'category' => 'Restorasi',
                'thumbnail' => 'services/repaint.jpg',
                'published_at' => '2026-12-05 09:00:00',
                'status' => 'published',
            ],
        ];

        foreach ($articles as $article) {
            Article::query()->updateOrCreate(
                ['slug' => $article['slug']],
                $article,
            );
        }
    }
}
