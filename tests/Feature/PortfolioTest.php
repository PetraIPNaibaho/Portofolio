<?php

namespace Tests\Feature;

use Database\Seeders\PortfolioSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortfolioTest extends TestCase
{
    use RefreshDatabase;

    public function test_portfolio_homepage_renders_updated_content_without_comments_or_github(): void
    {
        $this->seed(PortfolioSeeder::class);

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Petra Ignatius Pengayoman Naibaho');
        $response->assertSee('DEL-MediCare');
        $response->assertSee('SIAP EMAS');
        $response->assertSee('4EXG16R4DPRL');
        $response->assertSee('Bronze Medal (Ketua Tim)');
        $response->assertSee('profile-formal.jpg');
        $response->assertSee('profile-card.jpg');
        $response->assertSee("openDetailModal('projects', 0)", false);
        $response->assertSee("openDetailModal('certificates', 0)", false);
        $response->assertSee("openDetailModal('awards', 0)", false);

        // Verify removed features are completely gone
        $response->assertDontSee('Tulis Komentar');
        $response->assertDontSee('Live Guestbook');
        $response->assertDontSee('@zerofiften21');
        $response->assertDontSee('GitHub');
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
