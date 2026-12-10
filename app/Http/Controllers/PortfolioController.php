<?php

namespace App\Http\Controllers;

use App\Models\Award;
use App\Models\Certificate;
use App\Models\ContactMessage;
use App\Models\Experience;
use App\Models\Project;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;
use Throwable;

class PortfolioController extends Controller
{
    public function index(): View
    {
        $isVercel = (bool) (getenv('VERCEL') || isset($_ENV['VERCEL']) || isset($_SERVER['VERCEL']));
        $useStaticData = $isVercel && config('database.default') === 'sqlite';

        if ($useStaticData) {
            [$projects, $certificates, $awards, $educations, $experiences] = $this->fallbackPortfolioData();
        } else {
            try {
                $projects = Project::orderBy('sort_order')->orderBy('id')->get();
                $certificates = Certificate::orderBy('id')->get();
                $awards = Award::orderBy('id')->get();
                $educations = Experience::where('type', 'Education')->orderBy('sort_order')->get();
                $experiences = Experience::where('type', '!=', 'Education')->orderBy('sort_order')->get();

                if ($projects->isEmpty() && $certificates->isEmpty() && $awards->isEmpty()) {
                    [$projects, $certificates, $awards, $educations, $experiences] = $this->fallbackPortfolioData();
                }
            } catch (Throwable) {
                [$projects, $certificates, $awards, $educations, $experiences] = $this->fallbackPortfolioData();
            }
        }

        $profile = [
            'name' => 'Petra Ignatius Pengayoman Naibaho',
            'short_name' => 'Petra Naibaho',
            'headline' => 'Information Systems Student | Data Analyst & UI/UX Designer',
            'bio' => 'Mahasiswa S1 Sistem Informasi di Institut Teknologi Del yang berfokus pada analisis data, perancangan UI/UX yang intuitif, serta pengembangan sistem informasi berdampak nyata.',
            'location' => 'Medan / Laguboti, Sumatera Utara, Indonesia',
            'email' => 'petranaibaho5@gmail.com',
            'phone' => '+62 851-2206-2758',
            'whatsapp_url' => 'https://wa.me/6285122062758',
            'linkedin_name' => 'Petra Ignatius Pengayoman Naibaho',
            'linkedin_url' => 'https://www.linkedin.com/in/petra-ignatius-pengayoman-naibaho',
            'instagram_handle' => '@zerofiften_21',
            'instagram_url' => 'https://instagram.com/zerofiften_21',
            'featured_url' => 'https://del-medicare.my.id',
        ];

        $galleryMoments = [
            [
                'image' => '/images/portfolio/award-pin2-bronze.jpg',
                'caption' => 'Bronze Medal · PIN 2 Lombok',
                'tag' => 'Competition',
            ],
            [
                'image' => '/images/portfolio/project-del-medicare.jpg',
                'caption' => 'DEL-MediCare · Live Healthcare Platform',
                'tag' => 'Engineering',
            ],
            [
                'image' => '/images/portfolio/profile-card.jpg',
                'caption' => 'Danau Toba Highlands · Sumatera Utara',
                'tag' => 'Personal',
            ],
            [
                'image' => '/images/portfolio/award-best-visualisasi-gea.jpg',
                'caption' => 'Best Visualisasi Award · GEA 2026',
                'tag' => 'Data Viz',
            ],
            [
                'image' => '/images/portfolio/project-siap-emas.jpg',
                'caption' => 'SIAP EMAS · EdTech 3T Prototype',
                'tag' => 'UI/UX',
            ],
            [
                'image' => '/images/portfolio/cert-ddc-documentation.jpg',
                'caption' => 'Del Debate Championship 2026 · IT Del',
                'tag' => 'Campus Life',
            ],
            [
                'image' => '/images/portfolio/award-best-research.jpg',
                'caption' => 'Best Research Award · Achieve Indonesia',
                'tag' => 'Research',
            ],
            [
                'image' => '/images/portfolio/cert-utbk-committee.jpg',
                'caption' => 'IT Del x Privy x Huawei · Pre-UTBK 2025',
                'tag' => 'Committee',
            ],
        ];

        return view('portfolio', compact(
            'profile',
            'projects',
            'certificates',
            'awards',
            'educations',
            'experiences',
            'galleryMoments'
        ));
    }

