<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\BusinessInfo;
use App\Models\Category;
use App\Models\Faq;
use App\Models\Gallery;
use App\Models\Product;
use App\Models\Service;
use App\Models\Testimonial;
use App\Support\MapEmbedUrl;
use Inertia\Inertia;
use Inertia\Response;

class LandingPageController extends Controller
{
    public function index(): Response
    {
        $categories = Category::where('active', true)
            ->orderBy('sort_order')
            ->with(['products' => function ($query) {
                $query->with('variants')->where('active', true)->orderBy('sort_order');
            }])
            ->get();

        $featuredProducts = Product::with('variants')->where('active', true)
            ->orderBy('sort_order')
            ->take(12)
            ->get();

        $services = Service::where('active', true)
            ->orderBy('sort_order')
            ->get();

        $galleries = Gallery::where('active', true)
            ->orderBy('sort_order')
            ->get();

        $testimonials = Testimonial::where('active', true)
            ->orderBy('sort_order')
            ->get();

        $faqs = Faq::where('active', true)
            ->orderBy('sort_order')
            ->get();

        $articles = Article::where('active', true)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->orderByDesc('published_at')
            ->orderBy('sort_order')
            ->take(3)
            ->get();

        // Get business info from database or use defaults
        $businessInfo = BusinessInfo::first() ?? new BusinessInfo;

        return Inertia::render('LandingPage', [
            'categories' => $categories,
            'featuredProducts' => $featuredProducts,
            'services' => $services,
            'galleries' => $galleries,
            'testimonials' => $testimonials,
            'faqs' => $faqs,
            'articles' => $articles,
            'businessName' => $businessInfo->business_name ?? 'Davina Event',
            'businessService' => $businessInfo->service ?? 'Sewa Blower, AC, Lighting, Catering Gear',
            'whatsappNumber' => $businessInfo->whatsapp_number ?? '6281234567890',
            'ownerName' => $businessInfo->owner_name ?? 'Davina Event',
            'ownerBankAccount' => $businessInfo->owner_bank_account ?? '1234567890',
            'ownerBankName' => $businessInfo->owner_bank_name ?? 'BCA',
            'email' => $businessInfo->email,
            'phone' => $businessInfo->phone,
            'instagram' => $businessInfo->instagram,
            'tiktok' => $businessInfo->tiktok,
            'facebook' => $businessInfo->facebook,
            'locationLink' => $businessInfo->location_link,
            'mapEmbedUrl' => MapEmbedUrl::resolve($businessInfo?->map_embed_code),
        ]);
    }
}
