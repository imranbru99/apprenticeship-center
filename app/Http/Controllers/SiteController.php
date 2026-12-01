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

        return back()->with('success', 'Thanks! Journeycove will follow up within one business day.');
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
            'apprentice-intake' => [
                'title' => 'Apprentice Intake',
                'summary' => 'Apprentice Intake intake with ERP tracking.',
                'body' => 'Journeycove apprentice intake desks log prerequisites, adviser notes, and billing codes on one student record.',
                'image' => 'https://images.unsplash.com/photo-1581091226825-a6eabb98d507?auto=format&fit=crop&w=1600&q=80',
            ],
            'union-trade-tracks' => [
                'title' => 'Union Trade Tracks',
                'summary' => 'Union Trade Tracks intake with ERP tracking.',
                'body' => 'Journeycove union trade tracks desks log prerequisites, adviser notes, and billing codes on one student record.',
                'image' => 'https://images.unsplash.com/photo-1504917591158-50959af42fc4?auto=format&fit=crop&w=1600&q=80',
            ],
            'ojt-skills-labs' => [
                'title' => 'OJT Skills Labs',
                'summary' => 'OJT Skills Labs intake with ERP tracking.',
                'body' => 'Journeycove ojt skills labs desks log prerequisites, adviser notes, and billing codes on one student record.',
                'image' => 'https://images.unsplash.com/photo-1503387762-592deb58ef4e?auto=format&fit=crop&w=1600&q=80',
            ],
            'journeyman-review-desk' => [
                'title' => 'Journeyman Review Desk',
                'summary' => 'Journeyman Review Desk intake with ERP tracking.',
                'body' => 'Journeycove journeyman review desk desks log prerequisites, adviser notes, and billing codes on one student record.',
                'image' => 'https://images.unsplash.com/photo-1581092910564-313c66b8cd17?auto=format&fit=crop&w=1600&q=80',
            ],
            'employer-partner-registrar' => [
                'title' => 'Employer Partner Registrar',
                'summary' => 'Employer Partner Registrar intake with ERP tracking.',
                'body' => 'Journeycove employer partner registrar desks log prerequisites, adviser notes, and billing codes on one student record.',
                'image' => 'https://images.unsplash.com/photo-1535955493602-81f814ecf10e?auto=format&fit=crop&w=1600&q=80',
            ],
            'continuing-trade-credentials' => [
                'title' => 'Continuing Trade Credentials',
                'summary' => 'Continuing Trade Credentials intake with ERP tracking.',
                'body' => 'Journeycove continuing trade credentials desks log prerequisites, adviser notes, and billing codes on one student record.',
                'image' => 'https://images.unsplash.com/photo-1542744173-8e7e53415bb0?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
