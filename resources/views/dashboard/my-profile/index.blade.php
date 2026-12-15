@extends('layouts.backend.dashboard')

@section('content')
    <div class="space-y-6">

        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h1 class="text-2xl font-semibold text-slate-800">My Profile</h1>
                <p class="text-sm text-slate-500 mt-1">Manage your professional profile information.</p>
            </div>
            @if ($profile)
                <a href="{{ route('dashboard.my-profile.edit', $profile->id) }}"
                    class="inline-flex items-center justify-center gap-2 bg-primary text-white px-5 py-2.5 rounded-xl text-sm font-medium hover:opacity-90 duration-150">
                    <i class="bi bi-pencil-square"></i>
                    Edit Profile
                </a>
            @endif
        </div>

        <div class="bg-white border border-slate-200 rounded-2xl p-5 sm:p-6">
            <div class="flex flex-col sm:flex-row sm:items-center gap-4">

                <div
                    class="w-20 h-20 rounded-full bg-primary text-white flex items-center justify-center text-2xl font-semibold">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>

                <div>
                    <h2 class="text-xl font-semibold text-slate-800">
                        {{ auth()->user()->name }}
                    </h2>

                    <p class="text-sm text-slate-500 mt-1">
                        {{ $profile?->professional_title ?? 'Add your professional title' }}
                    </p>

                    <span
                        class="inline-flex items-center gap-1 text-xs font-medium mt-2 px-3 py-1 rounded-full {{ $profile?->is_active ? 'bg-green-50 text-green-600' : 'bg-slate-100 text-slate-500' }}">
                        <i class="bi bi-circle-fill text-[7px]"></i>
                        {{ $profile ? ($profile->is_active ? 'Active' : 'Inactive') : 'Not Created' }}
                    </span>
                </div>

            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

            <div class="bg-white border border-slate-200 rounded-2xl p-5 sm:p-6">
                <h3 class="text-lg font-semibold text-slate-800 mb-5">
                    <i class="bi bi-person-circle text-primary mr-2"></i>
                    Account Information
                </h3>

                <div class="space-y-4">
                    <div>
                        <p class="text-xs text-slate-500 mb-1">Full Name</p>
                        <p class="text-sm font-medium text-slate-800">
                            {{ auth()->user()->name }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-slate-500 mb-1">Email Address</p>
                        <p class="text-sm font-medium text-slate-800">
                            {{ auth()->user()->email }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-slate-500 mb-1">Location</p>
                        <p class="text-sm font-medium text-slate-800">
                            {{ $profile?->location ?? 'Not added yet' }}
                        </p>
                    </div>
                </div>
            </div>

            <div class="bg-white border border-slate-200 rounded-2xl p-5 sm:p-6">
                <h3 class="text-lg font-semibold text-slate-800 mb-5">
                    <i class="bi bi-briefcase text-primary mr-2"></i>
                    Professional Information
                </h3>

                <div class="space-y-4">
                    <div>
                        <p class="text-xs text-slate-500 mb-1">Professional Title</p>
                        <p class="text-sm font-medium text-slate-800">
                            {{ $profile?->professional_title ?? 'Not added yet' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-slate-500 mb-1">Experience Level</p>
                        <p class="text-sm font-medium text-slate-800">
                            {{ $profile?->experience_level ? ucfirst($profile->experience_level) : 'Not added yet' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-slate-500 mb-1">Hourly Rate</p>
                        <p class="text-sm font-medium text-slate-800">
                            {{ $profile?->hourly_rate ? 'BDT ' . number_format($profile->hourly_rate, 2) : 'Not added yet' }}
                        </p>
                    </div>
                </div>
            </div>

            <div class="bg-white border border-slate-200 rounded-2xl p-5 sm:p-6 lg:col-span-2">
                <h3 class="text-lg font-semibold text-slate-800 mb-4">
                    <i class="bi bi-person-lines-fill text-primary mr-2"></i>
                    About Me
                </h3>

                <p class="text-sm text-slate-600 leading-7 whitespace-pre-line">
                    {{ $profile?->about ?? 'Write something about yourself and your professional experience.' }}
                </p>
            </div>

            <div class="bg-white border border-slate-200 rounded-2xl p-5 sm:p-6 lg:col-span-2">
                <h3 class="text-lg font-semibold text-slate-800 mb-4">
                    <i class="bi bi-tools text-primary mr-2"></i>
                    Skills
                </h3>

                <div class="flex flex-wrap gap-2">
                    @forelse ($profile?->skills ?? [] as $skill)
                        <span class="px-3 py-1.5 bg-primary/10 text-primary text-sm font-medium rounded-lg">
                            {{ $skill->name }}
                        </span>
                    @empty
                        <p class="text-sm text-slate-500">No skills added yet.</p>
                    @endforelse
                </div>
            </div>

            <div class="bg-white border border-slate-200 rounded-2xl p-5 sm:p-6 lg:col-span-2">
                <h3 class="text-lg font-semibold text-slate-800 mb-5">
                    <i class="bi bi-link-45deg text-primary mr-2"></i>
                    Social Links
                </h3>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                    <div>
                        <div>
                            <p class="text-xs text-slate-500 mb-1">Website</p>
                            <p class="text-sm font-medium text-slate-800 break-all">
                                {{ $profile?->website ?? 'Not added yet' }}
                            </p>
                        </div>
                    </div>

                    <div>
                        <p class="text-xs text-slate-500 mb-1">GitHub</p>
                        <p class="text-sm font-medium text-slate-800 break-all">
                            {{ $profile?->github ?? 'Not added yet' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-slate-500 mb-1">LinkedIn</p>
                        <p class="text-sm font-medium text-slate-800 break-all">
                            {{ $profile?->linkedin ?? 'Not added yet' }}
                        </p>
                    </div>
                </div>
            </div>

        </div>

    </div>
@endsection
