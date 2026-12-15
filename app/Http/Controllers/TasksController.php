<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Proposal;

class TasksController extends Controller
{
    // Show all available projects
    public function index()
    {
        $projects = Project::with(['client', 'category', 'skills'])
            ->where('status', 'open')
            ->where('is_active', true)
            ->where(function ($query) {
                $query->whereNull('deadline')
                    ->orWhereDate('deadline', '>=', today());
            })
            ->latest()
            ->get();

        return view('tasks.index', compact('projects'));
    }

    // Show project details
    public function show($id)
    {
        $project = Project::with(['client', 'category', 'skills'])
            ->where('status', 'open')
            ->where('is_active', true)
            ->findOrFail($id);

        // Check if the logged-in freelancer already submitted a proposal
        $proposal = null;

        if (auth()->check() && auth()->user()->hasRole('freelancer')) {
            $proposal = Proposal::where('project_id', $project->id)
                ->where('freelancer_id', auth()->id())
                ->first();
        }

        return view('tasks.show', compact('project', 'proposal'));
    }

    // Show proposal submission form
    public function submitProposal($id)
    {
        // Only freelancers can submit proposals
        abort_unless(
            auth()->check() && auth()->user()->hasRole('freelancer'),
            403
        );

        $project = Project::with(['client', 'category', 'skills'])
            ->where('status', 'open')
            ->where('is_active', true)
            ->findOrFail($id);

        // Check project deadline
        if ($project->deadline && $project->deadline->lt(today())) {
            return redirect()->route('tasks.show', $project->id)
                ->with('error', 'Application deadline has passed.');
        }

        // Check if this freelancer already applied
        $proposal = Proposal::where('project_id', $project->id)
            ->where('freelancer_id', auth()->id())
            ->first();

        // If already applied, open the edit proposal page
        if ($proposal) {
            return redirect()->route('proposals.edit', $proposal->id);
        }

        return view('tasks.submit-proposal', compact('project', 'proposal'));
    }
}
