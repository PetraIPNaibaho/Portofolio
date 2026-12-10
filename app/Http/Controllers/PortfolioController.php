<?php

namespace App\Http\Controllers;

use App\Models\Award;
use App\Models\Certificate;
use App\Models\Comment;
use App\Models\ContactMessage;
use App\Models\Experience;
use App\Models\Project;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PortfolioController extends Controller
{
    public function index(): View
    {
        $projects = Project::orderBy('sort_order')->orderBy('id')->get();
        $certificates = Certificate::orderBy('id')->get();
        $awards = Award::orderBy('id')->get();
        $educations = Experience::where('type', 'Education')->orderBy('sort_order')->get();
        $experiences = Experience::where('type', '!=', 'Education')->orderBy('sort_order')->get();
        $comments = Comment::where('is_approved', true)->latest('created_at')->latest('id')->get();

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
            'github_handle' => '@zerofiften21',
            'github_url' => 'https://github.com/zerofiften21',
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
                'image' => '/images/portfolio/petra-beach-portrait.jpg',
                'caption' => 'Field & Exploration · Sumatera Utara',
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
            'comments',
            'galleryMoments'
        ));
    }

    public function storeComment(Request $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'body' => ['required', 'string', 'max:1000'],
            'avatar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:5120'],
        ], [
            'name.required' => 'Nama wajib diisi.',
            'body.required' => 'Komentar tidak boleh kosong.',
            'avatar.image' => 'File foto profil harus berupa gambar.',
            'avatar.max' => 'Ukuran foto profil maksimal 5MB.',
        ]);

        $avatarPath = null;
        if ($request->hasFile('avatar')) {
            $avatarPath = $request->file('avatar')->store('avatars', 'public');
        }

        $comment = Comment::create([
            'name' => trim($validated['name']),
            'body' => trim($validated['body']),
            'avatar_path' => $avatarPath,
            'is_approved' => true,
        ]);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'status' => 'success',
                'message' => 'Komentar berhasil dikirim! Terima kasih sudah berkunjung.',
                'comment' => [
                    'id' => $comment->id,
                    'name' => $comment->name,
                    'body' => $comment->body,
                    'avatar_url' => $comment->avatar_url,
                    'initials' => $comment->initials,
                    'formatted_date' => $comment->created_at->format('M d, Y'),
                ],
                'total_comments' => Comment::where('is_approved', true)->count(),
            ], 201);
        }

        return back()->with('comment_success', 'Komentar berhasil dikirim! Terima kasih sudah berkunjung.');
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

        ContactMessage::create([
            'name' => trim($validated['name']),
            'email' => trim($validated['email']),
            'message' => trim($validated['message']),
            'is_read' => false,
        ]);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'status' => 'success',
                'message' => 'Pesan Anda berhasil terkirim! Petra akan segera menghubungi Anda kembali.',
            ], 201);
        }

        return back()->with('contact_success', 'Pesan Anda berhasil terkirim! Petra akan segera menghubungi Anda kembali.');
    }
}