    public function storeMessage(Request $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150'],
            'message' => ['required', 'string', 'max:2000'],
        ], [
            'name.required' => 'Nama Anda wajib diisi.',
            'email.required' => 'Email Anda wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'message.required' => 'Pesan Anda wajib diisi.',
        ]);

        $isVercel = (bool) (getenv('VERCEL') || isset($_ENV['VERCEL']) || isset($_SERVER['VERCEL']));

        if ($isVercel && config('database.default') === 'sqlite') {
            logger()->info('Contact form submission received on Vercel', [
                'name' => trim($validated['name']),
                'email' => trim($validated['email']),
                'message' => trim($validated['message']),
            ]);
        } else {
            try {
                ContactMessage::create([
                    'name' => trim($validated['name']),
                    'email' => trim($validated['email']),
                    'message' => trim($validated['message']),
                    'is_read' => false,
                ]);
            } catch (Throwable $e) {
                logger()->warning('Contact message fallback log', [
                    'name' => trim($validated['name']),
                    'email' => trim($validated['email']),
                    'message' => trim($validated['message']),
                    'error' => $e->getMessage(),
                ]);
            }
        }

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'status' => 'success',
                'message' => 'Pesan Anda berhasil terkirim! Petra akan segera menghubungi Anda kembali.',
            ], 201);
        }

        return back()->with('contact_success', 'Pesan Anda berhasil terkirim! Petra akan segera menghubungi Anda kembali.');
    }

    /**
     * Fallback authentic dataset when serverless environment lacks an initialized SQLite/external DB.
     *
     * @return array{0: Collection, 1: Collection, 2: Collection, 3: Collection, 4: Collection}
     */
    private function fallbackPortfolioData(): array
    {
        $projects = collect([
            new Project([
                'title' => 'DEL-MediCare',
                'slug' => 'del-medicare',
                'category' => 'Full-Stack Web Application',
                'summary' => 'Sistem Informasi Layanan Klinik & Pelaporan Sakit Mahasiswa IT Del dengan 5 peran terintegrasi, batching penjemputan, dan penerbitan e-Surat Sakit.',
                'description' => "Platform web full-stack berbasis Laravel & Sanctum untuk mendigitalisasi layanan kesehatan asrama mahasiswa Institut Teknologi Del.\n\nDEL-MediCare menghubungkan 5 peran dalam satu alur tervalidasi:\n• Mahasiswa: pendaftaran pemeriksaan, pantau antrean real-time, dan unduh e-Surat Sakit digital.\n• Driver: penjemputan mahasiswa sakit secara berkelompok (batching) dari asrama ke klinik.\n• Klinik: pencatatan pemeriksaan medis dan penerbitan e-Surat Sakit terverifikasi.\n• Keasramaan: verifikasi status izin dan pemantauan kondisi penghuni asrama.\n• Dosen: memantau status izin mahasiswa secara cepat tanpa membuka data medis sensitif (role-based privacy control).",
                'tech_stack' => ['Laravel', 'PHP', 'Tailwind CSS', 'MySQL/SQLite', 'REST API', 'Sanctum'],
                'image_path' => '/images/portfolio/project-del-medicare.jpg',
                'demo_url' => 'https://del-medicare.my.id',
                'repo_url' => null,
                'sort_order' => 1,
            ]),
            new Project([
                'title' => 'SIAP EMAS',
                'slug' => 'siap-emas',
                'category' => 'UI/UX & Mobile Prototyping',
                'summary' => 'Prototipe aplikasi edukasi mobile Offline-First & Mode Hemat Data bergamifikasi untuk pemerataan pendidikan daerah 3T menuju Indonesia Emas 2045.',
                'description' => "SIAP EMAS (Sistem Aplikasi Pembelajaran Offline-First untuk Daerah 3T) dirancang untuk menjawab kesenjangan pendidikan di wilayah dengan keterbatasan infrastruktur internet dan tingginya biaya operasional belajar.\n\nFitur utama yang dirancang:\n• Arsitektur Offline-First & Mode Hemat Data agar materi dapat diunduh saat sinyal tersedia dan dipelajari kapan saja tanpa koneksi.\n• Sistem Gamifikasi (XP, Badges, Daily Streak) untuk menjaga motivasi belajar siswa secara konsisten.\n• Akses Multi-Peran terintegrasi bagi Siswa, Guru, dan Orang Tua demi transparansi progres akademik menuju Indonesia Emas 2045.",
                'tech_stack' => ['UI/UX Design', 'Figma', 'Mobile App Prototyping', 'Gamification'],
                'image_path' => '/images/portfolio/project-siap-emas.jpg',
                'demo_url' => null,
                'repo_url' => null,
                'sort_order' => 2,
            ]),
            new Project([
                'title' => 'Kajian Literatur Trend Penelitian IoT',
                'slug' => 'kajian-literatur-trend-iot',
                'category' => 'Scientific Journal Publication',
                'summary' => 'Artikel ilmiah tentang tren riset Internet of Things yang diterima (accepted Feb 2026) di Jurnal Penelitian SIMASI Vol. 6 No. 1 Universitas Bina Bangsa.',
                'description' => "Artikel ilmiah berjudul \"Kajian Literatur Trend Penelitian di Bidang Internet of Things\" yang disusun bersama tim peneliti Institut Teknologi Del.\n\nMelalui pendekatan Systematic Literature Review (SLR), studi ini memetakan perkembangan riset IoT terkini, arsitektur integrasi sensor-cloud, tantangan keamanan serta interoperabilitas, hingga peluang implementasi di berbagai sektor industri dan layanan publik.\n\nStatus Publikasi: Accepted (Februari 2026) dan dijadwalkan terbit pada Jurnal Penelitian SIMASI Vol. 6 No. 1 (Universitas Bina Bangsa, Juni 2026) terindeks SINTA 5, Garuda, dan Dimensions.",
                'tech_stack' => ['Systematic Literature Review', 'Research Methodology', 'IoT Analysis'],
                'image_path' => '/images/portfolio/project-iot-research.svg',
                'demo_url' => null,
                'repo_url' => null,
                'sort_order' => 3,
            ]),
        ]);

        $certificates = collect([
            new Certificate([
                'title' => 'Belajar Penerapan Data Science dengan Microsoft Fabric',
                'issuer' => 'Dicoding Academy',
                'issued_date' => '22 Feb 2026 (Berlaku hingga 2029)',
                'credential_id' => '4EXG16R4DPRL',
                'credential_url' => 'https://www.dicoding.com/certificates/4EXG16R4DPRL',
                'image_path' => '/images/portfolio/cert-dicoding-fabric.svg',
                'category' => 'Data Science & Cloud',
            ]),
            new Certificate([
                'title' => 'Letter of Acceptance (LoA) Co-Author Artikel Ilmiah',
                'issuer' => 'Jurnal Penelitian SIMASI, Universitas Bina Bangsa',
                'issued_date' => 'Feb 2026 · Terbit Vol. 6 No. 1 (Jun 2026)',
                'credential_id' => 'SIMASI-V6N1-2026',
                'credential_url' => null,
                'image_path' => '/images/portfolio/cert-loa-simasi.jpg',
                'category' => 'Journal Publication',
            ]),
            new Certificate([
                'title' => 'Peserta Lomba Karya Tulis Ilmiah — AGTC 1.0',
                'issuer' => 'Fakultas Peternakan, IPB University',
                'issued_date' => '23 Mei 2026',
                'credential_id' => 'AGTC-1.0-IPB-2026',
                'credential_url' => null,
                'image_path' => '/images/portfolio/cert-agtc-ipb.jpg',
                'category' => 'Scientific Competition',
            ]),
            new Certificate([
                'title' => 'Participant — National Essay Competition 2026',
                'issuer' => 'Paguyuban Karya Salemba Empat (PKSE) Universitas Hasanuddin',
                'issued_date' => '26 Apr 2026',
                'credential_id' => '021/B/P-NEC/PKSE-UH/IV/2026',
                'credential_url' => null,
                'image_path' => '/images/portfolio/cert-nec-pkse-unhas.jpg',
                'category' => 'National Competition',
            ]),
            new Certificate([
                'title' => 'Certificate of Appreciation — Documentation Division Del Debate Championship 2026',
                'issuer' => 'UPT Bahasa / Del English Club Institut Teknologi Del',
                'issued_date' => '30 Mei 2026',
                'credential_id' => '003.22/ITD/UPT BAHASA/SERTIFIKAT/V/26',
                'credential_url' => null,
                'image_path' => '/images/portfolio/cert-ddc-documentation.jpg',
                'category' => 'Committee & Media',
            ]),
            new Certificate([
                'title' => 'Certificate of Appreciation — Committee Member 2025 IT Del Pre-UTBK Tryout Event',
                'issuer' => 'Institut Teknologi Del, Privy, & Huawei',
                'issued_date' => '5 Apr 2025',
                'credential_id' => '019.40/ITD/Ka.BAAK/Sertifikat/IV/25',
                'credential_url' => null,
                'image_path' => '/images/portfolio/cert-utbk-committee.jpg',
                'category' => 'Committee & Leadership',
            ]),
        ]);

        $awards = collect([
            new Award([
                'title' => 'Bronze Medal (Ketua Tim)',
                'event_name' => 'Lomba Essay Nasional Pekan Ilmiah Nusantara (PIN) 2',
                'organizer' => 'Nusantara Muda, Univ. Muhammadiyah Mataram & Univ. Nahdlatul Wathan Mataram',
                'location' => 'Lombok, NTB',
                'award_date' => '4–6 Jul 2026',
                'description' => 'Memimpin tim sebagai Ketua Tim hingga meraih penghargaan Bronze Medal pada ajang Lomba Essay Nasional Pekan Ilmiah Nusantara (PIN) 2 (No. 005/TEKN/PIN2/LSPN-FAPERTA-UMMAT-UNW/VII/2026).',
                'image_path' => '/images/portfolio/award-pin2-bronze.jpg',
            ]),
            new Award([
                'title' => 'Best Research Award (Bidang Pembahasan Teknologi)',
                'event_name' => 'National Essay Competition Tingkat Nasional 2026',
                'organizer' => 'Achieve Indonesia',
                'location' => 'Nasional',
                'award_date' => '1 Mar – 5 Apr 2026',
                'description' => 'Meraih penghargaan kategori khusus Best Research Award pada Bidang Pembahasan Teknologi atas kedalaman metodologi riset dan analisis solusi inovatif (No. 340/achieve.id/NEC/Kategori/III/2026).',
                'image_path' => '/images/portfolio/award-best-research.jpg',
            ]),
            new Award([
                'title' => 'Best Visualisasi Award (Bidang Pembahasan Teknologi)',
                'event_name' => 'Garuda Essay Award (GEA) Tingkat Nasional 2026',
                'organizer' => 'Achieve Indonesia',
                'location' => 'Nasional',
                'award_date' => '23 Mar – 27 Apr 2026',
                'description' => 'Diapresiasi sebagai peraih Best Visualisasi Award atas penyajian visualisasi data, arsitektur gagasan, dan desain presentasi solusi teknologi yang komunikatif (No. 251/achieve.id/GEA/Kategori/IV/2026).',
                'image_path' => '/images/portfolio/award-best-visualisasi-gea.jpg',
            ]),
            new Award([
                'title' => 'Finalis (Ketua Tim)',
                'event_name' => 'Lomba Essay Tingkat Nasional NWF 6 (Nusantara Writing Festival)',
                'organizer' => 'Nusantara Muda & Politeknik TEDC Bandung',
                'location' => 'Bandung, Jawa Barat',
                'award_date' => '3–4 Okt 2026',
                'description' => 'Terpilih sebagai Finalis tingkat nasional memimpin tim dalam kompetisi gagasan ilmiah Nusantara Writing Festival 6 di Politeknik TEDC Bandung (No. 210/FINALIS/NWF6/LSPN-POLTEK-TEDC/X/2026).',
                'image_path' => '/images/portfolio/award-finalis-nwf6.jpg',
            ]),
            new Award([
                'title' => 'Finalis',
                'event_name' => 'Lomba Lombok Essay Competition (LEC) 6',
                'organizer' => 'RISKI & Fakultas Pertanian Univ. Muhammadiyah Mataram',
                'location' => 'Lombok, NTB',
                'award_date' => '9–11 Mei 2026',
                'description' => 'Lolos seleksi nasional sebagai Finalis pada ajang Lombok Essay Competition (LEC) 6 yang diselenggarakan oleh Ruang Inovasi Sains dan Karya Ilmiah (RISKI) bersama Universitas Muhammadiyah Mataram (No. 114/FINALIS/LEC6/RISKI-FAPERTA-UMMAT/V/2026).',
                'image_path' => '/images/portfolio/award-finalis-lec6.jpg',
            ]),
        ]);

        $educations = collect([
            new Experience([
                'role' => 'S1 Sistem Informasi (Undergraduate)',
                'organization' => 'Institut Teknologi Del',
                'type' => 'Education',
                'period' => '2023 – Sekarang',
                'location' => 'Laguboti, Sumatera Utara',
                'description' => 'Fokus studi pada analisis data, rekayasa sistem informasi, perancangan UI/UX yang human-centered, serta riset inovasi teknologi berdampak.',
                'skills' => ['Information Systems', 'Data Analytics', 'UI/UX Design', 'Web Engineering'],
                'sort_order' => 1,
            ]),
        ]);

        $experiences = collect([
            new Experience([
                'role' => 'Data Analyst (Magang)',
                'organization' => 'Kementerian Keuangan Republik Indonesia (Kanwil DJKN Sumatera Utara)',
                'type' => 'Magang',
                'period' => 'Jun 2026 – Sekarang',
                'location' => 'Sumatera Utara, Indonesia',
                'description' => 'Melakukan pengumpulan, pembersihan (data cleaning), validasi, serta analisis data Barang Milik Negara (BMN) dan menyusun dashboard interaktif untuk mendukung keputusan pengelolaan aset negara.',
                'skills' => ['Exploratory Data Analysis', 'Statistical Analysis', 'Data Visualization', 'Data Cleaning'],
                'sort_order' => 1,
            ]),
            new Experience([
                'role' => 'Anggota',
                'organization' => 'Majelis Permusyawaratan Mahasiswa (MPM) Institut Teknologi Del',
                'type' => 'Organisasi',
                'period' => 'Feb 2026 – Sekarang',
                'location' => 'Laguboti, Sumatera Utara',
                'description' => 'Menjalankan fungsi pengawasan terhadap kinerja organisasi kemahasiswaan, menampung dan mengkaji aspirasi mahasiswa, serta menjaga keseimbangan fungsi legislatif dan eksekutif di kampus.',
                'skills' => ['Pengawasan Organisasi', 'Advokasi Aspirasi', 'Governance', 'Leadership'],
                'sort_order' => 2,
            ]),
            new Experience([
                'role' => 'Documentation Division',
                'organization' => 'Del Debate Championship 2026 (Del English Club, IT Del)',
                'type' => 'Kepanitiaan',
                'period' => 'Mei 2026',
                'location' => 'Laguboti, Sumatera Utara',
                'description' => 'Bertanggung jawab atas dokumentasi visual dan publikasi kegiatan kompetisi debat tingkat kampus secara terstruktur dan kreatif.',
                'skills' => ['Visual Documentation', 'Event Publication', 'Media Production'],
                'sort_order' => 3,
            ]),
            new Experience([
                'role' => 'Committee Member',
                'organization' => '2025 IT Del Pre-UTBK Tryout Event (IT Del x Privy x Huawei)',
                'type' => 'Kepanitiaan',
                'period' => 'Apr 2025',
                'location' => 'Laguboti, Sumatera Utara',
                'description' => 'Berpartisipasi aktif sebagai panitia pelaksana kegiatan tryout nasional kolaborasi Institut Teknologi Del bersama Privy dan Huawei.',
                'skills' => ['Event Operations', 'Coordination', 'Teamwork'],
                'sort_order' => 4,
            ]),
        ]);

        return [$projects, $certificates, $awards, $educations, $experiences];
    }
}
