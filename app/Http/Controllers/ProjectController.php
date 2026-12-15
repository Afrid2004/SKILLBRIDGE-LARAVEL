<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Project;
use App\Models\Skill;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProjectController extends Controller
{
    // Show all projects of logged-in client
    public function index()
    {
        $projects = Project::with(['category', 'skills'])
            ->where('client_id', auth()->id())
            ->latest()
            ->get();

        return view('dashboard.client.my-projects.index', compact('projects'));
    }

    // Show create project page
    public function create()
    {
        $categories = Category::where('is_active', true)->get();

        $skills = Skill::where('is_active', true)->get();

        return view('dashboard.client.my-projects.create', compact(
            'categories',
            'skills'
        ));
    }

    // Store new project
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],

            'category_id' => [
                'required',
                Rule::exists('categories', 'id')->where('is_active', true),
            ],

            'budget_type' => ['required', Rule::in(['fixed', 'hourly'])],
            'budget_min' => ['required', 'numeric', 'min:0'],
            'budget_max' => ['required', 'numeric', 'gte:budget_min'],

            'experience_level' => [
                'required',
                Rule::in(['beginner', 'intermediate', 'expert']),
            ],

            'deadline' => ['nullable', 'date', 'after_or_equal:today'],

            'is_active' => ['required', 'boolean'],

            'skills' => ['required', 'array', 'min:1'],
            'skills.*' => [
                'required',
                'distinct',
                Rule::exists('skills', 'id')->where('is_active', true),
            ],

            'attachments' => ['nullable', 'array'],
            'attachments.*' => [
                'file',
                'mimes:pdf,doc,docx,zip,jpg,jpeg,png',
                'max:5120',
            ],
        ]);

        $attachments = [];

        if ($request->hasFile('attachments')) {
            foreach ($request->file('attachments') as $file) {
                $path = $file->store('projects/attachments', 'public');

                $attachments[] = [
                    'name' => $file->getClientOriginalName(),
                    'path' => $path,
                    'type' => $file->getClientMimeType(),
                    'size' => $file->getSize(),
                ];
            }
        }

        $project = Project::create([
            'client_id' => auth()->id(),
            'category_id' => $validated['category_id'],
            'title' => $validated['title'],
            'description' => $validated['description'],
            'attachments' => $attachments,
            'budget_type' => $validated['budget_type'],
            'budget_min' => $validated['budget_min'],
            'budget_max' => $validated['budget_max'],
            'experience_level' => $validated['experience_level'],
            'deadline' => $validated['deadline'] ?? null,
            'status' => 'pending',
            'is_active' => $validated['is_active'],
        ]);

        $project->skills()->sync($validated['skills']);

        return redirect()
            ->route('dashboard.my-projects.index')
            ->with('success', 'Project posted successfully!');
    }


    // Show project details
    public function show($id)
    {
        $project = Project::findOrFail($id);

        abort_unless((int) $project->client_id === (int) auth()->id(), 403);

        $project->load(['category', 'skills']);

        return view('dashboard.client.my-projects.show', compact('project'));
    }

    // Show edit project page

    // Show edit project page
    public function edit($id)
    {
        $project = Project::findOrFail($id);
        // Check project ownership
        if ($project->client_id != auth()->id()) {
            return redirect()
                ->route('dashboard.my-projects.index')
                ->with('error', 'You are not allowed to edit this project.');
        }
        // Prevent editing assigned or completed projects
        if (in_array($project->status, ['in_progress', 'completed'])) {
            return redirect()
                ->route('dashboard.my-projects.show', $project->id)
                ->with('error', 'This project can no longer be edited.');
        }
        $categories = Category::where('is_active', true)->get();
        $skills = Skill::where('is_active', true)->get();
        $project->load('skills');
        return view('dashboard.client.my-projects.edit', compact(
            'project',
            'categories',
            'skills'
        ));
    }


    // Update project

    // Update project
    public function update(Request $request, $id)
    {
        $project = Project::findOrFail($id);

        // Check project ownership
        if ($project->client_id != auth()->id()) {
            return redirect()
                ->route('dashboard.my-projects.index')
                ->with('error', 'You are not allowed to update this project.');
        }

        // Prevent updating assigned or completed projects
        if (in_array($project->status, ['in_progress', 'completed'])) {
            return redirect()
                ->route('dashboard.my-projects.show', $project->id)
                ->with('error', 'This project can no longer be edited.');
        }

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],

            'category_id' => [
                'required',
                Rule::exists('categories', 'id')->where('is_active', true),
            ],

            'budget_type' => ['required', Rule::in(['fixed', 'hourly'])],
            'budget_min' => ['required', 'numeric', 'min:0'],
            'budget_max' => ['required', 'numeric', 'gte:budget_min'],

            'experience_level' => [
                'required',
                Rule::in(['beginner', 'intermediate', 'expert']),
            ],

            'deadline' => ['nullable', 'date', 'after_or_equal:today'],

            'is_active' => ['required', 'boolean'],

            'skills' => ['required', 'array', 'min:1'],
            'skills.*' => [
                'required',
                'distinct',
                Rule::exists('skills', 'id')->where('is_active', true),
            ],

            'attachments' => ['nullable', 'array'],
            'attachments.*' => [
                'file',
                'mimes:pdf,doc,docx,zip,jpg,jpeg,png',
                'max:5120',
            ],
        ]);

        // Keep existing attachments
        $attachments = $project->attachments ?? [];

        // Upload new attachments
        if ($request->hasFile('attachments')) {
            foreach ($request->file('attachments') as $file) {
                $path = $file->store('projects/attachments', 'public');

                $attachments[] = [
                    'name' => $file->getClientOriginalName(),
                    'path' => $path,
                    'type' => $file->getClientMimeType(),
                    'size' => $file->getSize(),
                ];
            }
        }

        // Update project information
        $project->update([
            'category_id' => $validated['category_id'],
            'title' => $validated['title'],
            'description' => $validated['description'],
            'attachments' => $attachments,
            'budget_type' => $validated['budget_type'],
            'budget_min' => $validated['budget_min'],
            'budget_max' => $validated['budget_max'],
            'experience_level' => $validated['experience_level'],
            'deadline' => $validated['deadline'] ?? null,
            'status' => 'pending',
            'is_active' => $validated['is_active'],
        ]);

        // Update project skills
        $project->skills()->sync($validated['skills']);

        return redirect()
            ->route('dashboard.my-projects.index')
            ->with('success', 'Project updated successfully!');
    }
}
