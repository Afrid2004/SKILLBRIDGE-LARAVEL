@extends('layouts.backend.dashboard')

@section('title', 'My Projects')
@section('page-title', 'My Projects')

@section('content')
    <div class="space-y-6">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-xl font-semibold text-slate-800">My Projects</h1>
                <p class="mt-1 text-sm text-slate-500">Manage your posted projects and track their progress.</p>
            </div>
            <a href="{{ route('dashboard.my-projects.create') }}"
                class="inline-flex items-center justify-center gap-2 rounded-lg bg-primary px-4 py-2.5 text-sm font-medium text-white transition hover:bg-blue-700">
                <i class="bi bi-plus-lg"></i> Post a Project
            </a>
        </div>

        <div class="grid grid-cols-2 gap-3 lg:grid-cols-4">
            <div class="rounded-xl border border-slate-200 bg-white p-4">
                <p class="text-sm text-slate-500">Total Projects</p>
                <h3 class="mt-2 text-2xl font-semibold text-slate-800">{{ $projects->count() }}</h3>
            </div>
            <div class="rounded-xl border border-slate-200 bg-white p-4">
                <p class="text-sm text-slate-500">Active Projects</p>
                <h3 class="mt-2 text-2xl font-semibold text-green-600">
                    {{ $projects->where('is_active', true)->where('status', 'open')->count() }}</h3>
            </div>
            <div class="rounded-xl border border-slate-200 bg-white p-4">
                <p class="text-sm text-slate-500">Pending Review</p>
                <h3 class="mt-2 text-2xl font-semibold text-amber-600">{{ $projects->where('status', 'pending')->count() }}
                </h3>
            </div>
            <div class="rounded-xl border border-slate-200 bg-white p-4">
                <p class="text-sm text-slate-500">Completed</p>
                <h3 class="mt-2 text-2xl font-semibold text-slate-800">
                    {{ $projects->where('status', 'completed')->count() }}</h3>
            </div>
        </div>

        <div class="overflow-hidden rounded-xl border border-slate-200 bg-white">
            <div class="flex flex-col gap-3 border-b border-slate-200 p-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="font-semibold text-slate-800">All Projects</h2>
                    <p class="mt-1 text-xs text-slate-500">Your recently posted projects.</p>
                </div>
                <div class="flex flex-col gap-2 sm:flex-row">
                    <div class="relative">
                        <i class="bi bi-search absolute left-3 top-1/2 -translate-y-1/2 text-slate-400"></i>
                        <input type="text" placeholder="Search projects..."
                            class="w-full rounded-lg border border-slate-200 py-2 pl-9 pr-3 text-sm outline-none focus:border-primary sm:w-56">
                    </div>
                    <select
                        class="rounded-lg border border-slate-200 px-3 py-2 text-sm text-slate-600 outline-none focus:border-primary">
                        <option value="">All Status</option>
                        <option value="open">Open</option>
                        <option value="pending">Pending</option>
                        <option value="in_progress">In Progress</option>
                        <option value="completed">Completed</option>
                        <option value="rejected">Rejected</option>
                        <option value="closed">Closed</option>
                    </select>
                </div>
            </div>

            <div class="divide-y divide-slate-100">
                @forelse ($projects as $project)
                    <div class="p-4 transition hover:bg-slate-50">
                        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                            <div class="min-w-0 flex-1">
                                <div class="mb-2 flex flex-wrap items-center gap-2">
                                    <span
                                        class="rounded-md px-2 py-1 text-xs font-medium {{ $project->status === 'open' ? 'bg-green-50 text-green-700' : ($project->status === 'pending' ? 'bg-amber-50 text-amber-700' : ($project->status === 'in_progress' ? 'bg-blue-50 text-blue-700' : ($project->status === 'completed' ? 'bg-purple-50 text-purple-700' : 'bg-slate-100 text-slate-600'))) }}">{{ ucfirst(str_replace('_', ' ', $project->status)) }}</span>
                                    <span class="text-xs text-slate-400">Posted
                                        {{ $project->created_at->diffForHumans() }}</span>
                                </div>
                                <h3 class="font-medium text-slate-800">{{ $project->title }}</h3>
                                <p class="mt-1 line-clamp-2 text-sm leading-6 text-slate-500">{{ $project->description }}
                                </p>
                                <div class="mt-3 flex flex-wrap gap-x-4 gap-y-2 text-xs text-slate-500">
                                    <span><i class="bi bi-tag mr-1"></i> {{ $project->category->name }}</span>
                                    <span><i class="bi bi-calendar3 mr-1"></i>
                                        {{ $project->deadline ? $project->deadline->format('M d, Y') : 'No deadline' }}</span>
                                    <span><i class="bi bi-currency-dollar mr-1"></i>
                                        {{ ucfirst($project->budget_type) }}</span>
                                </div>
                            </div>
                            <div class="flex items-center justify-between gap-4 sm:justify-end">
                                <div>
                                    <p class="text-xs text-slate-400">Budget</p>
                                    <p class="mt-1 font-semibold text-slate-800">
                                        BDT {{ number_format((float) $project->budget_min, 2) }} -
                                        BDT {{ number_format((float) $project->budget_max, 2) }}</p>
                                </div>
                                <a href="{{ route('dashboard.my-projects.show', $project) }}"
                                    class="flex h-9 w-9 items-center justify-center rounded-lg border border-slate-200 text-slate-500 transition hover:bg-slate-100"
                                    title="View project">
                                    <i class="bi bi-eye"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="flex flex-col items-center justify-center px-4 py-16 text-center">
                        <div
                            class="flex h-14 w-14 items-center justify-center rounded-full bg-slate-100 text-2xl text-slate-400">
                            <i class="bi bi-briefcase"></i>
                        </div>
                        <h3 class="mt-4 font-semibold text-slate-800">No Projects Found</h3>
                        <p class="mt-1 max-w-sm text-sm text-slate-500">You haven't posted any projects yet. Create your
                            first project to start finding the right freelancers.</p>
                        <a href="{{ route('dashboard.my-projects.create') }}"
                            class="mt-5 inline-flex items-center gap-2 rounded-lg bg-primary px-4 py-2.5 text-sm font-medium text-white transition hover:bg-blue-700">
                            <i class="bi bi-plus-lg"></i> Post a Project
                        </a>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
@endsection
