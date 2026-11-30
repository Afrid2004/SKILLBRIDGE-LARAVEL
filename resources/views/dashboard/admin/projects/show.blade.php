@extends('layouts.backend.dashboard')

@section('content')
    <div class="space-y-6">

        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-semibold text-slate-800">Project Details</h1>
                <p class="mt-1 text-sm text-slate-500">Review this project before approval.</p>
            </div>

            <a href="{{ url()->previous() }}"
                class="inline-flex items-center gap-2 rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium text-slate-600 hover:bg-slate-50">
                <i class="bi bi-arrow-left"></i>
                Back to Projects
            </a>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-5 sm:p-6">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                <div>
                    <h2 class="text-xl font-semibold text-slate-800">{{ $project->title }}</h2>
                    <p class="mt-1 text-sm text-slate-500">
                        Submitted {{ $project->created_at->diffForHumans() }}
                    </p>
                </div>

                <span class="w-fit rounded-full bg-yellow-100 px-3 py-1 text-xs font-medium text-yellow-700">
                    {{ ucfirst($project->status) }}
                </span>
            </div>

            <div class="mt-6 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                <div>
                    <p class="text-sm text-slate-500">Client</p>
                    <p class="mt-1 font-medium text-slate-800">{{ $project->client->name }}</p>
                </div>

                <div>
                    <p class="text-sm text-slate-500">Category</p>
                    <p class="mt-1 font-medium text-slate-800">{{ $project->category->name }}</p>
                </div>

                <div>
                    <p class="text-sm text-slate-500">Budget Type</p>
                    <p class="mt-1 font-medium text-slate-800">{{ ucfirst($project->budget_type) }}</p>
                </div>

                <div>
                    <p class="text-sm text-slate-500">Minimum Budget</p>
                    <p class="mt-1 font-medium text-slate-800">${{ $project->budget_min }}</p>
                </div>

                <div>
                    <p class="text-sm text-slate-500">Maximum Budget</p>
                    <p class="mt-1 font-medium text-slate-800">${{ $project->budget_max }}</p>
                </div>

                <div>
                    <p class="text-sm text-slate-500">Experience Level</p>
                    <p class="mt-1 font-medium text-slate-800">{{ ucfirst($project->experience_level) }}</p>
                </div>

                <div>
                    <p class="text-sm text-slate-500">Deadline</p>
                    <p class="mt-1 font-medium text-slate-800">
                        {{ $project->deadline ? $project->deadline->format('M d, Y') : 'No deadline' }}
                    </p>
                </div>
            </div>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-5 sm:p-6">
            <h3 class="font-semibold text-slate-800">Project Description</h3>
            <p class="mt-3 whitespace-pre-line text-sm leading-7 text-slate-600">{{ $project->description }}</p>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-5 sm:p-6">
            <h3 class="font-semibold text-slate-800">Required Skills</h3>

            <div class="mt-3 flex flex-wrap gap-2">
                @forelse ($project->skills as $skill)
                    @if ($skill->pivot->is_active)
                        <span class="rounded-lg bg-slate-100 px-3 py-2 text-sm text-slate-700">
                            {{ $skill->name }}
                        </span>
                    @endif
                @empty
                    <p class="text-sm text-slate-500">No skills added.</p>
                @endforelse
            </div>
        </div>

        @if ($project->attachments)
            <div class="rounded-xl border border-slate-200 bg-white p-5 sm:p-6">
                <h3 class="font-semibold text-slate-800">Attachments</h3>

                <div class="mt-3 space-y-2">
                    @foreach ($project->attachments as $attachment)
                        <a href="{{ asset('storage/' . $attachment['path']) }}" target="_blank"
                            class="flex items-center gap-2 text-sm text-primary hover:underline">
                            <i class="bi bi-paperclip"></i>
                            {{ $attachment['name'] }}
                        </a>
                    @endforeach
                </div>
            </div>
        @endif

        @if ($project->status === 'pending')
            {
            <div class="flex flex-wrap justify-end gap-3 rounded-xl border border-slate-200 bg-white p-5">
                <form action="{{ route('admin.pending-projects.updateStatus', $project->id) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="status" value="rejected">
                    <button type="submit" onclick="return confirm('Are you sure you want to reject this project?')"
                        class="rounded-lg border border-red-300 px-5 py-2.5 text-sm font-medium text-red-600 hover:bg-red-50">
                        Reject Project
                    </button>
                </form>

                <form action="{{ route('admin.pending-projects.updateStatus', $project->id) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="status" value="open">
                    <button type="submit" onclick="return confirm('Are you sure you want to approve this project?')"
                        class="rounded-lg bg-green-600 px-5 py-2.5 text-sm font-medium text-white hover:bg-green-700">
                        Approve Project
                    </button>
                </form>
            </div>
            }
        @else
            @if ($project->status === 'open')
                <div
                    class="flex flex-col gap-2 rounded-xl border border-green-200 bg-green-50 p-4 text-sm text-green-700 sm:flex-row sm:items-center sm:justify-between">
                    <div class="flex items-center gap-2 font-medium">
                        <i class="bi bi-check-circle-fill"></i>
                        Project Approved Successfully!
                    </div>
                    <p>
                        Approved at {{ $project->updated_at->format('d M Y, h:i A') }}
                    </p>
                </div>
            @elseif ($project->status === 'rejected')
                <div
                    class="flex flex-col gap-2 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700 sm:flex-row sm:items-center sm:justify-between">
                    <div class="flex items-center gap-2 font-medium">
                        <i class="bi bi-x-circle-fill"></i>
                        Project Rejected!
                    </div>
                    <p>
                        Rejected at {{ $project->updated_at->format('d M Y, h:i A') }}
                    </p>
                </div>
            @endif
        @endif


    </div>
@endsection
