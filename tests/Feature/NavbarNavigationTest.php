<?php

namespace Tests\Feature;

use Database\Seeders\CompanyProfileSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NavbarNavigationTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_links_to_each_navigation_page(): void
    {
        $response = $this->get(route('home'));

        $response->assertSee('href="'.route('home').'"', false);
        $response->assertSee('href="'.route('services.index').'"', false);
        $response->assertSee('href="'.route('about').'"', false);
        $response->assertSee('href="'.route('contact').'"', false);
        $response->assertSee('Sepatu Bersih,');
    }

    public function test_about_and_contact_links_open_distinct_pages(): void
    {
        $this->get(route('about'))
            ->assertSee('Tentang EnyaShoeCare')
            ->assertSee('Tentang Kami')
            ->assertSee('Informasi visi belum tersedia.')
            ->assertSee('images/services/leather-care.jpg');

        $this->get(route('contact'))
            ->assertSee('Kontak EnyaShoeCare')
            ->assertSee('Hubungi Kami')
            ->assertSee('Lihat informasi kontak')
            ->assertSee('images/services/fast-clean.jpg');
    }

    public function test_services_link_opens_the_service_catalog(): void
    {
        $this->get(route('services.index'))
            ->assertSee('EnyaShoeCare - Layanan')
            ->assertSee('Daftar Layanan');
    }

    public function test_home_page_displays_local_shoe_photos_in_premium_hero_and_gallery(): void
    {
        $this->get(route('home'))
            ->assertSee('Premium Shoe Care')
            ->assertSee('Sepatu Bersih,')
            ->assertSee('images/services/deep-clean.jpg')
            ->assertSee('images/services/repaint.jpg')
            ->assertSee('images/services/leather-care.jpg')
            ->assertSee('Rawat setiap pasang sepatu dengan tepat.');
    }

    public function test_contact_page_displays_company_profile_details(): void
    {
        $this->seed(CompanyProfileSeeder::class);

        $this->get(route('contact'))
            ->assertSee('href="tel:085770159694"', false)
            ->assertSee('0857 7015 9694')
            ->assertSee('href="https://wa.me/6285770159694"', false)
            ->assertSee('href="mailto:enyashoecare@gmail.com"', false)
            ->assertSee('enyashoecare@gmail.com')
            ->assertSee('Jl. H. Maksum')
            ->assertSee('09.00–17.00 WIB')
            ->assertSee('area Sawangan dan sekitarnya');
    }
}
