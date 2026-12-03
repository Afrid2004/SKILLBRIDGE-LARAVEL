<?php

namespace App\Http\Controllers;

use App\Models\Skill;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FreelancerProfileController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $profile = $user->freelancerProfile?->load('skills');

        return view('dashboard.my-profile.index', compact('profile'));
    }

    public function edit($id)
    {
        $profile = Auth::user()->freelancerProfile()->with('skills')->findOrFail($id);

        $skills = Skill::where('is_active', true)->get();

        return view('dashboard.my-profile.edit', compact('profile', 'skills'));
    }

    public function update(Request $request, $id)
    {
        $profile = Auth::user()->freelancerProfile()->findOrFail($id);

        $validated = $request->validate([
            'professional_title' => ['nullable', 'string', 'max:255'],
            'about' => ['nullable', 'string'],
            'experience_level' => ['nullable', 'string'],
            'hourly_rate' => ['nullable', 'numeric', 'min:0'],
            'location' => ['nullable', 'string', 'max:255'],
            'website' => ['nullable', 'url', 'max:255'],
            'github' => ['nullable', 'url', 'max:255'],
            'linkedin' => ['nullable', 'url', 'max:255'],
            'is_active' => ['required', 'boolean'],
            'skills' => ['nullable', 'array'],
            'skills.*' => ['exists:skills,id'],
        ]);

        $selectedSkills = $validated['skills'] ?? [];

        unset($validated['skills']);

        $profile->update($validated);

        $profile->skills()->sync($selectedSkills);

        return redirect()
            ->route('dashboard.my-profile')
            ->with('success', 'Profile updated successfully!');
    }
}
