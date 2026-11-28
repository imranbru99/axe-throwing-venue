<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\KnowledgeArticle;
use App\Models\Post;
use App\Services\AiService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SiteController extends Controller
{
    public function home(): View
    {
        $posts = Post::query()->where('is_published', true)->latest('published_at')->take(3)->get();

        return view('pages.home', compact('posts'));
    }

    public function services(): View
    {
        return view('pages.services');
    }

    public function serviceShow(string $slug): View
    {
        $services = $this->serviceCatalog();
        abort_unless(isset($services[$slug]), 404);

        return view('services.show', [
            'slug' => $slug,
            'service' => $services[$slug],
            'services' => $services,
        ]);
    }

    public function about(): View
    {
        return view('pages.about');
    }

    public function contact(): View
    {
        return view('pages.contact');
    }

    public function contactStore(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:180'],
            'phone' => ['nullable', 'string', 'max:40'],
            'subject' => ['nullable', 'string', 'max:180'],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        ContactMessage::query()->create($data);

        return back()->with('success', 'Thanks! Timberthrow will follow up within one business day.');
    }

    public function blog(): View
    {
        $posts = Post::query()->where('is_published', true)->latest('published_at')->paginate(9);

        return view('blog.index', compact('posts'));
    }

    public function blogShow(string $slug): View
    {
        $post = Post::query()->where('slug', $slug)->where('is_published', true)->firstOrFail();

        return view('blog.show', compact('post'));
    }

    public function knowledge(): View
    {
        $articles = KnowledgeArticle::query()->where('is_published', true)->orderBy('category')->orderBy('title')->get()->groupBy('category');

        return view('kb.index', compact('articles'));
    }

    public function knowledgeShow(string $slug): View
    {
        $article = KnowledgeArticle::query()->where('slug', $slug)->where('is_published', true)->firstOrFail();

        return view('kb.show', compact('article'));
    }

    public function chat(Request $request, AiService $ai)
    {
        $data = $request->validate([
            'message' => ['required', 'string', 'max:2000'],
            'session_id' => ['nullable', 'string', 'max:80'],
        ]);

        $result = $ai->chat($data['message'], $data['session_id'] ?? null);

        return response()->json($result);
    }

    /** @return array<string, array<string, string>> */
    protected function serviceCatalog(): array
    {
        return [
            'open-lane-session' => [
                'title' => 'Open Lane Session',
                'summary' => 'Coach briefing then timed lane throws.',
                'body' => 'Timberthrow lanes include waivers, briefing, and axe rotation.',
                'image' => 'https://images.unsplash.com/photo-1599058945522-28d584b6f14f?auto=format&fit=crop&w=1600&q=80',
            ],
            'private-party' => [
                'title' => 'Private Party',
                'summary' => 'Hosted birthdays and celebration blocks.',
                'body' => 'Private parties lock lanes, coach, and add-ons on one booking.',
                'image' => 'https://images.unsplash.com/photo-1511795409834-ef04bbd61622?auto=format&fit=crop&w=1600&q=80',
            ],
            'league-night' => [
                'title' => 'League Night',
                'summary' => 'Weekly standings and scored matches.',
                'body' => 'League nights sync scores so rivalries stay documented.',
                'image' => 'https://images.unsplash.com/photo-1571019614242-c5c5dee9f50b?auto=format&fit=crop&w=1600&q=80',
            ],
            'coaching-clinic' => [
                'title' => 'Coaching Clinic',
                'summary' => 'Form-focused sessions for new throwers.',
                'body' => 'Clinics cover stance, release, and safety before free play.',
                'image' => 'https://images.unsplash.com/photo-1517836357463-d25dfeac3438?auto=format&fit=crop&w=1600&q=80',
            ],
            'mobile-target' => [
                'title' => 'Mobile Target',
                'summary' => 'Pop-up targets for offsite events.',
                'body' => 'Mobile targets schedule delivery, setup, and coach staffing.',
                'image' => 'https://images.unsplash.com/photo-1461896836934-ffe607ba6851?auto=format&fit=crop&w=1600&q=80',
            ],
            'corporate-challenge' => [
                'title' => 'Corporate Challenge',
                'summary' => 'Team brackets with hosted scoring.',
                'body' => 'Corporate challenges add facilitation and invoice-ready notes.',
                'image' => 'https://images.unsplash.com/photo-1552664730-d307ca884978?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}