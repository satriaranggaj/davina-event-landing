<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\BusinessInfo;
use App\Models\Product;
use App\Models\Project;
use App\Models\Service;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class PublicContentController extends Controller
{
    public function servicesIndex(): Response
    {
        return Inertia::render('Services/Index', [
            'businessName' => $this->businessName(),
            'businessService' => $this->businessService(),
            'whatsappNumber' => $this->whatsappNumber(),
            'services' => Service::where('active', true)
                ->orderBy('sort_order')
                ->get(),
        ]);
    }

    public function serviceShow(string $slug): Response
    {
        $service = Service::where('active', true)
            ->get()
            ->first(fn (Service $item) => Str::slug($item->title) === $slug);

        abort_unless($service, 404);

        return Inertia::render('Services/Show', [
            'businessName' => $this->businessName(),
            'businessService' => $this->businessService(),
            'whatsappNumber' => $this->whatsappNumber(),
            'service' => $service,
            'products' => Product::with(['category', 'variants'])
                ->where('active', true)
                ->orderBy('sort_order')
                ->get(),
        ]);
    }

    public function projectsIndex(): Response
    {
        return Inertia::render('Projects/Index', [
            'businessName' => $this->businessName(),
            'businessService' => $this->businessService(),
            'whatsappNumber' => $this->whatsappNumber(),
            'projects' => Project::where('active', true)
                ->orderBy('sort_order')
                ->orderByDesc('event_date')
                ->get(),
        ]);
    }

    public function projectShow(Project $project): Response
    {
        abort_unless($project->active, 404);

        return Inertia::render('Projects/Show', [
            'businessName' => $this->businessName(),
            'businessService' => $this->businessService(),
            'whatsappNumber' => $this->whatsappNumber(),
            'project' => $project,
            'relatedProjects' => Project::where('active', true)
                ->where('id', '!=', $project->id)
                ->where('city', $project->city)
                ->orderBy('sort_order')
                ->limit(3)
                ->get(),
        ]);
    }

    public function articlesIndex(): Response
    {
        return Inertia::render('Articles/Index', [
            'businessName' => $this->businessName(),
            'businessService' => $this->businessService(),
            'whatsappNumber' => $this->whatsappNumber(),
            'articles' => $this->publishedArticles()->get(),
        ]);
    }

    public function articleShow(Article $article): Response
    {
        abort_unless($article->active && $article->published_at?->isPast(), 404);

        return Inertia::render('Articles/Show', [
            'businessName' => $this->businessName(),
            'businessService' => $this->businessService(),
            'whatsappNumber' => $this->whatsappNumber(),
            'article' => $article,
            'relatedArticles' => $this->publishedArticles()
                ->where('id', '!=', $article->id)
                ->limit(3)
                ->get(),
        ]);
    }

    private function publishedArticles()
    {
        return Article::where('active', true)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->orderByDesc('published_at')
            ->orderBy('sort_order');
    }

    private function businessName(): string
    {
        return BusinessInfo::value('business_name') ?? 'Davina Event';
    }

    private function businessService(): string
    {
        return BusinessInfo::value('service') ?? 'Sewa Perlengkapan Event';
    }

    private function whatsappNumber(): string
    {
        return BusinessInfo::value('whatsapp_number') ?? '6281234567890';
    }
}
