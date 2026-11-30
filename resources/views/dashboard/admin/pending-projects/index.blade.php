@extends('layouts.backend.dashboard')

@section('content')
    <div class="space-y-6">
        <div>
            <h1 class="text-2xl font-semibold text-slate-800">Pending Projects</h1>
            <p class="mt-1 text-sm text-slate-500">Review and approve client project requests.</p>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white">
            <div class="flex items-center justify-between border-b border-slate-100 p-5">
                <h2 class="font-semibold text-slate-800">Project Requests</h2>
                <span class="rounded-full bg-yellow-100 px-3 py-1 text-xs font-medium text-yellow-700">
                    {{ $projects->count() }} Pending
                </span>
            </div>

            <div class="divide-y divide-slate-100">
                @forelse ($projects as $project)
                    <div class="flex flex-col gap-4 p-5 sm:flex-row sm:items-center sm:justify-between">
                        <div class="min-w-0">
                            <h3 class="font-semibold text-slate-800">{{ $project->title }}</h3>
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
                        <h3 class="mt-3 font-semibold text-slate-700">No Pending Projects</h3>
                        <p class="mt-1 text-sm text-slate-500">There are no projects waiting for approval.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
@endsection
