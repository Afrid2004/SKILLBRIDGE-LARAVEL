@php
    $selectedSkills = old('skills', isset($project) ? $project->skills->pluck('id')->toArray() : []);
@endphp

<div class="space-y-5">
    <div class="rounded-xl border border-slate-200 bg-white p-5 sm:p-6">
        <h2 class="font-semibold text-slate-800">Project Information</h2>
        <p class="mt-1 text-sm text-slate-500">Describe the work you want to get done.</p>

        <div class="mt-5 space-y-5">
            <div>
                <label for="title" class="mb-2 block text-sm font-medium text-slate-700">
                    Project Title <span class="text-red-500">*</span>
                </label>
                <input type="text" name="title" id="title" value="{{ old('title', $project->title ?? '') }}"
                    placeholder="e.g. Build a modern e-commerce website"
                    class="w-full rounded-lg border border-slate-200 px-4 py-3 text-sm outline-none transition placeholder:text-slate-400 focus:border-primary @error('title') border-red-500 @enderror"
                    required>
                @error('title')
                    <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="description" class="mb-2 block text-sm font-medium text-slate-700">
                    Project Description <span class="text-red-500">*</span>
                </label>
                <textarea name="description" id="description" rows="6"
                    placeholder="Describe your project requirements, goals and expectations..."
                    class="w-full resize-y rounded-lg border border-slate-200 px-4 py-3 text-sm outline-none transition placeholder:text-slate-400 focus:border-primary @error('description') border-red-500 @enderror"
                    required>{{ old('description', $project->description ?? '') }}</textarea>
                @error('description')
                    <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                <div>
                    <label for="category_id" class="mb-2 block text-sm font-medium text-slate-700">
                        Project Category <span class="text-red-500">*</span>
                    </label>
                    <select name="category_id" id="category_id"
                        class="w-full rounded-lg border border-slate-200 bg-white px-4 py-3 text-sm text-slate-600 outline-none focus:border-primary @error('category_id') border-red-500 @enderror"
                        required>
                        <option value="">Select Category</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}"
                                {{ old('category_id', $project->category_id ?? '') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="experience_level" class="mb-2 block text-sm font-medium text-slate-700">
                        Experience Level <span class="text-red-500">*</span>
                    </label>
                    <select name="experience_level" id="experience_level"
                        class="w-full rounded-lg border border-slate-200 bg-white px-4 py-3 text-sm text-slate-600 outline-none focus:border-primary @error('experience_level') border-red-500 @enderror"
                        required>
                        <option value="">Select Experience</option>
                        <option value="beginner"
                            {{ old('experience_level', $project->experience_level ?? '') == 'beginner' ? 'selected' : '' }}>
                            Beginner
                        </option>
                        <option value="intermediate"
                            {{ old('experience_level', $project->experience_level ?? '') == 'intermediate' ? 'selected' : '' }}>
                            Intermediate
                        </option>
                        <option value="expert"
                            {{ old('experience_level', $project->experience_level ?? '') == 'expert' ? 'selected' : '' }}>
                            Expert
                        </option>
                    </select>
                    @error('experience_level')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>
    </div>

    <div class="rounded-xl border border-slate-200 bg-white p-5 sm:p-6">
        <h2 class="font-semibold text-slate-800">Budget & Deadline</h2>
        <p class="mt-1 text-sm text-slate-500">Set your budget and expected completion date.</p>

        <div class="mt-5 space-y-5">
            <div>
                <label class="mb-2 block text-sm font-medium text-slate-700">
                    Budget Type <span class="text-red-500">*</span>
                </label>
                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                    <label
                        class="flex cursor-pointer items-center gap-3 rounded-lg border border-slate-200 p-4 transition hover:border-primary">
                        <input type="radio" name="budget_type" value="fixed"
                            {{ old('budget_type', $project->budget_type ?? 'fixed') == 'fixed' ? 'checked' : '' }}
                            class="h-4 w-4 accent-blue-600">
                        <div>
                            <p class="text-sm font-medium text-slate-700">Fixed Price</p>
                            <p class="text-xs text-slate-500">One-time project payment</p>
                        </div>
                    </label>

                    <label
                        class="flex cursor-pointer items-center gap-3 rounded-lg border border-slate-200 p-4 transition hover:border-primary">
                        <input type="radio" name="budget_type" value="hourly"
                            {{ old('budget_type', $project->budget_type ?? '') == 'hourly' ? 'checked' : '' }}
                            class="h-4 w-4 accent-blue-600">
                        <div>
                            <p class="text-sm font-medium text-slate-700">Hourly Rate</p>
                            <p class="text-xs text-slate-500">Pay per working hour</p>
                        </div>
                    </label>
                </div>
                @error('budget_type')
                    <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                <div>
                    <label for="budget_min" class="mb-2 block text-sm font-medium text-slate-700">
                        Minimum Budget (BDT) <span class="text-red-500">*</span>
                    </label>
                    <input type="number" name="budget_min" id="budget_min"
                        value="{{ old('budget_min', $project->budget_min ?? '') }}" min="0" step="0.01"
                        placeholder="e.g. 100"
                        class="w-full rounded-lg border border-slate-200 px-4 py-3 text-sm outline-none focus:border-primary @error('budget_min') border-red-500 @enderror"
                        required>
                    @error('budget_min')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="budget_max" class="mb-2 block text-sm font-medium text-slate-700">
                        Maximum Budget (BDT) <span class="text-red-500">*</span>
                    </label>
                    <input type="number" name="budget_max" id="budget_max"
                        value="{{ old('budget_max', $project->budget_max ?? '') }}" min="0" step="0.01"
                        placeholder="e.g. 500"
                        class="w-full rounded-lg border border-slate-200 px-4 py-3 text-sm outline-none focus:border-primary @error('budget_max') border-red-500 @enderror"
                        required>
                    @error('budget_max')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <label for="deadline" class="mb-2 block text-sm font-medium text-slate-700">
                    Project Deadline
                </label>
                <input type="date" name="deadline" id="deadline"
                    value="{{ old('deadline', isset($project) && $project->deadline ? $project->deadline->format('Y-m-d') : '') }}"
                    min="{{ date('Y-m-d') }}"
                    class="w-full rounded-lg border border-slate-200 px-4 py-3 text-sm text-slate-600 outline-none focus:border-primary sm:w-1/2 @error('deadline') border-red-500 @enderror">
                @error('deadline')
                    <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                @enderror
            </div>
        </div>
    </div>

    <div class="rounded-xl border border-slate-200 bg-white p-5 sm:p-6">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <div>
                <h2 class="font-semibold text-slate-800">Required Skills</h2>
                <p class="mt-1 text-sm text-slate-500">Choose the skills a freelancer needs for this project.</p>
            </div>

            <span id="selected-count" class="rounded-full bg-blue-50 px-3 py-1 text-xs font-medium text-primary">
                0 Selected
            </span>
        </div>

        <div class="mt-5">
            <div class="mb-2 flex items-center justify-between gap-2">
                <p class="text-xs font-medium uppercase tracking-wide text-slate-500">Selected Skills</p>

                <button type="button" id="clear-skills"
                    class="text-xs font-medium text-red-500 transition hover:text-red-700">
                    Clear All
                </button>
            </div>

            <div id="selected-skills"
                class="flex min-h-12 flex-wrap gap-2 rounded-lg border border-slate-200 bg-slate-50 p-3">
                <span id="empty-selection" class="text-sm text-slate-400">
                    No skills selected yet.
                </span>
            </div>

            <div class="mt-5">
                <p class="mb-3 text-xs font-medium uppercase tracking-wide text-slate-500">
                    Available Skills
                </p>

                <div id="skills-list" class="grid grid-cols-1 gap-2 sm:grid-cols-2">
                    @foreach ($skills as $skill)
                        <label
                            class="flex cursor-pointer items-center gap-3 rounded-lg border border-slate-200 p-3 transition hover:border-primary hover:bg-blue-50/30">
                            <input type="checkbox" name="skills[]" value="{{ $skill->id }}"
                                {{ in_array($skill->id, $selectedSkills) ? 'checked' : '' }}
                                class="skill-checkbox h-4 w-4 rounded accent-blue-600">

                            <span class="text-sm text-slate-700">{{ $skill->name }}</span>
                        </label>
                    @endforeach
                </div>
            </div>

            @error('skills')
                <p class="mt-2 text-xs text-red-500">{{ $message }}</p>
            @enderror

            @error('skills.*')
                <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
            @enderror

            <p class="mt-3 text-xs text-slate-400">
                Select at least one skill. You can choose multiple skills.
            </p>
        </div>
    </div>

    <div class="rounded-xl border border-slate-200 bg-white p-5 sm:p-6">
        <h2 class="font-semibold text-slate-800">Project Attachments</h2>
        <p class="mt-1 text-sm text-slate-500">Upload files that help explain your project requirements.</p>

        @if (isset($project) && $project->attachments)
            <div class="mt-4 space-y-2">
                <p class="text-sm font-medium text-slate-700">Existing Attachments</p>
                @foreach ($project->attachments as $attachment)
                    <div class="flex items-center gap-2 text-sm text-slate-500">
                        <i class="bi bi-file-earmark"></i>
                        <span>{{ $attachment['name'] }}</span>
                    </div>
                @endforeach
            </div>
        @endif

        <div class="mt-5">
            <label for="attachments"
                class="flex cursor-pointer flex-col items-center justify-center rounded-lg border border-dashed border-slate-300 bg-slate-50 px-5 py-8 text-center transition hover:border-primary hover:bg-blue-50/30">
                <i class="bi bi-cloud-arrow-up text-3xl text-primary"></i>
                <span class="mt-3 text-sm font-medium text-slate-700">Click to upload files</span>
                <span class="mt-1 text-xs text-slate-400">PDF, DOC, DOCX, ZIP, JPG, PNG (Max 5MB each)</span>
                <input type="file" name="attachments[]" id="attachments" multiple
                    accept=".pdf,.doc,.docx,.zip,.jpg,.jpeg,.png" class="hidden">
            </label>
            <p class="mt-2 text-xs text-slate-400">New files will be added to your existing attachments.</p>
            @error('attachments')
                <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
            @enderror
            @error('attachments.*')
                <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div class="rounded-xl border border-slate-200 bg-white p-5 sm:p-6">
        <div class="flex items-center justify-between">
            <h3 class="font-semibold text-slate-800">Project Visibility</h3>

            <label class="relative inline-flex cursor-pointer items-center">
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" name="is_active" value="1" class="peer sr-only"
                    {{ old('is_active', $project->is_active ?? true) ? 'checked' : '' }}>
                <div
                    class="h-6 w-11 rounded-full bg-slate-300 transition peer-checked:bg-green-500 after:absolute after:left-[2px] after:top-[2px] after:h-5 after:w-5 after:rounded-full after:bg-white after:transition-all peer-checked:after:translate-x-5">
                </div>
            </label>
        </div>
        @error('is_active')
            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
        <a href="{{ route('dashboard.my-projects.index') }}"
            class="rounded-lg border border-slate-200 px-5 py-2.5 text-center text-sm font-medium text-slate-600 transition hover:bg-slate-50">
            Cancel
        </a>

        <button type="submit"
            class="inline-flex cursor-pointer items-center justify-center gap-2 rounded-lg bg-primary px-6 py-2.5 text-sm font-medium text-white transition hover:bg-blue-700">
            <i class="bi bi-{{ isset($project) ? 'check-lg' : 'plus-lg' }}"></i>
            {{ isset($project) ? 'Update Project' : 'Post Project' }}
        </button>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const checkboxes = document.querySelectorAll('.skill-checkbox');
        const selectedContainer = document.getElementById('selected-skills');
        const selectedCount = document.getElementById('selected-count');
        const emptySelection = document.getElementById('empty-selection');
        const skillItems = document.querySelectorAll('#skills-list label');
        const clearButton = document.getElementById('clear-skills');

        function updateSkills() {
            const selected = [...checkboxes].filter(checkbox => checkbox.checked);

            selectedCount.textContent = `${selected.length} Selected`;
            selectedContainer.innerHTML = '';

            if (selected.length === 0) {
                selectedContainer.appendChild(emptySelection);
                emptySelection.classList.remove('hidden');
            } else {
                selected.forEach(checkbox => {
                    const label = checkbox.closest('label');
                    const skillName = label.querySelector('span').textContent;

                    const badge = document.createElement('span');
                    badge.className =
                        'inline-flex items-center gap-2 rounded-full bg-blue-50 px-3 py-1.5 text-xs font-medium text-blue-700';

                    const name = document.createElement('span');
                    name.textContent = skillName;

                    const removeButton = document.createElement('button');
                    removeButton.type = 'button';
                    removeButton.innerHTML = '&times;';
                    removeButton.className = 'text-base leading-none text-blue-500 hover:text-red-600';
                    removeButton.setAttribute('aria-label', `Remove ${skillName}`);

                    removeButton.addEventListener('click', function() {
                        checkbox.checked = false;
                        updateSkills();
                    });

                    badge.append(name, removeButton);
                    selectedContainer.appendChild(badge);
                });
            }

            skillItems.forEach(item => {
                const checkbox = item.querySelector('input');

                item.classList.toggle('border-primary', checkbox.checked);
                item.classList.toggle('bg-blue-50/50', checkbox.checked);
            });
        }

        checkboxes.forEach(checkbox => {
            checkbox.addEventListener('change', updateSkills);
        });

        clearButton.addEventListener('click', function() {
            checkboxes.forEach(checkbox => {
                checkbox.checked = false;
            });

            updateSkills();
        });

        updateSkills();
    });
</script>
