@extends('layouts.backend.dashboard')

@section('content')
    <div class="space-y-6">

        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-semibold text-slate-800">Edit Project</h1>
                <p class="mt-1 text-sm text-slate-500">Update your project information.</p>
            </div>

            <a href="{{ route('dashboard.my-projects.index') }}"
                class="inline-flex items-center gap-2 rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium text-slate-600 hover:bg-slate-50">
                <i class="bi bi-arrow-left"></i>
                Back to Projects
            </a>
        </div>

        <form action="{{ route('dashboard.my-projects.update', $project) }}" method="POST" enctype="multipart/form-data"
            class="space-y-5">
            @csrf
            @method('PUT')

            @include('dashboard.client.my-projects._form')
        </form>

    </div>
@endsection
