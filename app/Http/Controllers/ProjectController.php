<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Client;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ProjectController extends Controller
{
    public function index(Request $request)
    {
        $query = Project::with(['client', 'user'])
            ->forUser($request->user()->id);

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        if ($request->has('client_id')) {
            $query->where('client_id', $request->client_id);
        }

        $projects = $query->latest()->paginate(15);

        return Inertia::render('Projects/Index', [
            'projects' => $projects,
            'clients' => Client::forUser($request->user()->id)->get(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'client_id' => 'required|exists:clients,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'hourly_rate' => 'nullable|numeric|min:0',
            'status' => 'required|in:active,completed,on_hold',
        ]);

        $project = $request->user()->projects()->create($validated);

        return redirect()->back()->with('success', 'Project created successfully');
    }

    public function show(Project $project)
    {
        $this->authorize('view', $project);

        $project->load([
            'client',
            'user',
            'timeEntries' => function ($query) {
                $query->latest();
            },
            'invoices' => function ($query) {
                $query->latest();
            }
        ]);

        return Inertia::render('Projects/Show', [
            'project' => $project,
            'totalHours' => $project->total_hours,
            'totalRevenue' => $project->total_revenue,
        ]);
    }

    public function update(Request $request, Project $project)
    {
        $this->authorize('update', $project);

        $validated = $request->validate([
            'client_id' => 'required|exists:clients,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'hourly_rate' => 'nullable|numeric|min:0',
            'status' => 'required|in:active,completed,on_hold',
        ]);

        $project->update($validated);

        return redirect()->back()->with('success', 'Project updated successfully');
    }

    public function destroy(Project $project)
    {
        $this->authorize('delete', $project);

        $project->delete();

        return redirect()->back()->with('success', 'Project deleted successfully');
    }
}
