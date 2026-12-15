@extends('layouts.frontend.app')

@section('title', $project->title . ' - SkillBridge')
@section('meta_description', Str::limit($project->description, 160))

@section('content')

    <section class="bg-slate-50 py-15">
        <div class="container">

            {{-- Success Message --}}
            @if (session('success'))
                <div
                    class="mb-6 flex items-center gap-3 rounded-xl border border-green-200 bg-green-50 px-4 py-4 text-sm text-green-700">
                    <i class="bi bi-check-circle-fill text-lg"></i>
                    <p>{{ session('success') }}</p>
                </div>
            @endif

            {{-- Error Message --}}
            @if (session('error'))
                <div
                    class="mb-6 flex items-center gap-3 rounded-xl border border-red-200 bg-red-50 px-4 py-4 text-sm text-red-700">
                    <i class="bi bi-exclamation-circle-fill text-lg"></i>
                    <p>{{ session('error') }}</p>
                </div>
            @endif

            {{-- Validation Errors --}}
            @if ($errors->any())
                <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-4 text-sm text-red-700">
                    <p class="font-semibold mb-2">
                        <i class="bi bi-exclamation-triangle-fill mr-1"></i>
                        Please fix the following errors:
                    </p>

                    <ul class="list-disc pl-5 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="grid grid-cols-12 gap-7">

                <!-- Main Content -->
                <div class="col-span-12 lg:col-span-8">

                    <div class="bg-primary-light border border-slate-200 rounded-2xl p-4 md:p-6">

                        <!-- Breadcrumb -->
                        <div class="flex flex-wrap items-center gap-1.5 text-xs text-slate-500 mb-3">
                            <a href="{{ url('/') }}" class="hover:text-primary">Home</a>
                            <span>/</span>
                            <a href="{{ route('tasks.index') }}" class="hover:text-primary">Browse Tasks</a>
                            <span>/</span>
                            <span class="text-slate-700">{{ $project->category->name ?? 'Project' }}</span>
                        </div>

                        <!-- Title -->
                        <h1 class="text-2xl md:text-3xl font-semibold text-slate-900">
                            {{ $project->title }}
                        </h1>

                        <!-- Meta -->
                        <div class="flex flex-wrap items-center gap-3 mt-3 text-xs text-slate-500">

                            <span class="px-2 py-1 rounded-full bg-blue-50 text-primary font-medium">
                                {{ ucfirst(str_replace('_', ' ', $project->status)) }}
                            </span>

                            <span class="flex items-center gap-1">
                                <i class="bi bi-clock"></i>
                                Posted {{ $project->created_at->diffForHumans() }}
                            </span>

                            @if ($project->deadline)
                                <span>•</span>
                                <span>
                                    @if ($project->deadline->isToday())
                                        Ends today
                                    @else
                                        {{ $project->deadline->diffForHumans() }}
                                    @endif
                                </span>
                            @endif

                        </div>

                        <!-- Description -->
                        <div class="mt-6">
                            <h2 class="text-sm font-semibold text-slate-900 mb-3">
                                Project Description
                            </h2>

                            <p class="text-sm leading-7 text-slate-600 whitespace-pre-line">
                                {{ $project->description }}
                            </p>
                        </div>

                        <!-- Skills -->
                        <div class="mt-6">
                            <h2 class="text-sm font-semibold text-slate-900 mb-3">
                                Required Skills
                            </h2>

                            <div class="flex flex-wrap gap-2">
                                @forelse ($project->skills->where('pivot.is_active', true) as $skill)
                                    <span
                                        class="px-2.5 py-1 rounded-md bg-slate-50 border border-slate-200 text-xs text-slate-600">
                                        {{ $skill->name }}
                                    </span>
                                @empty
                                    <p class="text-xs text-slate-400">No skills specified.</p>
                                @endforelse
                            </div>
                        </div>

                        <!-- Attachments -->
                        @if ($project->attachments && count($project->attachments))
                            <div class="mt-6">

                                <h2 class="text-sm font-semibold text-slate-900 mb-3">
                                    Attachments ({{ count($project->attachments) }})
                                </h2>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">

                                    @foreach ($project->attachments as $attachment)
                                        <a href="{{ asset('storage/' . $attachment['path']) }}" target="_blank"
                                            class="flex items-center gap-3 p-3 rounded-xl border border-slate-200 bg-white hover:border-primary/30 cursor-pointer">

                                            <div
                                                class="w-9 h-9 shrink-0 rounded-lg bg-blue-50 text-primary flex items-center justify-center">
                                                <i class="bi bi-file-earmark"></i>
                                            </div>

                                            <div class="min-w-0">
                                                <p class="text-xs font-medium text-slate-700 truncate">
                                                    {{ $attachment['name'] }}
                                                </p>

                                                <p class="text-[11px] text-slate-400 mt-0.5">
                                                    View attachment
                                                </p>
                                            </div>

                                        </a>
                                    @endforeach

                                </div>
                            </div>
                        @endif

                        <!-- About Client -->
                        <div class="mt-6">

                            <h2 class="text-sm font-semibold text-slate-900 mb-3">
                                About the Client
                            </h2>

                            <div class="border border-slate-200 rounded-xl p-3 bg-white flex items-center gap-3">

                                <div
                                    class="w-10 h-10 shrink-0 rounded-full overflow-hidden bg-slate-100 border border-slate-200 flex items-center justify-center">
                                    <i class="bi bi-person text-xl text-slate-400"></i>
                                </div>

                                <div class="min-w-0">
                                    <h3 class="text-sm font-semibold text-slate-800">
                                        {{ $project->client->name ?? 'Unknown Client' }}
                                    </h3>

                                    <p class="text-[11px] text-slate-500 mt-0.5">
                                        Client on SkillBridge
                                    </p>
                                </div>

                            </div>

                        </div>

                    </div>

                </div>

                <!-- Sidebar -->
                <aside class="col-span-12 lg:col-span-4">

                    <div class="lg:sticky lg:top-5 space-y-5">

                        <!-- Budget & Project Actions -->
                        <div class="bg-primary-light border border-slate-200 rounded-2xl p-4">

                            <p class="text-[11px] text-slate-500">
                                Budget ({{ ucfirst($project->budget_type) }})
                            </p>

                            <p class="text-2xl md:text-3xl font-semibold text-slate-900 mt-1">
                                BDT {{ number_format($project->budget_min, 0) }}
                                - {{ number_format($project->budget_max, 0) }}
                            </p>

                            <p class="text-[11px] text-slate-500 mt-2">
                                {{ ucfirst($project->experience_level) }} Level
                            </p>

                            @auth
                                @if (auth()->user()->hasRole('client') && auth()->id() == $project->client_id)
                                    <a href="{{ route('dashboard.my-projects.edit', $project->id) }}"
                                        class="block w-full text-center bg-primary text-white py-3 rounded-xl font-medium mt-3 hover:opacity-90 transition cursor-pointer">
                                        <i class="bi bi-pencil-square mr-1"></i>
                                        Manage Project
                                    </a>
                                @elseif (auth()->user()->hasRole('freelancer'))
                                    @if ($project->deadline && $project->deadline->lt(today()))
                                        <div
                                            class="mt-3 text-center bg-red-50 border border-red-200 text-red-600 py-3 px-4 rounded-xl text-sm font-medium">
                                            <i class="bi bi-clock-history mr-1"></i>
                                            Application Deadline Passed
                                        </div>
                                    @elseif ($proposal)
                                        <a href="{{ route('proposals.edit', $proposal->id) }}"
                                            class="block w-full text-center bg-primary text-white py-3 rounded-xl font-medium mt-3 hover:opacity-90 transition cursor-pointer">
                                            <i class="bi bi-pencil-square mr-1"></i>
                                            Edit Proposal
                                        </a>
                                    @else
                                        <a href="{{ route('tasks.submit-proposal', $project->id) }}"
                                            class="block w-full text-center bg-primary text-white py-3 rounded-xl font-medium mt-3 hover:opacity-90 transition cursor-pointer">
                                            <i class="bi bi-send mr-1"></i>
                                            Submit a Proposal
                                        </a>
                                    @endif
                                @endif
                            @else
                                <a href="{{ route('login') }}"
                                    class="block w-full text-center bg-primary text-white py-3 rounded-xl font-medium mt-3 hover:opacity-90 transition cursor-pointer">
                                    <i class="bi bi-box-arrow-in-right mr-1"></i>
                                    Login to Apply
                                </a>

                            @endauth

                            @if ($project->deadline)
                                <p class="text-xs text-slate-500 mt-3">
                                    <i class="bi bi-calendar-event mr-1"></i>
                                    Deadline: {{ $project->deadline->format('d M Y') }}
                                </p>
                            @endif

                        </div>

                        <!-- Project Facts -->
                        <div class="bg-primary-light border border-slate-200 rounded-2xl p-4">

                            <h2 class="text-sm font-semibold text-slate-900 mb-4">
                                Project Facts
                            </h2>

                            <div class="divide-y divide-slate-200">

                                <div class="flex items-center justify-between gap-4 py-3 first:pt-0">
                                    <span class="text-xs text-slate-500">Category</span>
                                    <span class="text-xs text-slate-700 font-medium text-right">
                                        {{ $project->category->name ?? 'N/A' }}
                                    </span>
                                </div>

                                <div class="flex items-center justify-between gap-4 py-3">
                                    <span class="text-xs text-slate-500">Budget Type</span>
                                    <span class="text-xs text-slate-700 font-medium">
                                        {{ ucfirst($project->budget_type) }}
                                    </span>
                                </div>

                                <div class="flex items-center justify-between gap-4 py-3">
                                    <span class="text-xs text-slate-500">Experience</span>
                                    <span class="text-xs text-slate-700 font-medium">
                                        {{ ucfirst($project->experience_level) }}
                                    </span>
                                </div>

                                <div class="flex items-center justify-between gap-4 py-3">
                                    <span class="text-xs text-slate-500">Deadline</span>
                                    <span class="text-xs text-slate-700 font-medium text-right">
                                        {{ $project->deadline ? $project->deadline->format('d M Y') : 'Not specified' }}
                                    </span>
                                </div>

                                <div class="flex items-center justify-between gap-4 pt-3">
                                    <span class="text-xs text-slate-500">Posted</span>
                                    <span class="text-xs text-slate-700 font-medium">
                                        {{ $project->created_at->format('d M Y') }}
                                    </span>
                                </div>

                            </div>

                        </div>

                        <!-- Safety Tip -->
                        <div class="rounded-2xl bg-amber-100 border border-amber-200 p-4">

                            <div class="flex items-start gap-2.5">
                                <i class="bi bi-shield-check text-amber-700 text-sm mt-0.5 shrink-0"></i>

                                <p class="text-[11px] leading-5 text-amber-900">
                                    <span class="font-semibold">Safety tip:</span>
                                    Always communicate and complete transactions through SkillBridge.
                                </p>
                            </div>

                        </div>

                    </div>

                </aside>

            </div>

        </div>
    </section>

@endsection
