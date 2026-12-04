<?php

namespace App\Http\Controllers\Admin;

use App\Models\Project;
use App\Models\Service;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ProjectController extends Controller
{
    public function index()
    {
        return Inertia::render('Admin/Projects/Index', [
            'projects' => Project::with('service')->orderBy('sort_order')->orderBy('id')->get(),
        ]);
    }

    public function create()
    {
        return Inertia::render('Admin/Projects/Create', [
            'services' => Service::orderBy('sort_order')->orderBy('title')->get(['id', 'title']),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate($this->rules());
        $validated = $this->storeImage($request, $validated);

        Project::create($validated);

        return redirect()->route('admin.projects.index')->with('success', 'Proyek berhasil dibuat');
    }

    public function edit(Project $project)
    {
        return Inertia::render('Admin/Projects/Edit', [
            'project' => $project,
            'services' => Service::orderBy('sort_order')->orderBy('title')->get(['id', 'title']),
        ]);
    }

    public function update(Request $request, Project $project)
    {
        $validated = $request->validate($this->rules($project));

        if ($request->hasFile('image')) {
            $validated = $this->storeImage($request, $validated);
        } else {
            unset($validated['image']);
        }

        $project->update($validated);

        return redirect()->route('admin.projects.index')->with('success', 'Proyek berhasil diperbarui');
    }

    public function destroy(Project $project)
    {
        $project->delete();

        return redirect()->route('admin.projects.index')->with('success', 'Proyek berhasil dihapus');
    }

    private function rules(?Project $project = null): array
    {
        $slugUnique = 'unique:projects,slug'.($project ? ','.$project->id : '');

        return [
            'title' => 'required|string|max:255',
            'slug' => ['required', 'string', 'max:255', $slugUnique],
            'city' => 'nullable|string|max:255',
            'sub_region' => 'nullable|string|max:255',
            'event_category' => 'nullable|string|max:255',
            'area' => 'nullable|string|max:255',
            'event_date' => 'nullable|date',
            'date_label' => 'nullable|string|max:255',
            'equipment' => 'nullable|string',
            'description' => 'nullable|string',
            'overview_paragraphs' => 'nullable|array',
            'overview_paragraphs.*' => 'required|string',
            'equipment_breakdown' => 'nullable|array',
            'equipment_breakdown.*' => 'required|string',
            'service_area_districts' => 'nullable|array',
            'service_area_districts.*' => 'required|string',
            'service_id' => 'nullable|exists:services,id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'active' => 'required|boolean',
            'sort_order' => 'required|integer',
        ];
    }

    private function storeImage(Request $request, array $validated): array
    {
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('projects', 'public');
            $validated['image'] = '/storage/'.$path;
        }

        return $validated;
    }
}
