<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Proposal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProposalController extends Controller
{
    public function index()
    {
        //
    }

    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        abort_unless(Auth::user()->hasRole('freelancer'), 403);

        $validated = $request->validate([
            'project_id' => ['required', 'exists:projects,id'],
            'cover_letter' => ['required', 'string'],
            'bid_amount' => ['required', 'numeric', 'min:1'],
            'delivery_time' => ['required', 'integer', 'min:1'],
            'attachments' => ['nullable', 'array'],
            'attachments.*' => ['file', 'max:5120', 'mimes:pdf,doc,docx,zip,jpg,jpeg,png'],
        ]);

        $project = Project::where('status', 'open')
            ->where('is_active', true)
            ->findOrFail($validated['project_id']);

        abort_if($project->client_id == Auth::id(), 403);

        if ($project->deadline && $project->deadline->lt(today())) {
            return back()->withInput()
                ->with('error', 'Application deadline has passed.');
        }

        $existingProposal = Proposal::where('project_id', $project->id)
            ->where('freelancer_id', Auth::id())
            ->first();

        if ($existingProposal) {
            return redirect()->route('proposals.edit', $existingProposal->id)
                ->with('error', 'You have already applied for this project. You can edit your proposal.');
        }

        $attachments = [];

        if ($request->hasFile('attachments')) {
            foreach ($request->file('attachments') as $file) {
                $path = $file->store('proposals/attachments', 'public');

                $attachments[] = [
                    'name' => $file->getClientOriginalName(),
                    'path' => $path,
                    'type' => $file->getClientMimeType(),
                    'size' => $file->getSize(),
                ];
            }
        }

        Proposal::create([
            'project_id' => $project->id,
            'freelancer_id' => Auth::id(),
            'cover_letter' => $validated['cover_letter'],
            'bid_amount' => $validated['bid_amount'],
            'delivery_time' => $validated['delivery_time'],
            'attachments' => $attachments,
            'status' => 'pending',
        ]);

        return redirect()->route('tasks.show', $project->id)
            ->with('success', 'Proposal submitted successfully!');
    }

    public function show(Proposal $proposal)
    {
        //
    }

    public function edit(Proposal $proposal)
    {
        abort_unless(
            Auth::user()->hasRole('freelancer') &&
                $proposal->freelancer_id == Auth::id(),
            403
        );

        $project = Project::with(['client', 'category', 'skills'])
            ->findOrFail($proposal->project_id);

        if ($project->status !== 'open' || !$project->is_active) {
            return redirect()->route('tasks.show', $project->id)
                ->with('error', 'This project is no longer accepting proposals.');
        }

        if ($project->deadline && $project->deadline->lt(today())) {
            return redirect()->route('tasks.show', $project->id)
                ->with('error', 'Application deadline has passed.');
        }

        return view('tasks.submit-proposal', compact('project', 'proposal'));
    }

    public function update(Request $request, Proposal $proposal)
    {
        abort_unless(
            Auth::user()->hasRole('freelancer') &&
                $proposal->freelancer_id == Auth::id(),
            403
        );

        $project = Project::findOrFail($proposal->project_id);

        if ($project->status !== 'open' || !$project->is_active) {
            return redirect()->route('tasks.show', $project->id)
                ->with('error', 'This project is no longer accepting proposals.');
        }

        if ($project->deadline && $project->deadline->lt(today())) {
            return redirect()->route('tasks.show', $project->id)
                ->with('error', 'Application deadline has passed.');
        }

        $validated = $request->validate([
            'cover_letter' => ['required', 'string'],
            'bid_amount' => ['required', 'numeric', 'min:1'],
            'delivery_time' => ['required', 'integer', 'min:1'],
            'attachments' => ['nullable', 'array'],
            'attachments.*' => ['file', 'max:5120', 'mimes:pdf,doc,docx,zip,jpg,jpeg,png'],
        ]);

        $attachments = $proposal->attachments ?? [];

        if ($request->hasFile('attachments')) {
            foreach ($request->file('attachments') as $file) {
                $path = $file->store('proposals/attachments', 'public');

                $attachments[] = [
                    'name' => $file->getClientOriginalName(),
                    'path' => $path,
                    'type' => $file->getClientMimeType(),
                    'size' => $file->getSize(),
                ];
            }
        }

        $proposal->update([
            'cover_letter' => $validated['cover_letter'],
            'bid_amount' => $validated['bid_amount'],
            'delivery_time' => $validated['delivery_time'],
            'attachments' => $attachments,
        ]);

        return redirect()->route('tasks.show', $project->id)
            ->with('success', 'Proposal updated successfully!');
    }

    public function destroy(Proposal $proposal)
    {
        //
    }
}
