<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class PublicContentTest extends TestCase
{
    use RefreshDatabase;

    public function test_published_articles_and_active_projects_are_public(): void
    {
        $article = Article::create([
            'title' => 'Panduan Acara',
            'slug' => 'panduan-acara',
            'active' => true,
            'published_at' => now()->subDay(),
        ]);
        Article::create([
            'title' => 'Draf',
            'slug' => 'draf',
            'active' => false,
            'published_at' => now()->subDay(),
        ]);

        $project = Project::create([
            'title' => 'Pernikahan di Bekasi',
            'slug' => 'pernikahan-di-bekasi',
            'city' => 'Bekasi',
            'active' => true,
        ]);
        Project::create([
            'title' => 'Proyek tersembunyi',
            'slug' => 'proyek-tersembunyi',
            'active' => false,
        ]);

        $this->get(route('home'))
            ->assertInertia(fn (Assert $page) => $page
                ->component('LandingPage')
                ->has('articles', 1)
                ->where('articles.0.title', $article->title));

        $this->get(route('articles.index'))
            ->assertInertia(fn (Assert $page) => $page
                ->component('Articles/Index')
                ->has('articles', 1)
                ->where('articles.0.title', $article->title));

        $this->get(route('articles.show', $article->slug))
            ->assertInertia(fn (Assert $page) => $page
                ->component('Articles/Show')
                ->where('article.title', $article->title));

        $this->get(route('projects.index'))
            ->assertInertia(fn (Assert $page) => $page
                ->component('Projects/Index')
                ->has('projects', 1)
                ->where('projects.0.title', $project->title));

        $this->get(route('projects.show', $project->slug))
            ->assertInertia(fn (Assert $page) => $page
                ->component('Projects/Show')
                ->where('project.title', $project->title));

        $this->get(route('articles.show', 'draf'))->assertNotFound();
        $this->get(route('projects.show', 'proyek-tersembunyi'))->assertNotFound();
    }

    public function test_project_and_article_admin_pages_require_authentication(): void
    {
        $this->get(route('admin.projects.index'))->assertRedirect(route('login'));
        $this->get(route('admin.articles.index'))->assertRedirect(route('login'));

        $this->actingAs(User::factory()->create())
            ->get(route('admin.articles.index'))
            ->assertOk();

        $this->actingAs(User::factory()->create())
            ->get(route('admin.projects.index'))
            ->assertOk();
    }
}
