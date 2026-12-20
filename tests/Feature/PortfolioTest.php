<?php

namespace Tests\Feature;

use App\Models\Award;
use App\Models\Certificate;
use App\Models\Experience;
use App\Models\Project;
use Database\Seeders\PortfolioSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortfolioTest extends TestCase
{
    use RefreshDatabase;

    public function test_portfolio_homepage_renders_clean_experiences_and_two_tabs(): void
    {
        $this->seed(PortfolioSeeder::class);

        $this->assertSame(3, Project::count());
        $this->assertSame(6, Certificate::count());
        $this->assertSame(5, Award::count());
        $this->assertSame(3, Experience::where('type', 'Education')->count());
        $this->assertSame(6, Experience::where('type', '!=', 'Education')->count());

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('WELCOME TO MY');
        $response->assertSee('PORTOFOLIO');
        $response->assertSee('Portofolio');
        $response->assertDontSee('>PORTFOLIO<', false);
        $response->assertDontSee("label: 'Portfolio'", false);
        $response->assertSee('Petra Ignatius Pengayoman Naibaho');
        $response->assertSee('Berlatar belakang Sistem Informasi yang menjembatani kebutuhan bisnis, analisis data, dan rekayasa teknologi.');
        $response->assertSee('pengolahan dan visualisasi data strategis untuk pengelolaan aset negara');
        $response->assertSee('inovasi sistem Smart Monitoring berbasis IoT peraih medali nasional');
        $response->assertDontSee('Data Analyst &amp; UI/UX Designer yang berfokus', false);

        // Verify standardized Education (3 items, no dates) & 6 Experience entries
        $response->assertSee('ITD');
        $response->assertSee('Institut Teknologi Del');
        $response->assertSee('S1 Sistem Informasi');
        $response->assertSee('SMAN 5');
        $response->assertSee('SMA Negeri 5 Medan');
        $response->assertSee('Medan, Sumatera Utara');
        $response->assertSee('Jurusan Ilmu Pengetahuan Alam (IPA)');
        $response->assertSee('Analytical Thinking');
        $response->assertSee('Mathematics &amp; Science', false);
        $response->assertSee('SMP ST');
        $response->assertSee('SMP Santo Tarcisius Dumai');
        $response->assertSee('Dumai, Riau');
        $response->assertSee('Sekolah Menengah Pertama (SMP)');
        $response->assertSee('General Education');
        $response->assertSee('Discipline');
        $response->assertSee('Teamwork');
        $response->assertSee('Core Focus Areas');
        $response->assertDontSee('(Undergraduate)');
        $response->assertSee('Data Analyst Intern');
        $response->assertSee('Legislative Member (MPM)');
        $response->assertSee('Documentation Division');
        $response->assertSee('Committee Member');
        $response->assertSee('Pekan Ilmiah Nusantara (PIN) 2 · Nasional');
        $response->assertSee('Researcher &amp; Presenter (Bronze Medalist)', false);
        $response->assertSee('Full-Stack Web &amp; UI/UX Project Initiatives', false);
        $response->assertSee('System Analyst &amp; Full-Stack Developer', false);

        // Verify 2-tab navigation structure (Projects + Certificates & Awards)
        $response->assertSee('Certificates &amp; Awards', false);
        $response->assertSee('(3)');
        $response->assertSee('(11)');
        $response->assertSee('grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 max-w-6xl mx-auto', false);
        $response->assertSee("setPortfolioTab('projects')", false);
        $response->assertSee("setPortfolioTab('credentials')", false);
        $response->assertDontSee("setPortfolioTab('certificates')", false);
        $response->assertDontSee("setPortfolioTab('awards')", false);

        // Verify distinct AWARD & CERTIFICATE badges and deduplicated items
        $response->assertSee('AWARD');
        $response->assertSee('CERTIFICATE');
        $response->assertSee('DEL-MediCare');
        $response->assertSee('SIAP EMAS');
        $response->assertSee('JagaRuang');
        $response->assertSee('https://www.delnexus.my.id/');
        $response->assertSee('SHA-256');
        $response->assertDontSee('px-2.5 py-0.5 rounded-md bg-slate-100 text-slate-700 text-[11px] font-semibold', false);
        $response->assertSee('Verifikator, Komdigi, Polri, dan PPATK');
        $response->assertSee('/images/portfolio/project-jagaruang.jpg');
        $this->assertFileExists(public_path('images/portfolio/project-jagaruang.jpg'));
        $response->assertSee('4EXG16R4DPRL');
        $response->assertSee('Bronze Medal (Ketua Tim)');
        $response->assertSee('Letter of Acceptance (LoA) — Kajian Literatur Trend Penelitian di Bidang IoT');
        $response->assertDontSee('project-iot-research.svg');

        // Verify modal bindings for both tabs + moments gallery
        $response->assertSee("openDetailModal('projects', 0)", false);
        $response->assertSee("openDetailModal('projects', 1)", false);
        $response->assertSee("openDetailModal('projects', 2)", false);
        $response->assertDontSee("openDetailModal('projects', 3)", false);
        $response->assertSee("openDetailModal('credentials', 0)", false);
        $response->assertSee("openDetailModal('credentials', 10)", false);
        $response->assertSee("openDetailModal('moments', 0)", false);
        $response->assertSee("openDetailModal('moments', 2)", false);
        $response->assertSee("openDetailModal('moments', 3)", false);
        $response->assertSee("openDetailModal('moments', 4)", false);
        $response->assertSee("openDetailModal('moments', 5)", false);
        $response->assertDontSee("openDetailModal('moments', 6)", false);
        $response->assertSee('grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6 max-w-5xl mx-auto', false);
        $response->assertSee('fixed top-4 left-1/2 -translate-x-1/2 z-50 w-max max-w-[calc(100vw-1.5rem)]', false);
        $response->assertSee('overflow-x-hidden', false);
        $response->assertSee('w-[94vw] sm:w-full max-w-3xl max-h-[85vh]', false);
        $response->assertDontSee('cdn.tailwindcss.com', false);
        $response->assertSee('DOCUMENTATION &amp; VISIT', false);
        $response->assertSee('Mahkamah Agung Republik Indonesia · Jakarta');
        $response->assertSee('Dokumentasi kunjungan institusional di Gedung Mahkamah Agung Republik Indonesia, Jakarta.');
        $response->assertSee('Album · 5 Foto');
        $response->assertSee('Foto &amp; Video · 20s', false);
        $response->assertSee('ORGANIZATION');
        $response->assertSee('ORGANIZATION &amp; EVENT', false);
        $response->assertSee('Dokumentasi Organisasi MPM · Komisi E');
        $response->assertSee('Dokumentasi kegiatan dan kebersamaan anggota Komisi E Majelis Permusyawaratan Mahasiswa (MPM) Institut Teknologi Del');
        $response->assertSee('Debat 1 &amp; Debat 2 Calon Ketua dan Wakil Ketua BEM 2027', false);
        $response->assertSee('Dokumentasi kegiatan Debat 1 dan Debat 2 Calon Ketua dan Wakil Ketua BEM Institut Teknologi Del Periode 2027');
        $response->assertSee('handleModalVideoTimeUpdate($event)', false);
        $response->assertSee('replayModalVideo()', false);
        $response->assertSee('prevModalImage()', false);
        $response->assertSee('nextModalImage()', false);
        $response->assertSee('setModalImage(imgIdx)', false);
        $response->assertSee('@keydown.arrow-left.window', false);
        $response->assertSee('@keydown.arrow-right.window', false);

        // Verify photos, WhatsApp, standardized location, and removed UI clutter
        $response->assertSee('profile-formal.jpg');
        $response->assertSee('profile-card.jpg');
        $response->assertSee('Medan / Laguboti, Sumatera Utara');
        $response->assertSee('+62 851-2208-2758');
        $response->assertSee('https://wa.me/6285122082758');
        $response->assertSee('/images/gallery/pin2-bronze-medal.jpg');
        $response->assertSee('/images/gallery/smart-monitoring-iot-poster.jpg');
        $response->assertSee('/images/gallery/kuta-mandalika-lombok.jpg');
        $response->assertSee('/images/gallery/mpm-komisi-e-1.jpg');
        $response->assertSee('mpm-komisi-e-2.jpg');
        $response->assertSee('mpm-komisi-e-3.jpg');
        $response->assertSee('mpm-komisi-e-4.jpg');
        $response->assertSee('mpm-komisi-e-5.jpg');
        $response->assertSee('/images/gallery/debat-bem-2027-sambutan.jpg');
        $response->assertSee('debat-bem-2027-clip.mp4');
        $response->assertSee('/images/gallery/mahkamah-agung-jakarta.jpg');

        foreach (range(1, 5) as $num) {
            $this->assertFileExists(public_path("images/gallery/mpm-komisi-e-{$num}.jpg"));
        }
        $this->assertFileExists(public_path('images/gallery/debat-bem-2027-sambutan.jpg'));
        $this->assertFileExists(public_path('images/gallery/debat-bem-2027-clip.mp4'));
        $this->assertFileExists(public_path('images/gallery/mahkamah-agung-jakarta.jpg'));

        $vercelConfig = json_decode(file_get_contents(base_path('vercel.json')), true);
        $this->assertIsArray($vercelConfig);
        $this->assertSame('/images/(.*\\.mp4)', $vercelConfig['routes'][1]['src'] ?? null);

        // Verify cosmic starfield canvas & electric-blue lightning preloader
        $response->assertSee('id="cosmic-bg"', false);
        $response->assertSee('id="cosmic-preloader"', false);
        $response->assertSee('id="lightning-canvas"', false);
        $response->assertSee('Welcome To My');
        $response->assertSee('Website');
        $response->assertSee('id="preloader-pct"', false);
        $response->assertSee('id="preloader-skip"', false);

        // Verify interactive "Daily Rotation" music widget with dynamic active-track badge
        $response->assertSee('Daily Rotation');
        $response->assertSee('id="daily-rotation-badge"', false);
        $response->assertSee('x-text="currentTrack.title"', false);
        $response->assertSee('truncate max-w-[140px] sm:max-w-[180px] whitespace-nowrap', false);
        $response->assertSee('One Direction');
        $response->assertSee('Klik lagu untuk memutar audio langsung');
        $response->assertDontSee('Spotify Embed');
        $response->assertDontSee('toggleEmbedMode', false);
        $response->assertSee('Night Changes');
        $response->assertSee('Story of My Life');
        $response->assertSee('What Makes You Beautiful');
        $response->assertSee("'18'", false);
        $response->assertSee('Right Now');
        $response->assertSee('Perfect');
        $response->assertSee('Open on Spotify');
        $response->assertSee('https://open.spotify.com/embed/track/', false);
        $response->assertSee('https://www.youtube.com/iframe_api', false);

        $response->assertDontSee('folder-card');
        $response->assertDontSee('bg-emerald-400');
        $response->assertDontSee('Selected Works &amp; Achievements', false);
        $response->assertDontSee('Terbuka untuk diskusi proyek analisis data');
        $response->assertDontSee('Langsung kirim pesan aja ya..!');
        $response->assertDontSee('Medan / Laguboti, Sumut');
        $response->assertDontSee('Explore Profile');
        $response->assertDontSee('View CV');
        $response->assertDontSee('View Projects');
        $response->assertDontSee('Jejak dokumentasi kompetisi nasional');
        $response->assertDontSee('alter-ego');
        $response->assertDontSee('Tulis Komentar');
        $response->assertDontSee('GitHub');

        $this->assertFileDoesNotExist(base_path('AGENTS.md'));
        $this->assertFileDoesNotExist(base_path('CLAUDE.md'));
        $this->assertSame(0, Experience::where('period', '!=', '')->count());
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
