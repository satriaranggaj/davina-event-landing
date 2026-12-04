<?php

namespace Tests\Feature;

use App\Models\BusinessInfo;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use App\Support\MapEmbedUrl;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminSecurityHardeningTest extends TestCase
{
    use RefreshDatabase;

    public function test_map_embed_parser_returns_only_allowlisted_https_sources(): void
    {
        $safeUrl = 'https://www.google.com/maps/embed?pb=example';
        $html = '<iframe src="'.$safeUrl.'" onload="alert(1)"></iframe><script>alert(2)</script>';

        $this->assertSame($safeUrl, MapEmbedUrl::resolve($html));
        $this->assertSame(
            'https://www.openstreetmap.org/export/embed.html?bbox=1,2,3,4',
            MapEmbedUrl::resolve('https://www.openstreetmap.org/export/embed.html?bbox=1,2,3,4'),
        );
        $this->assertNull(MapEmbedUrl::resolve('<iframe src="javascript:alert(1)"></iframe>'));
        $this->assertNull(MapEmbedUrl::resolve('<iframe src="https://example.com/maps/embed"></iframe>'));
    }

    public function test_business_info_stores_map_embed_as_a_validated_url(): void
    {
        $admin = User::factory()->create();
        $safeUrl = 'https://www.google.com/maps/embed?pb=example';
        $html = '<iframe src="'.$safeUrl.'" onload="alert(1)"></iframe><script>alert(2)</script>';

        $this->actingAs($admin)
            ->from(route('admin.business-info.edit'))
            ->post(route('admin.business-info.update'), [
                'map_embed_code' => $html,
            ])
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('business_info', [
            'map_embed_code' => $safeUrl,
        ]);

        $this->from(route('admin.business-info.edit'))
            ->post(route('admin.business-info.update'), [
                'map_embed_code' => '<iframe src="javascript:alert(1)"></iframe>',
            ])
            ->assertSessionHasErrors('map_embed_code');
    }

    public function test_legacy_unsafe_map_markup_is_not_sent_to_the_landing_page(): void
    {
        $businessInfo = new BusinessInfo;
        $businessInfo->map_embed_code = '<iframe src="javascript:alert(1)"></iframe>';
        $businessInfo->save();

        $this->get(route('home'))
            ->assertInertia(fn ($page) => $page
                ->component('LandingPage')
                ->where('mapEmbedUrl', null));
    }

    public function test_slug_endpoint_validates_names_and_excludes_the_current_product(): void
    {
        $this->postJson('/api/check-slug', [])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('name');

        $this->postJson('/api/check-slug', ['name' => '!!!'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('name');

        $category = Category::create([
            'name' => 'Equipment',
            'slug' => 'equipment',
            'active' => true,
        ]);
        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Blower',
            'slug' => 'blower',
            'description' => '',
            'image' => '',
            'price_per_unit' => 100,
            'price_unit' => 'hari',
            'minimum_order' => 1,
            'stock' => 1,
            'active' => true,
        ]);

        $this->postJson('/api/check-slug', [
            'name' => 'Blower',
            'exclude_id' => $product->id,
        ])
            ->assertOk()
            ->assertExactJson(['slug' => 'blower', 'exists' => false]);

        $this->postJson('/api/check-slug', ['name' => 'Blower'])
            ->assertOk()
            ->assertExactJson(['slug' => 'blower', 'exists' => true]);
    }
}
