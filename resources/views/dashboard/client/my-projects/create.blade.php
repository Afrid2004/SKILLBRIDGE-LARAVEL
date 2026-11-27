@extends('layouts.backend.dashboard')

@section('title', 'Post a Project')
@section('page-title', 'Post a Project')

@section('content')
    <div class="mx-auto max-w-4xl space-y-6">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-xl font-semibold text-slate-800">Post a Project</h1>
                <p class="mt-1 text-sm text-slate-500">Provide project details to find the right freelancer.</p>
            </div>
            <a href="{{ route('dashboard.my-projects.index') }}"
                class="inline-flex items-center gap-2 text-sm font-medium text-slate-600 transition hover:text-primary">
                <i class="bi bi-arrow-left"></i> Back to My Projects
            </a>
        </div>

        @if ($errors->any())
            <div class="rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                <p class="mb-2 font-semibold">Please fix the following errors:</p>
                <ul class="list-inside list-disc space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('dashboard.my-projects.store') }}" method="POST" enctype="multipart/form-data"
            class="space-y-5">
            @csrf
            @include('dashboard.client.my-projects._form')
        </form>
    </div>
@endsection
