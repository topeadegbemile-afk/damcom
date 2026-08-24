<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    /**
     * Display all projects.
     */
    public function index()
    {
        $projects = Project::latest()->paginate(10);

        return view('admin.projects.index', compact('projects'));
    }

    /**
     * Show create project form.
     */
    public function create()
    {
        return view('admin.projects.create');
    }

    /**
     * Store a new project.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'location' => 'nullable|string|max:255',
            'category' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
        ]);

        if ($request->hasFile('image')) {

            $image = $request->file('image');

            $filename = time() . '_' . $image->getClientOriginalName();

            $image->move(
                public_path('images/projects'),
                $filename
            );

            $validated['image'] = $filename;
        }

        Project::create($validated);

        return redirect()
            ->route('admin.projects.index')
            ->with('success', 'Project created successfully.');
    }

    /**
     * Display one project.
     */
    public function show(Project $project)
    {
        return view('admin.projects.show', compact('project'));
    }

    /**
     * Show edit project form.
     */
    public function edit(Project $project)
    {
        return view('admin.projects.edit', compact('project'));
    }

    /**
     * Update project.
     */
    public function update(Request $request, Project $project)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'location' => 'nullable|string|max:255',
            'category' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
        ]);

        /*
        |--------------------------------------------------------------------------
        | Replace project image
        |--------------------------------------------------------------------------
        */

        if ($request->hasFile('image')) {

            // Delete old image
            if (
                $project->image &&
                file_exists(
                    public_path('images/projects/' . $project->image)
                )
            ) {
                unlink(
                    public_path('images/projects/' . $project->image)
                );
            }

            // Upload new image
            $image = $request->file('image');

            $filename = time() . '_' . $image->getClientOriginalName();

            $image->move(
                public_path('images/projects'),
                $filename
            );

            $validated['image'] = $filename;
        }

        $project->update($validated);

        return redirect()
            ->route('admin.projects.index')
            ->with('success', 'Project updated successfully.');
    }

    /**
     * Delete project.
     */
    public function destroy(Project $project)
    {
        // Delete project image
        if (
            $project->image &&
            file_exists(
                public_path('images/projects/' . $project->image)
            )
        ) {
            unlink(
                public_path('images/projects/' . $project->image)
            );
        }

        $project->delete();

        return redirect()
            ->route('admin.projects.index')
            ->with('success', 'Project deleted successfully.');
    }
}