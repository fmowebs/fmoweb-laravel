@extends('admin.layout')

@section('content')
    @php($isEdit = $project->exists)

    <div class="mb-5 flex items-center justify-between">
        <div>
            <p class="text-[11px] uppercase tracking-[0.25em] text-slate-400">Projects</p>
            <h1 class="text-base md:text-lg font-semibold text-slate-50">
                {{ $isEdit ? 'Edit project' : 'Add new project' }}
            </h1>
        </div>
        <a href="{{ route('admin.projects.index') }}" class="inline-flex items-center px-3 py-1.5 rounded-md border border-slate-700 text-xs md:text-sm text-slate-100 hover:bg-slate-800">
            Back to list
        </a>
    </div>

    <form method="POST" action="{{ $isEdit ? route('admin.projects.update', $project) : route('admin.projects.store') }}" enctype="multipart/form-data" class="space-y-4 max-w-xl">
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif

        <div class="space-y-1">
            <label for="title" class="block text-xs font-medium text-slate-200">Title</label>
            <input id="title" name="title" type="text" required maxlength="255" value="{{ old('title', $project->title) }}" class="w-full rounded-md border border-slate-700 bg-slate-900 px-3 py-2 text-sm text-slate-100 focus:outline-none focus:ring-1 focus:ring-orange-400" />
        </div>

        <div class="space-y-1">
            <label for="short_description" class="block text-xs font-medium text-slate-200">Short description</label>
            <textarea id="short_description" name="short_description" rows="3" class="w-full rounded-md border border-slate-700 bg-slate-900 px-3 py-2 text-sm text-slate-100 focus:outline-none focus:ring-1 focus:ring-orange-400">{{ old('short_description', $project->short_description) }}</textarea>
            <p class="text-[11px] text-slate-500">Choto ekta description, project card er niche dekhate parbe.</p>
        </div>

        <div class="space-y-1">
            <label for="image" class="block text-xs font-medium text-slate-200">Preview image</label>

            @if ($isEdit && $project->image_path)
                <div class="mb-2">
                    <img src="{{ asset('storage/'.$project->image_path) }}" alt="{{ $project->title }}" class="h-24 w-auto rounded-md border border-slate-700 object-cover">
                </div>
            @endif

            <input id="image" name="image" type="file" accept="image/*" class="block w-full text-[11px] text-slate-200 file:mr-3 file:rounded-md file:border-0 file:bg-orange-500 file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-slate-950 hover:file:bg-orange-400" />
            <p class="text-[11px] text-slate-500">PNG, JPG, max 2MB. Ei image ta website er Projects section e dekhabe.</p>
        </div>

        <div class="space-y-1">
            <label for="live_url" class="block text-xs font-medium text-slate-200">Live URL</label>
            <input id="live_url" name="live_url" type="url" maxlength="255" value="{{ old('live_url', $project->live_url) }}" class="w-full rounded-md border border-slate-700 bg-slate-900 px-3 py-2 text-sm text-slate-100 focus:outline-none focus:ring-1 focus:ring-orange-400" />
            <p class="text-[11px] text-slate-500">Example: https://example.com</p>
        </div>

        <div class="flex items-center gap-2">
            <input id="is_published" name="is_published" type="checkbox" value="1" {{ old('is_published', $project->is_published ?? true) ? 'checked' : '' }} class="h-4 w-4 rounded border-slate-700 bg-slate-900 text-orange-500 focus:ring-orange-400" />
            <label for="is_published" class="text-xs text-slate-200">Published (frontend e dekhabo)</label>
        </div>

        <button type="submit" class="inline-flex items-center px-4 py-2 rounded-md bg-orange-500 text-sm font-semibold text-slate-950 hover:bg-orange-400 transition">
            {{ $isEdit ? 'Save changes' : 'Create project' }}
        </button>
    </form>
@endsection
