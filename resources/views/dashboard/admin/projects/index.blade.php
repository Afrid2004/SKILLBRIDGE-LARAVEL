@extends('layouts.backend.dashboard')

@section('content')
    <div class="space-y-6">
        <div>
            <h1 class="text-2xl font-semibold text-slate-800">All Projects</h1>
            <p class="mt-1 text-sm text-slate-500">Manage and monitor all client projects.</p>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white">
            <div class="flex items-center justify-between border-b border-slate-100 p-5">
                <h2 class="font-semibold text-slate-800">Project List</h2>
                <span class="rounded-full bg-blue-100 px-3 py-1 text-xs font-medium text-blue-700">
                    {{ $projects->count() }} Projects
                </span>
            </div>

            <div class="divide-y divide-slate-100">
                @forelse ($projects as $project)
                    <div class="flex flex-col gap-4 p-5 sm:flex-row sm:items-center sm:justify-between">
                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-2">
                                <h3 class="font-semibold text-slate-800">{{ $project->title }}</h3>

                                @php
                                    $statusColors = [
                                        'pending' => 'bg-yellow-100 text-yellow-700',
                                        'open' => 'bg-green-100 text-green-700',
                                        'in_progress' => 'bg-blue-100 text-blue-700',
                                        'completed' => 'bg-emerald-100 text-emerald-700',
                                        'rejected' => 'bg-red-100 text-red-700',
                                        'closed' => 'bg-slate-100 text-slate-600',
                                    ];
                                @endphp

                                <span
                                    class="rounded-full px-3 py-1 text-xs font-medium {{ $statusColors[$project->status] ?? 'bg-slate-100 text-slate-600' }}">
                                    {{ ucfirst(str_replace('_', ' ', $project->status)) }}
                                </span>
                            </div>

                            <p class="mt-1 text-sm text-slate-500">
                                {{ $project->client->name }} · {{ $project->category->name }}
                            </p>

                            <p class="mt-2 text-sm text-slate-600">
                                Budget: {{ ucfirst($project->budget_type) }} -
                                ${{ $project->budget_min }} - ${{ $project->budget_max }}
                            </p>

                            <p class="mt-1 text-xs text-slate-400">
                                Submitted {{ $project->created_at->diffForHumans() }}
                            </p>
                        </div>

                        <a href="{{ route('admin.projects.show', $project->id) }}"
                            class="inline-flex items-center justify-center gap-2 rounded-lg bg-primary px-4 py-2 text-sm font-medium text-white hover:opacity-90">
                            <i class="bi bi-eye"></i>
                            View Details
                        </a>
                    </div>
                @empty
                    <div class="py-12 text-center">
                        <i class="bi bi-inbox text-4xl text-slate-300"></i>
                        <h3 class="mt-3 font-semibold text-slate-700">No Projects Found</h3>
                        <p class="mt-1 text-sm text-slate-500">There are no projects available yet.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
@endsection
