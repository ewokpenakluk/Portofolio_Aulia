<?php

namespace Tests\Feature;

use App\Http\Controllers\HomeController;
use Tests\TestCase;

class HomeTest extends TestCase
{
    /**
     * Test that the portfolio home page renders successfully with all sections.
     */
    public function test_home_page_renders_with_profile_and_sections(): void
    {
        $response = $this->get(route('home'));

        $response->assertStatus(200);
        $response->assertSee('Portofolio');
        $response->assertSee('Aulia Putri Nur Kurniawan, S.Tr.Kes.');
        $response->assertSee('Poltekkes Kemenkes Bandung');
        $response->assertSee('Sarjana Terapan Promosi Kesehatan');
        $response->assertSee('Pemberdayaan Masyarakat');
        $response->assertSee('Puskesmas Cimahi Selatan');
        $response->assertSee('Rumah Sakit Umum Bandung Kiwari');
        $response->assertSee('Pengembangan Media Video Animasi Aktivitas Fisik');
        $response->assertSee('Terima');
    }

    /**
     * Test that every in-page navigation target actually exists.
     */
    public function test_home_page_section_anchors_resolve(): void
    {
        $response = $this->get(route('home'));

        $response->assertStatus(200);

        foreach (['profil', 'tentang', 'keahlian', 'pengalaman', 'organisasi', 'karya', 'galeri', 'kontak'] as $anchor) {
            $response->assertSee('id="'.$anchor.'"', false);
        }
    }

    /**
     * Test that the design works render as images with a lightbox trigger.
     */
    public function test_design_section_renders_each_work_as_an_image(): void
    {
        $response = $this->get(route('home'));

        $response->assertOk();

        foreach (['Banner Imunisasi Campak', 'Poster Anemia', 'Poster Mental Health', 'Poster Penyakit Infeksi', 'X-Banner Aktivitas Fisik'] as $title) {
            $response->assertSee($title);
        }

        $response->assertSee('data-lightbox-trigger', false);
        $response->assertSee('id="desain"', false);
    }

    /**
     * Test that every design work image exists on disk.
     */
    public function test_design_work_images_are_present(): void
    {
        $works = (new HomeController)->__invoke()->getData()['designGallery'];

        $this->assertNotEmpty($works);

        foreach ($works as $work) {
            $this->assertFileExists(public_path($work['image']), "Missing design image: {$work['image']}");
        }
    }

    /**
     * Test that the contact details from the CV are present and actionable.
     */
    public function test_home_page_shows_contact_details(): void
    {
        $response = $this->get(route('home'));

        $response->assertStatus(200);
        $response->assertSee('auliaputriink11@gmail.com');
        $response->assertSee('083124507535');
        $response->assertSee('Subang, Jawa Barat');
        $response->assertSee('mailto:auliaputriink11@gmail.com', false);
        $response->assertSee('tel:+6283124507535', false);
        $response->assertSee('https://wa.me/6283124507535', false);
    }
}
