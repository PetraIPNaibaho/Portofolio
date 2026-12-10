<?php

namespace Tests\Feature;

use Database\Seeders\PortfolioSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortfolioTest extends TestCase
{
    use RefreshDatabase;

    public function test_portfolio_homepage_renders_clean_professional_content(): void
    {
        $this->seed(PortfolioSeeder::class);

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Petra Ignatius Pengayoman Naibaho');
        $response->assertSee('pengolahan dan visualisasi data strategis');
        $response->assertSee('DEL-MediCare');
        $response->assertSee('SIAP EMAS');
        $response->assertSee('4EXG16R4DPRL');
        $response->assertSee('Bronze Medal (Ketua Tim)');
        $response->assertSee('profile-formal.jpg');
        $response->assertSee('profile-card.jpg');
        $response->assertSee('+62 851-2208-2758');
        $response->assertSee('https://wa.me/6285122082758');
        $response->assertSee("openDetailModal('projects', 0)", false);
        $response->assertSee("openDetailModal('certificates', 0)", false);
        $response->assertSee("openDetailModal('awards', 0)", false);

        // Verify removed gimmicks, old bio, old phone, and timeline date badges are absent
        $response->assertDontSee('alter-ego');
        $response->assertDontSee('portrait-alter-ego.svg');
        $response->assertDontSee('Mahasiswa S1 Sistem Informasi di Institut Teknologi Del');
        $response->assertDontSee('2023 – Sekarang');
        $response->assertDontSee('Jun 2026 – Sekarang');
        $response->assertDontSee('Feb 2026 – Sekarang');
        $response->assertDontSee('+62 851-2206-2758');
        $response->assertDontSee('6285122062758');
        $response->assertDontSee('giant-portfolio-text');
        $response->assertDontSee('Tulis Komentar');
        $response->assertDontSee('Live Guestbook');
        $response->assertDontSee('@zerofiften21');
        $response->assertDontSee('GitHub');

        $this->assertSame(0, \App\Models\Experience::where('period', '!=', '')->count());
    }

    public function test_comments_endpoint_is_removed(): void
    {
        $response = $this->postJson('/comments', [
            'name' => 'Test Visitor',
            'body' => 'Should return 404',
        ]);

        $response->assertStatus(404);
    }

    public function test_visitor_can_submit_contact_message_via_ajax(): void
    {
        $response = $this->postJson('/contact', [
            'name' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'message' => 'Halo Petra, tertarik berkolaborasi di proyek analisis data!',
        ]);

        $response->assertStatus(201)
            ->assertJson([
                'status' => 'success',
            ]);

        $this->assertDatabaseHas('messages', [
            'name' => 'Budi Santoso',
            'email' => 'budi@example.com',
        ]);
    }
}
