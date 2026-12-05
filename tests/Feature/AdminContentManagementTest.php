<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\CompanyProfile;
use App\Models\Gallery;
use App\Models\Service;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminContentManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_administrator_modules_render_with_the_shared_navigation(): void
    {
        $this->signInAdministrator();

        $this->get(route('admin.dashboard'))->assertOk()->assertSee('Dashboard');
        $this->get(route('admin.services.index'))->assertOk()->assertSee('Kelola Layanan');
        $this->get(route('admin.services.create'))->assertOk()->assertSee('Foto layanan');
        $this->get(route('admin.articles.index'))->assertOk()->assertSee('Kelola Artikel');
        $this->get(route('admin.articles.create'))->assertOk()->assertSee('Isi artikel');
        $this->get(route('admin.company-profiles.index'))->assertOk()->assertSee('Profil perusahaan');
        $this->get(route('admin.company-profiles.create'))->assertOk()->assertSee('Jam operasional');
        $this->get(route('admin.galleries.index'))->assertOk()->assertSee('Kelola galeri');
        $this->get(route('admin.galleries.create'))->assertOk()->assertSee('Foto before');
        $this->get(route('admin.reports.services'))->assertOk()->assertSee('Laporan daftar layanan');
    }

    public function test_service_can_be_created_updated_filtered_and_deleted_with_managed_images(): void
    {
        Storage::fake('public');
        $this->signInAdministrator();

        $this->post(route('admin.services.store'), [
            'name' => 'Spotless Clean',
            'description' => 'Pembersihan sepatu',
            'price' => '45000',
            'duration' => '2 hari',
            'category' => 'Cleaning',
            'status' => 'Tersedia',
            'image' => UploadedFile::fake()->image('first.png'),
        ])->assertRedirect(route('admin.services.index'));

        $service = Service::query()->where('name', 'Spotless Clean')->firstOrFail();
        $oldImage = $service->image;
        Storage::disk('public')->assertExists($oldImage);

        $this->put(route('admin.services.update', $service), [
            'name' => 'Spotless Deep Clean',
            'description' => 'Pembersihan mendalam',
            'price' => '55000',
            'duration' => '3 hari',
            'category' => 'Cleaning',
            'status' => 'Tidak Tersedia',
            'image' => UploadedFile::fake()->image('replacement.webp'),
        ])->assertRedirect(route('admin.services.index'));

        $service->refresh();
        $this->assertSame('Spotless Deep Clean', $service->name);
        $this->assertSame('Tidak Tersedia', $service->status);
        Storage::disk('public')->assertMissing($oldImage);
        Storage::disk('public')->assertExists($service->image);

        $this->get(route('admin.services.index', ['search' => 'Spotless', 'status' => 'Tidak Tersedia']))
            ->assertOk()
            ->assertSee('Spotless Deep Clean')
            ->assertDontSee('Deep Clean</strong>');

        $this->get(route('services.show', $service))->assertOk()->assertSee('Spotless Deep Clean');

        $this->delete(route('admin.services.destroy', $service))->assertRedirect(route('admin.services.index'));
        $this->assertDatabaseMissing('services', ['id' => $service->id]);
    }

    public function test_service_validation_rejects_negative_prices_and_unknown_categories(): void
    {
        $this->signInAdministrator();

        $this->from(route('admin.services.create'))
            ->post(route('admin.services.store'), [
                'name' => 'Invalid',
                'description' => 'Description',
                'price' => '-1',
                'duration' => '1 day',
                'category' => 'Unknown',
                'status' => 'Tersedia',
            ])
            ->assertRedirect(route('admin.services.create'))
            ->assertSessionHasErrors(['price', 'category']);

        $this->assertDatabaseMissing('services', ['name' => 'Invalid']);
    }

    public function test_service_upload_rejects_a_non_image_file(): void
    {
        Storage::fake('public');
        $this->signInAdministrator();

        $this->from(route('admin.services.create'))
            ->post(route('admin.services.store'), [
                'name' => 'Non Image Upload',
                'description' => 'Description',
                'price' => '25000',
                'duration' => '1 day',
                'category' => 'Cleaning',
                'status' => 'Tersedia',
                'image' => UploadedFile::fake()->create('payload.txt', 1, 'text/plain'),
            ])
            ->assertRedirect(route('admin.services.create'))
            ->assertSessionHasErrors('image');

        $this->assertDatabaseMissing('services', ['name' => 'Non Image Upload']);
    }

    public function test_articles_support_drafts_publishing_and_html_escaping(): void
    {
        $this->signInAdministrator();
        $articleData = [
            'title' => 'Cara Merawat Sepatu',
            'excerpt' => 'Ringkasan artikel',
            'content' => '<script>alert("xss")</script>',
            'category' => 'Tips',
            'status' => 'draft',
        ];

        $this->post(route('admin.articles.store'), $articleData)->assertRedirect(route('admin.articles.index'));
        $article = Article::query()->firstOrFail();
        $this->post(route('admin.articles.store'), $articleData)->assertRedirect(route('admin.articles.index'));
        $this->assertDatabaseHas('articles', ['slug' => 'cara-merawat-sepatu-2']);

        $this->get(route('articles.index'))->assertDontSee('Cara Merawat Sepatu');
        $this->get(route('articles.show', $article->slug))->assertNotFound();

        $this->put(route('admin.articles.update', $article), [
            ...$articleData,
            'status' => 'published',
            'published_at' => now()->format('Y-m-d H:i:s'),
        ])->assertRedirect(route('admin.articles.index'));

        $article->refresh();
        $this->get(route('articles.show', $article->slug))
            ->assertOk()
            ->assertSee('&lt;script&gt;', false)
            ->assertDontSee('<script>alert("xss")</script>', false);

        $this->delete(route('admin.articles.destroy', $article))->assertRedirect(route('admin.articles.index'));
        $this->assertDatabaseMissing('articles', ['id' => $article->id]);
    }

    public function test_company_profile_updates_public_content_and_promotes_a_fallback_profile_on_delete(): void
    {
        $this->signInAdministrator();

        $this->post(route('admin.company-profiles.store'), [
            'name' => 'EnyaShoeCare Baru',
            'tagline' => 'Perawatan teliti',
            'description' => 'Profil dinamis dari database.',
            'address' => 'Alamat yang dikonfirmasi',
            'whatsapp' => '081234567890',
            'email' => 'info@example.test',
            'operating_hours' => 'Senin sampai Jumat',
            'service_area' => 'Area terkonfirmasi',
            'is_active' => '1',
        ])->assertRedirect(route('admin.company-profiles.index'));

        $profile = CompanyProfile::query()->firstOrFail();
        $this->get(route('about'))->assertOk()->assertSee('EnyaShoeCare Baru')->assertSee('Profil dinamis dari database.');
        $this->get(route('contact'))->assertSee('Alamat yang dikonfirmasi')->assertSee('info@example.test');

        $this->put(route('admin.company-profiles.update', $profile), [
            'name' => 'EnyaShoeCare Diperbarui',
            'tagline' => 'Tagline baru',
            'description' => 'Deskripsi profil yang diperbarui.',
            'is_active' => '1',
        ])->assertRedirect(route('admin.company-profiles.index'));

        $this->get(route('home'))->assertSee('Deskripsi profil yang diperbarui.');

        $this->post(route('admin.company-profiles.store'), [
            'name' => 'EnyaShoeCare Cadangan',
            'is_active' => '1',
        ])->assertRedirect(route('admin.company-profiles.index'));

        $this->assertDatabaseHas('company_profiles', ['id' => $profile->id, 'is_active' => false]);
        $activeProfile = CompanyProfile::active()->firstOrFail();

        $this->delete(route('admin.company-profiles.destroy', $activeProfile))
            ->assertRedirect(route('admin.company-profiles.index'));

        $this->assertDatabaseHas('company_profiles', ['id' => $profile->id, 'is_active' => true]);
    }

    public function test_gallery_images_are_saved_and_drafts_remain_private_until_published(): void
    {
        Storage::fake('public');
        $this->signInAdministrator();
        $data = [
            'title' => 'Dokumentasi Perawatan Suede',
            'description' => 'Dokumentasi pekerjaan.',
            'category' => 'Special Care',
            'before_image' => UploadedFile::fake()->image('before.jpg'),
            'after_image' => UploadedFile::fake()->image('after.jpg'),
            'status' => 'draft',
            'documented_at' => '2026-12-01',
        ];

        $this->post(route('admin.galleries.store'), $data)->assertRedirect(route('admin.galleries.index'));
        $gallery = Gallery::query()->firstOrFail();
        Storage::disk('public')->assertExists($gallery->before_image);
        Storage::disk('public')->assertExists($gallery->after_image);
        $this->get(route('galleries.index'))->assertDontSee('Dokumentasi Perawatan Suede');

        unset($data['before_image'], $data['after_image']);
        $this->put(route('admin.galleries.update', $gallery), [...$data, 'status' => 'published'])
            ->assertRedirect(route('admin.galleries.index'));
        $this->get(route('galleries.index'))->assertSee('Dokumentasi Perawatan Suede');

        $this->delete(route('admin.galleries.destroy', $gallery))->assertRedirect(route('admin.galleries.index'));
        Storage::disk('public')->assertMissing($gallery->before_image);
        Storage::disk('public')->assertMissing($gallery->after_image);
    }

    public function test_service_pdf_preview_and_download_honor_selected_filters(): void
    {
        $this->signInAdministrator();
        Service::query()->create([
            'name' => 'Filtered Fast Clean',
            'description' => 'Fast clean description',
            'price' => 25000,
            'duration' => '1 hari',
            'category' => 'Cleaning',
            'status' => 'Tersedia',
        ]);
        Service::query()->create([
            'name' => 'Other Repaint',
            'description' => 'Repaint description',
            'price' => 75000,
            'duration' => '4 hari',
            'category' => 'Repair',
            'status' => 'Tidak Tersedia',
        ]);

        $this->get(route('admin.reports.services', ['search' => 'Filtered Fast']))
            ->assertOk()
            ->assertSee('Filtered Fast Clean')
            ->assertDontSee('Other Repaint');

        $this->get(route('admin.reports.services.download', ['search' => 'Filtered Fast']))
            ->assertDownload('laporan-layanan-enyashoecare.pdf')
            ->assertHeader('content-type', 'application/pdf');
    }

    public function test_seeders_publish_article_and_labeled_gallery_content_without_duplicates(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->seed(DatabaseSeeder::class);

        $this->assertDatabaseCount('services', 10);
        $this->assertDatabaseCount('articles', 6);
        $this->assertDatabaseCount('company_profiles', 1);
        $this->assertDatabaseCount('galleries', 6);

        $expectedArticleSlugs = [
            '5-tips-merawat-sepatu-putih-agar-tetap-bersih',
            'perbedaan-fast-clean-dan-deep-clean',
            'cara-merawat-sepatu-berbahan-suede',
            'mengenal-unyellowing-untuk-sol-sepatu',
            'pentingnya-perawatan-sepatu-kulit',
            'kapan-sepatu-membutuhkan-repaint',
        ];
        $articles = Article::query()->whereIn('slug', $expectedArticleSlugs)->get();
        $this->assertCount(6, $articles);

        foreach ($articles as $article) {
            $this->assertSame('published', $article->status);
            $this->assertNotNull($article->published_at);
            $this->assertFileExists(public_path('images/'.$article->thumbnail));
            $paragraphs = preg_split('/\n\s*\n/', trim($article->content));
            $this->assertGreaterThanOrEqual(3, count($paragraphs));
            $this->assertLessThanOrEqual(5, count($paragraphs));

            if ($article->slug === '5-tips-merawat-sepatu-putih-agar-tetap-bersih') {
                $this->assertCount(5, $paragraphs);
            }
        }

        $galleries = Gallery::query()->orderBy('category')->get();
        $this->assertSame([
            'Bag Cleaning',
            'Deep Clean',
            'Leather Care',
            'Repaint',
            'Suede Care',
            'Unyellowing',
        ], $galleries->pluck('category')->all());

        foreach ($galleries as $gallery) {
            $this->assertSame('published', $gallery->status);
            $this->assertNotSame($gallery->before_image, $gallery->after_image);
            $this->assertStringContainsString('bukan dokumentasi hasil pekerjaan nyata', $gallery->description);
            $this->assertFileExists(public_path('images/'.$gallery->before_image));
            $this->assertFileExists(public_path('images/'.$gallery->after_image));
        }

        $articleIndex = $this->get(route('articles.index'))->assertOk();
        foreach ($articles as $article) {
            $articleIndex->assertSee($article->title);
            $articleIndex->assertSee(asset('images/'.$article->thumbnail));
            $this->get(route('articles.show', $article->slug))
                ->assertOk()
                ->assertSee($article->title)
                ->assertSee($article->content);
        }

        $galleryIndex = $this->get(route('galleries.index'))->assertOk();
        foreach ($galleries as $gallery) {
            $galleryIndex->assertSee($gallery->title);
            $galleryIndex->assertSee(asset('images/'.$gallery->before_image));
            $galleryIndex->assertSee(asset('images/'.$gallery->after_image));
        }

        $this->signInAdministrator();
        $adminArticles = $this->get(route('admin.articles.index'))->assertOk();
        $adminGalleries = $this->get(route('admin.galleries.index'))->assertOk();
        foreach ($articles as $article) {
            $adminArticles->assertSee($article->title);
        }
        foreach ($galleries as $gallery) {
            $adminGalleries->assertSee($gallery->title);
        }
    }

    private function signInAdministrator(): User
    {
        $administrator = User::factory()->create(['is_admin' => true]);
        $this->withSession(['administrator_id' => $administrator->id]);

        return $administrator;
    }
}
