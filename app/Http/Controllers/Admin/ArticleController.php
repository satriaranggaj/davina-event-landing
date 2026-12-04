<?php

namespace App\Http\Controllers\Admin;

use App\Models\Article;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ArticleController extends Controller
{
    public function index()
    {
        return Inertia::render('Admin/Articles/Index', [
            'articles' => Article::orderBy('sort_order')->orderByDesc('published_at')->orderBy('id')->get(),
        ]);
    }

    public function create()
    {
        return Inertia::render('Admin/Articles/Create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate($this->rules());
        $validated = $this->storeImage($request, $validated);

        Article::create($validated);

        return redirect()->route('admin.articles.index')->with('success', 'Artikel berhasil dibuat');
    }

    public function edit(Article $article)
    {
        return Inertia::render('Admin/Articles/Edit', [
            'article' => $article,
        ]);
    }

    public function update(Request $request, Article $article)
    {
        $validated = $request->validate($this->rules($article));

        if ($request->hasFile('image')) {
            $validated = $this->storeImage($request, $validated);
        } else {
            unset($validated['image']);
        }

        $article->update($validated);

        return redirect()->route('admin.articles.index')->with('success', 'Artikel berhasil diperbarui');
    }

    public function destroy(Article $article)
    {
        $article->delete();

        return redirect()->route('admin.articles.index')->with('success', 'Artikel berhasil dihapus');
    }

    private function rules(?Article $article = null): array
    {
        $slugUnique = 'unique:articles,slug'.($article ? ','.$article->id : '');

        return [
            'title' => 'required|string|max:255',
            'slug' => ['required', 'string', 'max:255', $slugUnique],
            'category' => 'nullable|string|max:255',
            'excerpt' => 'nullable|string',
            'content' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'author' => 'nullable|string|max:255',
            'published_at' => 'nullable|date',
            'calculator_type' => 'nullable|in:ac-btu,wedding-chairs',
            'checklist_heading' => 'nullable|string|max:255',
            'checklist_items' => 'nullable|array',
            'checklist_items.*' => 'required|string',
            'faqs' => 'nullable|array',
            'faqs.*.question' => 'required|string',
            'faqs.*.answer' => 'required|string',
            'cta_heading' => 'nullable|string|max:255',
            'cta_text' => 'nullable|string',
            'cta_button' => 'nullable|string|max:255',
            'whatsapp_message' => 'nullable|string',
            'active' => 'required|boolean',
            'sort_order' => 'required|integer',
        ];
    }

    private function storeImage(Request $request, array $validated): array
    {
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('articles', 'public');
            $validated['image'] = '/storage/'.$path;
        }

        return $validated;
    }
}
