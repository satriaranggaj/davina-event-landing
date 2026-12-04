<?php

namespace Tests\Feature\Admin;

use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class ServiceManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_admin_can_manage_services(): void
    {
        $service = Service::create([
            'title' => 'Sewa Blower',
            'description' => 'Layanan blower untuk acara.',
            'icon' => 'Wind',
            'sort_order' => 1,
            'active' => true,
        ]);

        $this->get(route('admin.services.index'))
            ->assertRedirect(route('login'));

        $this->actingAs(User::factory()->create())
            ->get(route('admin.services.index'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Admin/Services/Index')
                ->has('services', 1)
                ->where('services.0.title', $service->title));

        $this->post(route('admin.services.store'), [
            'title' => 'Sewa AC',
            'description' => 'Pendingin untuk acara.',
            'icon' => 'Snowflake',
            'sort_order' => 2,
            'active' => true,
        ])->assertRedirect(route('admin.services.index'));

        $createdService = Service::where('title', 'Sewa AC')->firstOrFail();

        $this->assertDatabaseHas('services', [
            'id' => $createdService->id,
            'icon' => 'Snowflake',
            'active' => true,
        ]);

        $this->get(route('services.index'))
            ->assertInertia(fn (Assert $page) => $page
                ->component('Services/Index')
                ->where('services.1.title', 'Sewa AC'));

        $this->get(route('services.show', $createdService->slug))
            ->assertInertia(fn (Assert $page) => $page
                ->component('Services/Show')
                ->where('service.title', 'Sewa AC'));

        $this->put(route('admin.services.update', $createdService), [
            'title' => 'Sewa AC Portable',
            'description' => 'Unit pendingin portabel untuk acara.',
            'icon' => 'Snowflake',
            'sort_order' => 3,
            'active' => false,
        ])->assertRedirect(route('admin.services.index'));

        $this->assertDatabaseHas('services', [
            'id' => $createdService->id,
            'title' => 'Sewa AC Portable',
            'sort_order' => 3,
            'active' => false,
        ]);

        $createdService->refresh();
        $this->get(route('services.show', $createdService->slug))->assertNotFound();

        $this->delete(route('admin.services.destroy', $createdService))
            ->assertRedirect(route('admin.services.index'));

        $this->assertDatabaseMissing('services', ['id' => $createdService->id]);
    }

    public function test_service_titles_with_duplicate_public_slugs_are_rejected(): void
    {
        Service::create([
            'title' => 'Lighting & Audio',
            'description' => 'Peralatan untuk acara.',
            'sort_order' => 1,
            'active' => true,
        ]);

        $this->actingAs(User::factory()->create())
            ->from(route('admin.services.create'))
            ->post(route('admin.services.store'), [
                'title' => 'Lighting Audio',
                'description' => 'Peralatan lain untuk acara.',
                'sort_order' => 2,
                'active' => true,
            ])
            ->assertSessionHasErrors('title');
    }
}
