<div class="mb-3 space-y-2">
    @if (session('success'))
        <div class="flex items-center justify-between gap-3 rounded-lg border border-green-200 bg-green-50 p-4 text-green-700"
            role="alert">
            <div class="flex items-center gap-3">
                <i class="bi bi-check-circle-fill mt-0.5"></i>
                <p class="text-sm font-medium">{{ session('success') }}</p>
            </div>
            <button type="button" onclick="this.parentElement.remove()"
                class="text-green-600 transition hover:text-green-800">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>
    @endif

    @if (session('error'))
        <div class="flex items-center justify-between gap-3 rounded-lg border border-red-200 bg-red-50 p-4 text-red-700"
            role="alert">
            <div class="flex items-center gap-3">
                <i class="bi bi-exclamation-circle-fill mt-0.5"></i>
                <p class="text-sm font-medium">{{ session('error') }}</p>
            </div>
            <button type="button" onclick="this.parentElement.remove()"
                class="text-red-600 transition hover:text-red-800">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>
    @endif

    @if (session('warning'))
        <div class="flex items-center justify-between gap-3 rounded-lg border border-amber-200 bg-amber-50 p-4 text-amber-700"
            role="alert">
            <div class="flex items-center gap-3">
                <i class="bi bi-exclamation-triangle-fill mt-0.5"></i>
                <p class="text-sm font-medium">{{ session('warning') }}</p>
            </div>
            <button type="button" onclick="this.parentElement.remove()"
                class="text-amber-600 transition hover:text-amber-800">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>
    @endif

    @if (session('info'))
        <div class="flex items-center justify-between gap-3 rounded-lg border border-blue-200 bg-blue-50 p-4 text-blue-700"
            role="alert">
            <div class="flex items-center gap-3">
                <i class="bi bi-info-circle-fill mt-0.5"></i>
                <p class="text-sm font-medium">{{ session('info') }}</p>
            </div>
            <button type="button" onclick="this.parentElement.remove()"
                class="text-blue-600 transition hover:text-blue-800">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>
    @endif

    @if ($errors->any())
        <div class="rounded-lg border border-red-200 bg-red-50 p-4 text-red-700" role="alert">
            <div class="flex items-center gap-2">
                <i class="bi bi-exclamation-circle-fill"></i>
                <p class="text-sm font-semibold">Please fix the following errors:</p>
            </div>

            <ul class="mt-2 list-inside list-disc space-y-1 text-sm">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>

            <button type="button" onclick="this.parentElement.remove()"
                class="mt-3 text-xs font-medium text-red-600 underline hover:text-red-800">
                Dismiss
            </button>
        </div>
    @endif
</div>
