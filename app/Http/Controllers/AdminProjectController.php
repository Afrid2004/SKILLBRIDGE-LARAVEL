<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;

class AdminProjectController extends Controller
{

    public function index()
    {
        $projects = Project::with(['client', 'category'])
            ->where('is_active', true)
            ->latest()
            ->get();
        return view('dashboard.admin.projects.index', compact('projects'));
    }

    public function pendingProjects()
    {
        $projects = Project::with(['client', 'category'])
            ->where('status', 'pending')
            ->where('is_active', true)
            ->latest()
            ->get();

        return view('dashboard.admin.pending-projects.index', compact('projects'));
    }

    public function show($id)
    {
        $project = Project::with(['client', 'category', 'skills'])
            ->findOrFail($id);

        return view('dashboard.admin.projects.show', compact('project'));
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => ['required', 'in:open,rejected'],
        ]);

        $project = Project::findOrFail($id);

        abort_unless($project->status === 'pending', 403);
        abort_unless($project->is_active, 403);

        $project->update([
            'status' => $request->status,
        ]);

        return redirect()
            ->route('dashboard.admin.pending-projects.index')
            ->with('success', 'Project status updated successfully!');
    }
}
