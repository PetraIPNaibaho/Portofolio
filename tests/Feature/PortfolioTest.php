<?php

namespace Tests\Feature;

use Database\Seeders\PortfolioSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PortfolioTest extends TestCase
{
    use RefreshDatabase;

    public function test_portfolio_homepage_loads_authentic_seeded_content(): void
    {
        $this->seed(PortfolioSeeder::class);

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Petra Ignatius Pengayoman Naibaho');
        $response->assertSee('DEL-MediCare');
        $response->assertSee('SIAP EMAS');
        $response->assertSee('4EXG16R4DPRL');
        $response->assertSee('Bronze Medal (Ketua Tim)');
        $response->assertSee('Kementerian Keuangan Republik Indonesia');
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

    public function test_visitor_can_post_comment_with_optional_avatar(): void
    {
        Storage::fake('public');

        $avatar = UploadedFile::fake()->image('avatar.jpg', 200, 200);

        $response = $this->post('/comments', [
            'name' => 'Sinta Dewi',
            'body' => 'Portofolio scrollytelling-nya keren banget!',
            'avatar' => $avatar,
        ], ['Accept' => 'application/json']);

        $response->assertStatus(201)
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('comment.name', 'Sinta Dewi')
            ->assertJsonPath('comment.initials', 'SD');

        $this->assertDatabaseHas('comments', [
            'name' => 'Sinta Dewi',
            'body' => 'Portofolio scrollytelling-nya keren banget!',
        ]);
    }
}
