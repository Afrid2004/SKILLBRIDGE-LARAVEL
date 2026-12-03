@extends('layouts.backend.dashboard')

@section('content')
    <div class="space-y-6">

        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h1 class="text-2xl font-semibold text-slate-800">Edit Profile</h1>
                <p class="text-sm text-slate-500 mt-1">Update your professional profile information.</p>
            </div>

            <a href="{{ route('dashboard.my-profile') }}"
                class="inline-flex items-center justify-center gap-2 border border-slate-300 text-slate-600 px-5 py-2.5 rounded-xl text-sm font-medium hover:bg-slate-50 duration-150">
                <i class="bi bi-arrow-left"></i>
                Back to Profile
            </a>
        </div>

        <form action="{{ route('dashboard.my-profile.update', $profile->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="bg-white border border-slate-200 rounded-2xl p-5 sm:p-6 space-y-6">

                <div>
                    <h3 class="text-lg font-semibold text-slate-800 mb-5">
                        <i class="bi bi-person-circle text-primary mr-2"></i>
                        Account Information
                    </h3>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">

                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">Full Name</label>
                            <input type="text" value="{{ auth()->user()->name }}" disabled
                                class="w-full border border-slate-200 bg-slate-50 rounded-xl px-4 py-3 text-sm text-slate-500">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">Email Address</label>
                            <input type="email" value="{{ auth()->user()->email }}" disabled
                                class="w-full border border-slate-200 bg-slate-50 rounded-xl px-4 py-3 text-sm text-slate-500">
                        </div>

                    </div>
                </div>

                <div class="border-t border-slate-100 pt-6">
                    <h3 class="text-lg font-semibold text-slate-800 mb-5">
                        <i class="bi bi-briefcase text-primary mr-2"></i>
                        Professional Information
                    </h3>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">

                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">Professional Title</label>
                            <input type="text" name="professional_title"
                                value="{{ old('professional_title', $profile->professional_title) }}"
                                placeholder="e.g. Full Stack Web Developer"
                                class="w-full border border-slate-300 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-primary">
                            @error('professional_title')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">Experience Level</label>
                            <select name="experience_level"
                                class="w-full border border-slate-300 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-primary">
                                <option value="">Select Experience Level</option>
                                <option value="beginner"
                                    {{ old('experience_level', $profile->experience_level) == 'beginner' ? 'selected' : '' }}>
                                    Beginner</option>
                                <option value="intermediate"
                                    {{ old('experience_level', $profile->experience_level) == 'intermediate' ? 'selected' : '' }}>
                                    Intermediate</option>
                                <option value="expert"
                                    {{ old('experience_level', $profile->experience_level) == 'expert' ? 'selected' : '' }}>
                                    Expert</option>
                            </select>
                            @error('experience_level')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">Hourly Rate (BDT)</label>
                            <input type="number" name="hourly_rate" step="0.01" min="0"
                                value="{{ old('hourly_rate', $profile->hourly_rate) }}" placeholder="e.g. 500"
                                class="w-full border border-slate-300 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-primary">
                            @error('hourly_rate')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">Location</label>
                            <input type="text" name="location" value="{{ old('location', $profile->location) }}"
                                placeholder="e.g. Dhaka, Bangladesh"
                                class="w-full border border-slate-300 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-primary">
                            @error('location')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="sm:col-span-2">
                            <label class="block text-sm font-medium text-slate-700 mb-2">About Me</label>
                            <textarea name="about" rows="5" placeholder="Write something about yourself and your professional experience..."
                                class="w-full border border-slate-300 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-primary">{{ old('about', $profile->about) }}</textarea>
                            @error('about')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                    </div>
                </div>

                <div class="border-t border-slate-100 pt-6">
                    <h3 class="text-lg font-semibold text-slate-800 mb-5">
                        <i class="bi bi-tools text-primary mr-2"></i>
                        Skills
                    </h3>

                    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-3">
                        @foreach ($skills as $skill)
                            <label
                                class="flex items-center gap-2 border border-slate-200 rounded-xl p-3 cursor-pointer hover:bg-slate-50">
                                <input type="checkbox" name="skills[]" value="{{ $skill->id }}"
                                    {{ in_array($skill->id, old('skills', $profile->skills->pluck('id')->toArray())) ? 'checked' : '' }}
                                    class="rounded border-slate-300 text-primary focus:ring-primary">
                                <span class="text-sm text-slate-700">{{ $skill->name }}</span>
                            </label>
                        @endforeach
                    </div>

                    @error('skills')
                        <p class="text-red-500 text-xs mt-2">{{ $message }}</p>
                    @enderror
                    @error('skills.*')
                        <p class="text-red-500 text-xs mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <div class="border-t border-slate-100 pt-6">
                    <h3 class="text-lg font-semibold text-slate-800 mb-5">
                        <i class="bi bi-link-45deg text-primary mr-2"></i>
                        Social Links
                    </h3>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">

                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">Website</label>
                            <input type="url" name="website" value="{{ old('website', $profile->website) }}"
                                placeholder="https://example.com"
                                class="w-full border border-slate-300 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-primary">
                            @error('website')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">GitHub</label>
                            <input type="url" name="github" value="{{ old('github', $profile->github) }}"
                                placeholder="https://github.com/username"
                                class="w-full border border-slate-300 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-primary">
                            @error('github')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">LinkedIn</label>
                            <input type="url" name="linkedin" value="{{ old('linkedin', $profile->linkedin) }}"
                                placeholder="https://linkedin.com/in/username"
                                class="w-full border border-slate-300 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-primary">
                            @error('linkedin')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                    </div>
                </div>

                <div class="border-t border-slate-100 pt-6">
                    <h3 class="text-lg font-semibold text-slate-800 mb-4">
                        <i class="bi bi-toggle-on text-primary mr-2"></i>
                        Profile Status
                    </h3>

                    <select name="is_active"
                        class="w-full sm:w-1/2 border border-slate-300 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-primary">
                        <option value="1" {{ old('is_active', $profile->is_active) == 1 ? 'selected' : '' }}>Active
                        </option>
                        <option value="0" {{ old('is_active', $profile->is_active) == 0 ? 'selected' : '' }}>Inactive
                        </option>
                    </select>
                    @error('is_active')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="border-t border-slate-100 pt-6 flex flex-col sm:flex-row justify-end gap-3">
                    <a href="{{ route('dashboard.my-profile') }}"
                        class="inline-flex items-center justify-center border border-slate-300 text-slate-600 px-5 py-2.5 rounded-xl text-sm font-medium hover:bg-slate-50 duration-150">
                        Cancel
                    </a>

                    <button type="submit"
                        class="inline-flex items-center justify-center gap-2 bg-primary text-white px-6 py-2.5 rounded-xl text-sm font-medium hover:opacity-90 duration-150">
                        <i class="bi bi-check-circle"></i>
                        Save Changes
                    </button>
                </div>

            </div>
        </form>

    </div>
@endsection
