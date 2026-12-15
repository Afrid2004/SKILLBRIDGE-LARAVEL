@extends('layouts.frontend.app')

@section('title', (isset($proposal) ? 'Edit Proposal' : 'Submit Proposal') . ' - SkillBridge')
@section('meta_description', 'Review the project details and manage your proposal on SkillBridge.')

@section('content')

    <section class="bg-slate-50 py-15">
        <div class="container">

            {{-- Success Message --}}
            @if (session('success'))
                <div
                    class="mb-6 flex items-center gap-3 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
                    <i class="bi bi-check-circle-fill text-lg"></i>
                    <p>{{ session('success') }}</p>
                </div>
            @endif

            {{-- Error Message --}}
            @if (session('error'))
                <div
                    class="mb-6 flex items-center gap-3 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                    <i class="bi bi-exclamation-circle-fill text-lg"></i>
                    <p>{{ session('error') }}</p>
                </div>
            @endif

            {{-- Validation Errors --}}
            @if ($errors->any())
                <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                    <div class="flex items-center gap-2 font-semibold mb-2">
                        <i class="bi bi-exclamation-triangle-fill"></i>
                        Please fix the following errors:
                    </div>

                    <ul class="list-disc pl-5 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Page Heading -->
            <div class="mb-7">
                <a href="{{ route('tasks.show', $project->id) }}"
                    class="inline-flex items-center gap-2 text-sm text-slate-500 hover:text-primary mb-3 cursor-pointer">
                    <i class="bi bi-arrow-left"></i>
                    Back to Project
                </a>

                <h1 class="text-2xl md:text-3xl font-semibold text-slate-900">
                    {{ isset($proposal) ? 'Edit Your Proposal' : 'Submit a Proposal' }}
                </h1>

                <p class="text-sm text-slate-500 mt-2">
                    Review the project details and tell the client why you are the right person for this job.
                </p>
            </div>

            <div class="grid grid-cols-12 gap-7">

                <!-- Main Content -->
                <div class="col-span-12 lg:col-span-8 space-y-6">

                    <!-- Project Details -->
                    <div class="bg-primary-light border border-slate-200 rounded-2xl p-4 md:p-6">

                        <div class="flex items-center justify-between gap-3 mb-4">
                            <h2 class="text-base font-semibold text-slate-900">
                                Project Details
                            </h2>

                            <span class="px-2.5 py-1 rounded-full bg-blue-50 text-primary text-xs font-medium">
                                {{ ucfirst(str_replace('_', ' ', $project->status)) }}
                            </span>
                        </div>

                        <h3 class="text-xl font-semibold text-slate-900">
                            {{ $project->title }}
                        </h3>

                        <div class="flex flex-wrap items-center gap-3 mt-3 text-xs text-slate-500">
                            <span class="flex items-center gap-1">
                                <i class="bi bi-folder"></i>
                                {{ $project->category->name ?? 'Uncategorized' }}
                            </span>

                            <span class="flex items-center gap-1">
                                <i class="bi bi-clock"></i>
                                Posted {{ $project->created_at->diffForHumans() }}
                            </span>

                            @if ($project->deadline)
                                <span class="flex items-center gap-1">
                                    <i class="bi bi-calendar-event"></i>
                                    Deadline: {{ $project->deadline->format('d M Y') }}
                                </span>
                            @endif
                        </div>

                        <!-- Description -->
                        <div class="mt-6">
                            <h3 class="text-sm font-semibold text-slate-900 mb-3">
                                Project Description
                            </h3>

                            <p class="text-sm leading-7 text-slate-600 whitespace-pre-line">{{ $project->description }}</p>
                        </div>

                        <!-- Required Skills -->
                        <div class="mt-6">
                            <h3 class="text-sm font-semibold text-slate-900 mb-3">
                                Required Skills
                            </h3>

                            <div class="flex flex-wrap gap-2">
                                @forelse ($project->skills->where('pivot.is_active', true) as $skill)
                                    <span
                                        class="px-2.5 py-1 rounded-md bg-white border border-slate-200 text-xs text-slate-600">
                                        {{ $skill->name }}
                                    </span>
                                @empty
                                    <p class="text-xs text-slate-400">No skills specified.</p>
                                @endforelse
                            </div>
                        </div>

                        <!-- Project Attachments -->
                        @if ($project->attachments && count($project->attachments))
                            <div class="mt-6">
                                <h3 class="text-sm font-semibold text-slate-900 mb-3">
                                    Project Attachments ({{ count($project->attachments) }})
                                </h3>

                                <div class="space-y-2">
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
                                                <p class="text-[11px] text-slate-400 mt-0.5">View attachment</p>
                                            </div>

                                            <i class="bi bi-download ml-auto text-slate-400"></i>
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        <!-- About Client -->
                        <div class="mt-6 pt-5 border-t border-slate-200">
                            <h3 class="text-sm font-semibold text-slate-900 mb-3">
                                About the Client
                            </h3>

                            <div class="flex items-center gap-3">
                                <div
                                    class="w-10 h-10 rounded-full bg-slate-100 border border-slate-200 flex items-center justify-center">
                                    <i class="bi bi-person text-xl text-slate-400"></i>
                                </div>

                                <div>
                                    <p class="text-sm font-semibold text-slate-800">
                                        {{ $project->client->name ?? 'Unknown Client' }}
                                    </p>
                                    <p class="text-xs text-slate-500 mt-0.5">Client on SkillBridge</p>
                                </div>
                            </div>
                        </div>

                    </div>

                    <!-- Proposal Form -->
                    <div class="bg-primary-light border border-slate-200 rounded-2xl p-4 md:p-6">

                        <div class="mb-6">
                            <h2 class="text-lg font-semibold text-slate-900">
                                Your Proposal
                            </h2>

                            <p class="text-xs text-slate-500 mt-1">
                                Explain how you can complete this project successfully.
                            </p>
                        </div>

                        <form
                            action="{{ isset($proposal) ? route('proposals.update', $proposal->id) : route('proposals.store') }}"
                            method="POST" enctype="multipart/form-data">

                            @csrf

                            @if (isset($proposal))
                                @method('PUT')
                            @else
                                <input type="hidden" name="project_id" value="{{ $project->id }}">
                            @endif

                            <!-- Cover Letter -->
                            <div class="mb-6">
                                <label for="cover_letter" class="block text-sm font-medium text-slate-700 mb-2">
                                    Cover Letter <span class="text-red-500">*</span>
                                </label>

                                <textarea name="cover_letter" id="cover_letter" rows="9"
                                    placeholder="Introduce yourself, explain your understanding of the project, describe your approach, and tell the client why you are a good fit..."
                                    class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-700 placeholder:text-slate-400 focus:border-primary focus:ring-1 focus:ring-primary outline-none">{{ old('cover_letter', $proposal->cover_letter ?? '') }}</textarea>

                                @error('cover_letter')
                                    <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                                @enderror

                                <p class="text-xs text-slate-400 mt-2">
                                    Write a clear and professional proposal for the client.
                                </p>
                            </div>

                            <!-- Bid Amount & Delivery Time -->
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 mb-6">

                                <div>
                                    <label for="bid_amount" class="block text-sm font-medium text-slate-700 mb-2">
                                        Your Bid Amount (BDT) <span class="text-red-500">*</span>
                                    </label>

                                    <div class="relative">
                                        <span
                                            class="absolute left-4 top-1/2 -translate-y-1/2 text-sm text-slate-400">৳</span>

                                        <input type="number" name="bid_amount" id="bid_amount"
                                            value="{{ old('bid_amount', $proposal->bid_amount ?? '') }}" min="1"
                                            step="0.01" placeholder="Enter your amount"
                                            class="w-full rounded-xl border border-slate-200 bg-white pl-9 pr-4 py-3 text-sm text-slate-700 placeholder:text-slate-400 focus:border-primary focus:ring-1 focus:ring-primary outline-none">
                                    </div>

                                    @error('bid_amount')
                                        <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                                    @enderror

                                    <p class="text-xs text-slate-400 mt-2">
                                        Client's Budget: BDT {{ number_format($project->budget_min, 0) }} -
                                        {{ number_format($project->budget_max, 0) }}
                                    </p>
                                </div>

                                <div>
                                    <label for="delivery_time" class="block text-sm font-medium text-slate-700 mb-2">
                                        Delivery Time (Days) <span class="text-red-500">*</span>
                                    </label>

                                    <input type="number" name="delivery_time" id="delivery_time"
                                        value="{{ old('delivery_time', $proposal->delivery_time ?? '') }}" min="1"
                                        placeholder="e.g. 7"
                                        class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-700 placeholder:text-slate-400 focus:border-primary focus:ring-1 focus:ring-primary outline-none">

                                    @error('delivery_time')
                                        <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                                    @enderror

                                    <p class="text-xs text-slate-400 mt-2">How many days will you need?</p>
                                </div>

                            </div>

                            <!-- Existing Attachments -->
                            @if (isset($proposal) && !empty($proposal->attachments))
                                <div class="mb-6">
                                    <label class="block text-sm font-medium text-slate-700 mb-2">
                                        Previously Uploaded Attachments
                                    </label>

                                    <div class="space-y-2">
                                        @foreach ($proposal->attachments as $attachment)
                                            <a href="{{ asset('storage/' . $attachment['path']) }}" target="_blank"
                                                class="flex items-center gap-3 p-3 rounded-xl border border-slate-200 bg-white hover:border-primary/30 cursor-pointer">

                                                <i class="bi bi-file-earmark text-primary text-lg"></i>

                                                <span class="text-xs text-slate-700 truncate">
                                                    {{ $attachment['name'] }}
                                                </span>

                                                <i class="bi bi-download ml-auto text-slate-400"></i>
                                            </a>
                                        @endforeach
                                    </div>
                                </div>
                            @endif

                            <!-- Attachments -->
                            <div class="mb-6">
                                <label for="attachments" class="block text-sm font-medium text-slate-700 mb-2">
                                    {{ isset($proposal) ? 'Add More Attachments' : 'Attachments' }}
                                    <span class="text-slate-400 font-normal">(Optional)</span>
                                </label>

                                <input type="file" name="attachments[]" id="attachments" multiple
                                    accept=".pdf,.doc,.docx,.zip,.jpg,.jpeg,.png"
                                    class="w-full rounded-xl border border-slate-200 bg-white px-3 py-3 text-sm text-slate-600 file:mr-3 file:rounded-lg file:border-0 file:bg-blue-50 file:px-3 file:py-2 file:text-xs file:font-medium file:text-primary">

                                @error('attachments')
                                    <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                                @enderror

                                @error('attachments.*')
                                    <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                                @enderror

                                <p class="text-xs text-slate-400 mt-2">
                                    Upload relevant documents, work samples or supporting files. Maximum 5 MB per file.
                                </p>
                            </div>

                            <!-- Submit -->
                            <div
                                class="pt-5 border-t border-slate-200 flex flex-col sm:flex-row items-center justify-between gap-4">

                                <p class="text-xs text-slate-500">
                                    <i class="bi bi-shield-check text-primary mr-1"></i>
                                    Make sure your proposal details are correct.
                                </p>

                                <button type="submit"
                                    class="w-full sm:w-auto inline-flex items-center justify-center gap-2 bg-primary text-white px-6 py-3 rounded-xl text-sm font-medium hover:opacity-90 transition cursor-pointer">

                                    <i class="bi {{ isset($proposal) ? 'bi-pencil-square' : 'bi-send' }}"></i>

                                    {{ isset($proposal) ? 'Update Proposal' : 'Submit Proposal' }}
                                </button>

                            </div>

                        </form>

                    </div>

                </div>

                <!-- Sidebar -->
                <aside class="col-span-12 lg:col-span-4">

                    <div class="lg:sticky lg:top-5 space-y-5">

                        <!-- Project Budget -->
                        <div class="bg-primary-light border border-slate-200 rounded-2xl p-4">

                            <h2 class="text-sm font-semibold text-slate-900 mb-4">
                                Project Budget
                            </h2>

                            <p class="text-xs text-slate-500">
                                {{ ucfirst($project->budget_type) }} Budget
                            </p>

                            <p class="text-2xl font-semibold text-slate-900 mt-1">
                                BDT {{ number_format($project->budget_min, 0) }}
                                - {{ number_format($project->budget_max, 0) }}
                            </p>

                            <div class="border-t border-slate-200 mt-4 pt-4 space-y-3">

                                <div class="flex justify-between gap-3">
                                    <span class="text-xs text-slate-500">Experience Level</span>
                                    <span class="text-xs font-medium text-slate-700">
                                        {{ ucfirst($project->experience_level) }}
                                    </span>
                                </div>

                                <div class="flex justify-between gap-3">
                                    <span class="text-xs text-slate-500">Category</span>
                                    <span class="text-xs font-medium text-slate-700">
                                        {{ $project->category->name ?? 'N/A' }}
                                    </span>
                                </div>

                                <div class="flex justify-between gap-3">
                                    <span class="text-xs text-slate-500">Deadline</span>
                                    <span class="text-xs font-medium text-slate-700">
                                        {{ $project->deadline ? $project->deadline->format('d M Y') : 'Not specified' }}
                                    </span>
                                </div>

                            </div>

                        </div>

                        <!-- Proposal Tips -->
                        <div class="rounded-2xl bg-blue-50 border border-blue-100 p-4">

                            <div class="flex items-center gap-2 mb-3">
                                <i class="bi bi-lightbulb text-primary"></i>
                                <h3 class="text-sm font-semibold text-slate-800">Proposal Tips</h3>
                            </div>

                            <ul class="space-y-2.5 text-xs leading-5 text-slate-600">
                                <li class="flex gap-2">
                                    <i class="bi bi-check-circle text-primary mt-0.5"></i>
                                    Understand the client's requirements.
                                </li>

                                <li class="flex gap-2">
                                    <i class="bi bi-check-circle text-primary mt-0.5"></i>
                                    Explain your relevant skills and experience.
                                </li>

                                <li class="flex gap-2">
                                    <i class="bi bi-check-circle text-primary mt-0.5"></i>
                                    Provide a realistic bid amount.
                                </li>

                                <li class="flex gap-2">
                                    <i class="bi bi-check-circle text-primary mt-0.5"></i>
                                    Mention a realistic delivery time.
                                </li>
                            </ul>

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
