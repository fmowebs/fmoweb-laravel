@extends('admin.layout')

@section('content')
    <div class="flex items-center justify-between mb-5">
        <div>
            <p class="text-[11px] uppercase tracking-[0.25em] text-slate-400">Projects</p>
            <h1 class="text-base md:text-lg font-semibold text-slate-50">Manage projects</h1>
        </div>
        <a href="{{ route('admin.projects.create') }}" class="inline-flex items-center px-3 py-1.5 rounded-md bg-orange-500 text-xs md:text-sm font-semibold text-slate-950 hover:bg-orange-400 transition">
            + Add project
        </a>
    </div>

    @if ($projects->isEmpty())
        <p class="text-sm text-slate-400">No projects found yet. Click "Add project" to create one.</p>
    @else
        <div class="overflow-x-auto rounded-md border border-slate-800 bg-slate-950/60 admin-table-wrapper">
            <table class="min-w-full text-left text-xs md:text-sm admin-table">
                <thead class="bg-slate-900/80 border-b border-slate-800 admin-table-head">
                    <tr>
                        <th class="px-3 py-2 text-[11px] font-semibold tracking-wide text-slate-300/90 uppercase">Title</th>
                        <th class="px-3 py-2 text-[11px] font-semibold tracking-wide text-slate-300/90 uppercase">Live URL</th>
                        <th class="px-3 py-2 text-[11px] font-semibold tracking-wide text-slate-300/90 uppercase">Status</th>
                        <th class="px-3 py-2 text-[11px] font-semibold tracking-wide text-slate-300/90 uppercase">Created</th>
                        <th class="px-3 py-2 text-[11px] font-semibold tracking-wide text-slate-300/90 uppercase text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($projects as $project)
                        <tr class="border-b border-slate-800/80 last:border-0 odd:bg-slate-900/35">
                            <td class="px-3 py-2 align-top">
                                <div class="font-medium text-slate-100 text-xs md:text-sm">{{ $project->title }}</div>
                                @if ($project->short_description)
                                    <div class="text-[11px] text-slate-400 line-clamp-2">
                                        {{ $project->short_description }}
                                    </div>
                                @endif
                            </td>
                            <td class="px-3 py-2 align-top">
                                @if ($project->live_url)
                                    <a href="{{ $project->live_url }}" target="_blank" class="text-[11px] text-sky-400 hover:text-sky-300 break-all">
                                        {{ $project->live_url }}
                                    </a>
                                @else
                                    <span class="text-[11px] text-slate-500">—</span>
                                @endif
                            </td>
                            <td class="px-3 py-2 align-top">
                                @if ($project->is_published)
                                    <span class="inline-flex items-center rounded-full bg-emerald-900/50 text-emerald-300 text-[11px] px-2 py-0.5">Published</span>
                                @else
                                    <span class="inline-flex items-center rounded-full bg-slate-800/80 text-slate-300 text-[11px] px-2 py-0.5">Hidden</span>
                                @endif
                            </td>
                            <td class="px-3 py-2 align-top text-[11px] text-slate-400">
                                {{ $project->created_at?->format('Y-m-d H:i') ?? '—' }}
                            </td>
                            <td class="px-3 py-2 align-top text-right whitespace-nowrap">
                                <a href="{{ route('admin.projects.edit', $project) }}" class="inline-flex items-center px-2 py-1 rounded-md border border-slate-700 text-[11px] text-slate-200 hover:bg-slate-800 mr-1">Edit</a>

                                <form action="{{ route('admin.projects.destroy', $project) }}" method="POST" class="inline-block" onsubmit="return confirm('Delete this project?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="inline-flex items-center px-2 py-1 rounded-md border border-rose-600/80 text-[11px] text-rose-200 hover:bg-rose-800/70">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $projects->links() }}
        </div>
    @endif
@endsection
