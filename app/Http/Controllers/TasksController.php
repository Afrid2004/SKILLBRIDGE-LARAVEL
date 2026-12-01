<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Tasks;
use Illuminate\Http\Request;

class TasksController extends Controller
{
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

    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        //
    }

    public function show($id)
    {
        $project = Project::with(['client', 'category', 'skills'])
            ->where('status', 'open')
            ->where('is_active', true)
            ->where(function ($query) {
                $query->whereNull('deadline')
                    ->orWhereDate('deadline', '>=', today());
            })
            ->findOrFail($id);

        return view('tasks.show', compact('project'));
    }

    public function edit(Tasks $tasks)
    {
        //
    }

    public function update(Request $request, Tasks $tasks)
    {
        //
    }

    public function destroy(Tasks $tasks)
    {
        //
    }
}
