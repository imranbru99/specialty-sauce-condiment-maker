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

        return back()->with('success', 'Thanks! Jarflame will follow up within one business day.');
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
            'hot-sauces' => [
                'title' => 'Hot Sauces',
                'summary' => 'Fermented and fresh-pepper sauces with heat curves logged.',
                'body' => 'We balance acid and heat so heat feels intentional — not accidental burn.',
                'image' => 'https://images.unsplash.com/photo-1596040033229-a0b34aec04e4?auto=format&fit=crop&w=1600&q=80',
            ],
            'bbq-glazes' => [
                'title' => 'BBQ Glazes',
                'summary' => 'Brush-on glazes for pits and restaurant lines.',
                'body' => 'Glazes are tested for cling and sugar set so they behave on real fire.',
                'image' => 'https://images.unsplash.com/photo-1472476443507-c7a9bc58ca70?auto=format&fit=crop&w=1600&q=80',
            ],
            'chili-crisps' => [
                'title' => 'Chili Crisps',
                'summary' => 'Oil-based crisps with texture and salt notes.',
                'body' => 'Crisps stay crunchy because fry and fill steps are on the batch ticket.',
                'image' => 'https://images.unsplash.com/photo-1620706857370-e1b9770e0759?auto=format&fit=crop&w=1600&q=80',
            ],
            'pickled-condiments' => [
                'title' => 'Pickled Condiments',
                'summary' => 'Pickles, chow-chow, and relish packs.',
                'body' => 'Brine strength and crunch windows are logged for shelf consistency.',
                'image' => 'https://images.unsplash.com/photo-1604908176997-125f25cc6f3d?auto=format&fit=crop&w=1600&q=80',
            ],
            'private-label' => [
                'title' => 'Private Label',
                'summary' => 'Custom recipes and labels for restaurants and retailers.',
                'body' => 'Private-label runs include formula locks, label proofs, and lot rules.',
                'image' => 'https://images.unsplash.com/photo-1547592166-23ac45744acd?auto=format&fit=crop&w=1600&q=80',
            ],
            'wholesale-cases' => [
                'title' => 'Wholesale Cases',
                'summary' => 'Case packs for Kentucky accounts.',
                'body' => 'Cases reconcile to invoices before dispatch so shelves match paperwork.',
                'image' => 'https://images.unsplash.com/photo-1516594798947-e65505dbb29d?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
