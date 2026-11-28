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

        return back()->with('success', 'Thanks! Verdant Bowl will follow up within one business day.');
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
            'organic-dog-food' => [
                'title' => 'Organic Dog Food',
                'summary' => 'Small-batch organic dog formulas with lot-level sourcing notes.',
                'body' => 'Verdant Bowl documents farm lots on every dog food run so retailers can speak clearly about ingredients.',
                'image' => 'https://images.unsplash.com/photo-1464226184884-fa280b87c399?auto=format&fit=crop&w=1600&q=80',
            ],
            'organic-cat-food' => [
                'title' => 'Organic Cat Food',
                'summary' => 'Organic cat recipes with protein-forward profiles.',
                'body' => 'Cat lines keep moisture and protein targets documented for boutique partners.',
                'image' => 'https://images.unsplash.com/photo-1416879595882-3373a0480b5b?auto=format&fit=crop&w=1600&q=80',
            ],
            'limited-ingredient' => [
                'title' => 'Limited-Ingredient Line',
                'summary' => 'Simplified recipes for sensitive pets with short ingredient lists.',
                'body' => 'Limited lines reduce guesswork — we publish full lists and lot codes on each case.',
                'image' => 'https://images.unsplash.com/photo-1589924691995-400dc9dac9cb?auto=format&fit=crop&w=1600&q=80',
            ],
            'wholesale-pack' => [
                'title' => 'Wholesale Retail Pack',
                'summary' => 'Case packs for natural pet retailers with shelf tags.',
                'body' => 'Wholesale packs include shelf talkers and reorder cadence suggestions.',
                'image' => 'https://images.unsplash.com/photo-1450778869180-41d0601e046e?auto=format&fit=crop&w=1600&q=80',
            ],
            'farm-copack' => [
                'title' => 'Farm Co-Pack Run',
                'summary' => 'Co-pack production for partner farms needing pet-food SKUs.',
                'body' => 'Co-pack jobs reserve kitchen windows and packaging inventory before mix day.',
                'image' => 'https://images.unsplash.com/photo-1548199973-03cce0bbc87b?auto=format&fit=crop&w=1600&q=80',
            ],
            'subscription-refill' => [
                'title' => 'Subscription Refill',
                'summary' => 'Household refill schedules with case holds at the Eugene desk.',
                'body' => 'Refills keep production planning honest so regulars are not scrambling for last-minute bags.',
                'image' => 'https://images.unsplash.com/photo-1601758228041-f3b2795255f1?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
