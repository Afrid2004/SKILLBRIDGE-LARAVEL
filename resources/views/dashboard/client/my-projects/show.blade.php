@extends('layouts.backend.dashboard')

@section('content')
    <div class="space-y-6">

        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-semibold text-slate-800">Project Details</h1>
                <p class="mt-1 text-sm text-slate-500">View your project information.</p>
            </div>

            <div class="flex items-center gap-2">
                <a href="{{ route('dashboard.my-projects.index') }}"
                    class="inline-flex items-center gap-2 rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium text-slate-600 hover:bg-slate-50">
                    <i class="bi bi-arrow-left"></i>
                    Back
                </a>

                @if (!in_array($project->status, ['in_progress', 'completed']))
                    <a href="{{ route('dashboard.my-projects.edit', $project) }}"
                        class="inline-flex items-center gap-2 rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">
                        <i class="bi bi-pencil"></i>
                        Edit Project
                    </a>
                @else
                    <button type="button" disabled title="This project cannot be edited"
                        class="inline-flex cursor-not-allowed items-center gap-2 rounded-lg bg-slate-200 px-4 py-2 text-sm font-medium text-slate-500">
                        <i class="bi bi-pencil"></i>
                        Edit Project
                    </button>
                @endif
            </div>

            @if (session('error'))
                <div class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                    {{ session('error') }}
                </div>
            @endif
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-5 sm:p-6">

            <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                <div>
                    <h2 class="text-xl font-semibold text-slate-800">
                        {{ $project->title }}
                    </h2>

                    <p class="mt-1 text-sm text-slate-500">
                        Posted {{ $project->created_at->diffForHumans() }}
                    </p>
                </div>

                <div class="flex flex-wrap gap-2">
                    <span
                        class="rounded-full px-3 py-1 text-xs font-medium
                        {{ $project->is_active ? 'bg-green-100 text-green-700' : 'bg-slate-100 text-slate-600' }}">
                        {{ $project->is_active ? 'Active' : 'Inactive' }}
                    </span>

                    <span class="rounded-full bg-blue-100 px-3 py-1 text-xs font-medium capitalize text-blue-700">
                        {{ str_replace('_', ' ', $project->status) }}
                    </span>
                </div>
            </div>

            <div class="my-6 border-t border-slate-100"></div>

            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">

                <div>
                    <p class="text-sm text-slate-500">Category</p>
                    <p class="mt-1 font-medium text-slate-800">
                        {{ $project->category->name ?? 'N/A' }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-slate-500">Budget Type</p>
                    <p class="mt-1 font-medium capitalize text-slate-800">
                        {{ $project->budget_type }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-slate-500">Budget</p>
                    <p class="mt-1 font-medium text-slate-800">
                        {{ number_format((float) $project->budget_min, 2) }}
                        -
                        {{ number_format((float) $project->budget_max, 2) }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-slate-500">Experience Level</p>
                    <p class="mt-1 font-medium capitalize text-slate-800">
                        {{ $project->experience_level }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-slate-500">Deadline</p>
                    <p class="mt-1 font-medium text-slate-800">
                        {{ $project->deadline ? $project->deadline->format('M d, Y') : 'No deadline' }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-slate-500">Posted Date</p>
                    <p class="mt-1 font-medium text-slate-800">
                        {{ $project->created_at->format('M d, Y') }}
                    </p>
                </div>

            </div>

            <div class="my-6 border-t border-slate-100"></div>

            <div>
                <h3 class="font-semibold text-slate-800">Project Description</h3>

                <p class="mt-3 whitespace-pre-line text-sm leading-7 text-slate-600">{{ $project->description }}</p>
            </div>

            <div class="my-6 border-t border-slate-100"></div>

            <div>
                <h3 class="font-semibold text-slate-800">Required Skills</h3>

                <div class="mt-3 flex flex-wrap gap-2">
                    @forelse ($project->skills as $skill)
                        @if ($skill->pivot->is_active)
                            <span class="rounded-full bg-slate-100 px-3 py-1.5 text-sm text-slate-700">
                                {{ $skill->name }}
                            </span>
                        @endif
                    @empty
                        <p class="text-sm text-slate-500">No skills added.</p>
                    @endforelse
                </div>
            </div>

            @if ($project->attachments && count($project->attachments))
                <div class="my-6 border-t border-slate-100"></div>

                <div>
                    <h3 class="font-semibold text-slate-800">Attachments</h3>

                    <div class="mt-3 space-y-2">
                        @foreach ($project->attachments as $attachment)
                            <a href="{{ asset('storage/' . $attachment['path']) }}" target="_blank"
                                class="flex items-center gap-3 rounded-lg border border-slate-200 p-3 text-sm text-blue-600 hover:bg-slate-50">
                                <i class="bi bi-paperclip text-lg"></i>
                                {{ $attachment['name'] }}
                                <i class="bi bi-box-arrow-up-right ml-auto"></i>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif

        </div>

    </div>
@endsection
