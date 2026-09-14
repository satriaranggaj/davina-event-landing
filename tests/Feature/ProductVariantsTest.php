<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class ProductVariantsTest extends TestCase
{
    use RefreshDatabase;

    private function data(array $extra = []): array
    {
        $category = Category::firstOrCreate(['slug' => 'equipment'], ['name' => 'Equipment']);

        return array_replace([
            'name' => 'Blower', 'slug' => 'blower', 'description' => '',
            'price_per_unit' => '250000', 'price_unit' => 'hari',
            'minimum_order' => '1', 'stock' => '10', 'category_id' => $category->id,
        ], $extra);
    }

    private function variant(array $extra = []): array
    {
        return array_replace(['name' => 'Large', 'price' => '350000', 'stock' => '5', 'active' => '1'], $extra);
    }

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->create());
        Storage::fake('public');
    }

    public function test_create_without_one_and_multiple_variants(): void
    {
        foreach ([[], [$this->variant()], [$this->variant(), $this->variant(['name' => 'Premium', 'active' => '0'])]] as $index => $variants) {
            $this->post(route('admin.products.store'), $this->data(['slug' => 'blower-'.$index, 'variants' => $variants]))->assertSessionHasNoErrors()->assertRedirect(route('admin.products.index'));
            $product = Product::where('slug', 'blower-'.$index)->firstOrFail();
            $this->assertCount(count($variants), $product->variants);
            foreach ($product->variants as $order => $variant) {
                $this->assertSame($order, $variant->sort_order);
            }
        }
        $this->assertFalse(Product::where('slug', 'blower-2')->first()->variants->last()->active);
    }

    public function test_spoofed_update_retains_image_and_can_add_replace_remove_variants(): void
    {
        $product = Product::create($this->data(['image' => '/storage/products/old.jpg']));
        foreach ([[], [$this->variant()], [$this->variant(['name' => 'Standard']), $this->variant()], []] as $variants) {
            $this->post(route('admin.products.update', $product), $this->data([
                '_method' => 'PUT', 'name' => 'Updated', 'price_per_unit' => '280000',
                'stock' => '8', 'image' => null, 'variants' => $variants ?: null,
            ]))->assertSessionHasNoErrors()->assertRedirect(route('admin.products.index'));
            $product->refresh();
            $this->assertSame('/storage/products/old.jpg', $product->image);
            $this->assertSame('Updated', $product->name);
            $this->assertEquals(280000, $product->price_per_unit);
            $this->assertEquals(8, $product->stock);
            $this->assertCount(count($variants), $product->variants);
        }
    }

    public function test_image_upload_on_create_and_spoofed_update(): void
    {
        $image = fn () => UploadedFile::fake()->createWithContent('pixel.png', base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+a3ioAAAAASUVORK5CYII='));
        $this->post(route('admin.products.store'), $this->data(['image' => $image(), 'variants' => [$this->variant()]]))->assertSessionHasNoErrors();
        $product = Product::firstOrFail();
        $old = $product->image;
        Storage::disk('public')->assertExists(str_replace('/storage/', '', $old));
        $this->post(route('admin.products.update', $product), $this->data(['_method' => 'PUT', 'image' => $image(), 'variants' => [$this->variant()]]))->assertSessionHasNoErrors();
        $this->assertNotSame($old, $product->fresh()->image);
        Storage::disk('public')->assertExists(str_replace('/storage/', '', $product->fresh()->image));
    }

    public function test_invalid_variant_leaves_product_and_variants_unchanged(): void
    {
        $product = Product::create($this->data(['image' => 'old.jpg']));
        $variant = $product->variants()->create($this->variant());
        $this->post(route('admin.products.update', $product), $this->data(['_method' => 'PUT', 'name' => 'Invalid change', 'variants' => [$this->variant(['price' => '-1'])]]))->assertSessionHasErrors('variants.0.price');
        $this->assertSame('Blower', $product->fresh()->name);
        $this->assertDatabaseHas('product_variants', ['id' => $variant->id]);
    }

    public function test_edit_and_public_payload_include_ordered_variants_and_delete_cascades(): void
    {
        $product = Product::create($this->data(['image' => 'old.jpg']));
        $product->variants()->create($this->variant(['sort_order' => 1]));
        $product->variants()->create($this->variant(['name' => 'Standard', 'sort_order' => 0]));
        $this->get(route('admin.products.edit', $product))->assertInertia(fn (Assert $page) => $page->component('Admin/Products/Edit')->has('product.variants', 2)->where('product.variants.0.name', 'Standard'));
        $this->get(route('home'))->assertInertia(fn (Assert $page) => $page->component('LandingPage')->has('featuredProducts.0.variants', 2));
        $this->delete(route('admin.products.destroy', $product))->assertRedirect();
        $this->assertDatabaseCount('product_variants', 0);
    }

    public function test_failed_variant_insert_rolls_back_product_and_old_variants(): void
    {
        $product = Product::create($this->data(['image' => 'old.jpg']));
        $variant = $product->variants()->create($this->variant());
        ProductVariant::creating(function () {
            throw new \RuntimeException('Simulated variant write failure');
        });
        $this->withoutExceptionHandling();
        try {
            $this->post(route('admin.products.update', $product), $this->data(['_method' => 'PUT', 'name' => 'Changed', 'variants' => [$this->variant()]]));
            $this->fail('Expected variant write to fail');
        } catch (\RuntimeException $exception) {
            $this->assertSame('Simulated variant write failure', $exception->getMessage());
        }
        $this->assertSame('Blower', $product->fresh()->name);
        $this->assertDatabaseHas('product_variants', ['id' => $variant->id]);
    }

    public function test_variant_migration_can_roll_back_and_run_again(): void
    {
        $migration = require database_path('migrations/2026_09_14_000000_create_product_variants_table.php');
        $migration->down();
        $this->assertFalse(Schema::hasTable('product_variants'));
        $this->assertTrue(Schema::hasColumn('products', 'price_per_unit'));
        $migration->up();
        $this->assertTrue(Schema::hasTable('product_variants'));
    }
}
