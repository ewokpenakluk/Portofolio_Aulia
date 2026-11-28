<?php

namespace Tests\Feature;

use Tests\TestCase;

class CvTest extends TestCase
{
    /**
     * Test that the CV page renders with an inline preview and download action.
     */
    public function test_cv_page_renders_with_preview_and_download_link(): void
    {
        $response = $this->get(route('cv.show'));

        $response->assertOk();
        $response->assertSee('Curriculum Vitae');
        $response->assertSee('Aulia Putri Nur Kurniawan, S.Tr.Kes.');
        $response->assertSee(route('cv.download'), false);
        $response->assertSee(asset(config('profile.cv.path')), false);
        $response->assertSee('<iframe', false);
    }

    /**
     * Test that the CV file is streamed as a named PDF download.
     */
    public function test_cv_download_returns_a_pdf_attachment(): void
    {
        $response = $this->get(route('cv.download'));

        $response->assertOk();
        $response->assertHeader('Content-Type', 'application/pdf');
        $response->assertDownload(config('profile.cv.filename'));
    }

    /**
     * Test that the home page links to the CV page and download.
     */
    public function test_home_page_links_to_the_cv(): void
    {
        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSee(route('cv.show'), false);
        $response->assertSee(route('cv.download'), false);
    }
}
