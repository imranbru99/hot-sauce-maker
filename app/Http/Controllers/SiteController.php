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

        return back()->with('success', 'Thanks! Scorchlane will follow up within one business day.');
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
            'custom-sauce' => [
                'title' => 'Custom Sauce Development',
                'summary' => 'Recipe development with heat ladder targets and cook sheets.',
                'body' => 'Scorchlane iterates until the lock is signed, then stores pepper lots against Scoville targets.',
                'image' => 'https://images.unsplash.com/photo-1565929753437-b5ef4a5d8d4e?auto=format&fit=crop&w=1600&q=80',
            ],
            'wholesale-cases' => [
                'title' => 'Wholesale Bottled Cases',
                'summary' => 'Case packs for restaurants, bars, and retailers.',
                'body' => 'Cold or ambient ship notes travel with lot codes so receiving teams rotate correctly.',
                'image' => 'https://images.unsplash.com/photo-1472476443507-c7a5948772fc?auto=format&fit=crop&w=1600&q=80',
            ],
            'private-label' => [
                'title' => 'Private-Label Runs',
                'summary' => 'Custom brands with bottle art, heat claims, and case packs.',
                'body' => 'Artwork approvals and fill dates sit next to cook sheets.',
                'image' => 'https://images.unsplash.com/photo-1604908176997-125f25cc6f3d?auto=format&fit=crop&w=1600&q=80',
            ],
            'house-sauce' => [
                'title' => 'Restaurant House Sauce',
                'summary' => 'Exclusive sauces for chef menus with reorder cadence.',
                'body' => 'Usage forecasts from kitchens drive cook slots.',
                'image' => 'https://images.unsplash.com/photo-1592419044706-39796d40f98c?auto=format&fit=crop&w=1600&q=80',
            ],
            'tasting-flight' => [
                'title' => 'Tasting Flights',
                'summary' => 'Guided heat ladders for retail launches and staff training.',
                'body' => 'Flights produce tasting cards teams can reuse.',
                'image' => 'https://images.unsplash.com/photo-1547592166-23ac45744acd?auto=format&fit=crop&w=1600&q=80',
            ],
            'popup-heat-bar' => [
                'title' => 'Pop-up Heat Bar',
                'summary' => 'Staffed tasting bars for markets and events.',
                'body' => 'Event kits and staffing hours are inventory-tracked like any other order.',
                'image' => 'https://images.unsplash.com/photo-1513558161293-cdaf765ed2fd?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
