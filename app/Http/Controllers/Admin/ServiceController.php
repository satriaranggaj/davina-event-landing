<?php

namespace App\Http\Controllers\Admin;

use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;

class ServiceController extends Controller
{
    public function index()
    {
        return Inertia::render('Admin/Services/Index', [
            'services' => Service::orderBy('sort_order')->orderBy('id')->get(),
        ]);
    }

    public function create()
    {
        return Inertia::render('Admin/Services/Create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate($this->rules());

        Service::create($validated);

        return redirect()->route('admin.services.index')->with('success', 'Layanan berhasil dibuat');
    }

    public function edit(Service $service)
    {
        return Inertia::render('Admin/Services/Edit', [
            'service' => $service,
        ]);
    }

    public function update(Request $request, Service $service)
    {
        $validated = $request->validate($this->rules($service));

        $service->update($validated);

        return redirect()->route('admin.services.index')->with('success', 'Layanan berhasil diperbarui');
    }

    public function destroy(Service $service)
    {
        $service->delete();

        return redirect()->route('admin.services.index')->with('success', 'Layanan berhasil dihapus');
    }

    private function rules(?Service $service = null): array
    {
        return [
            'title' => [
                'bail',
                'required',
                'string',
                'max:255',
                function (string $attribute, mixed $value, \Closure $fail) use ($service): void {
                    $slug = Str::slug($value);

                    if ($slug === '') {
                        $fail('Judul layanan harus mengandung huruf atau angka.');

                        return;
                    }

                    $hasSlugConflict = Service::query()
                        ->get(['id', 'title'])
                        ->contains(fn (Service $existing) => $existing->id !== $service?->id
                            && Str::slug($existing->title) === $slug);

                    if ($hasSlugConflict) {
                        $fail('Judul layanan menghasilkan URL detail yang sudah digunakan.');
                    }
                },
            ],
            'description' => 'required|string',
            'icon' => 'nullable|string|max:100',
            'sort_order' => 'required|integer',
            'active' => 'required|boolean',
        ];
    }
}
