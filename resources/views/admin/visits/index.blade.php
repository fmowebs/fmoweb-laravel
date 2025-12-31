@extends('admin.layout')

@section('content')
    <div class="flex items-center justify-between mb-5">
        <div>
            <p class="text-[11px] uppercase tracking-[0.25em] text-slate-400">Analytics</p>
            <h1 class="text-base md:text-lg font-semibold text-slate-50">User activity</h1>
            <p class="mt-1 text-[12px] text-slate-400">Track who is visiting your portfolio and which pages they open.</p>
        </div>
    </div>

    <div class="grid grid-cols-2 md:grid-cols-4 gap-3 mb-6">
        <div class="rounded-lg border border-slate-800 bg-slate-950/70 px-3 py-3 admin-card">
            <p class="text-[11px] text-slate-400">Total visits</p>
            <p class="mt-1 text-lg font-semibold text-slate-50">{{ $totalVisits }}</p>
        </div>
        <div class="rounded-lg border border-slate-800 bg-slate-950/70 px-3 py-3">
            <p class="text-[11px] text-slate-400">Today</p>
            <p class="mt-1 text-lg font-semibold text-orange-300">{{ $todayVisits }}</p>
        </div>
        <div class="rounded-lg border border-slate-800 bg-slate-950/70 px-3 py-3">
            <p class="text-[11px] text-slate-400">Unique visitors (IP)</p>
            <p class="mt-1 text-lg font-semibold text-slate-50">{{ $uniqueVisitors }}</p>
        </div>
        <div class="rounded-lg border border-slate-800 bg-slate-950/70 px-3 py-3">
            <p class="text-[11px] text-slate-400">Different pages</p>
            <p class="mt-1 text-lg font-semibold text-slate-50">{{ $uniquePaths }}</p>
        </div>
    </div>

    @if ($totalVisits > 0)
        @php($maxCount = max(1, $maxDaily))
        <div class="mb-6 rounded-lg border border-slate-800 bg-slate-950/80 px-4 py-4 admin-card admin-table-wrapper">
            <div class="flex items-center justify-between mb-3">
                <div>
                    <p class="text-xs font-medium text-slate-200">Last 7 days</p>
                    <p class="text-[11px] text-slate-400">Visits per day</p>
                </div>
            </div>

            <div class="flex items-end gap-2 h-32 md:h-40">
                @foreach ($dailyVisits as $day)
                    @php($height = $maxCount > 0 ? max(6, intval($day['count'] / $maxCount * 96)) : 6)
                    <div class="flex-1 flex flex-col items-center gap-1">
                        <div class="w-4 md:w-6 rounded-t-md bg-sky-500/80" style="height: {{ $height }}px"></div>
                        <span class="text-[10px] text-slate-400">{{ $day['label'] }}</span>
                        <span class="text-[10px] text-slate-300">{{ $day['count'] }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <form method="GET" class="mb-4 flex flex-wrap items-center gap-2 text-xs">
        <label class="text-slate-300">Path filter:</label>
        <input type="text" name="path" value="{{ request('path') }}" placeholder="/ or section path" class="rounded-md border border-slate-700 bg-slate-900 px-3 py-1.5 text-xs text-slate-100 focus:outline-none focus:ring-1 focus:ring-orange-400 w-56" />
        <button type="submit" class="inline-flex items-center px-3 py-1.5 rounded-md bg-slate-800 text-xs font-semibold text-slate-100 hover:bg-slate-700">Filter</button>
    </form>

    @if ($visits->isEmpty())
        <p class="text-sm text-slate-400">Kono visit record nei ekhono.</p>
    @else
        <div class="overflow-x-auto rounded-md border border-slate-800 bg-slate-950/60 admin-table-wrapper">
            <table class="min-w-full text-left text-[11px] md:text-xs admin-table">
                <thead class="bg-slate-900/80 border-b border-slate-800 admin-table-head">
                    <tr>
                        <th class="px-3 py-2 text-[11px] font-semibold tracking-wide text-slate-300/90 uppercase">Time</th>
                        <th class="px-3 py-2 text-[11px] font-semibold tracking-wide text-slate-300/90 uppercase">Path</th>
                        <th class="px-3 py-2 text-[11px] font-semibold tracking-wide text-slate-300/90 uppercase">IP</th>
                        <th class="px-3 py-2 text-[11px] font-semibold tracking-wide text-slate-300/90 uppercase">User agent</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($visits as $visit)
                        <tr class="border-b border-slate-800/80 last:border-0 align-top odd:bg-slate-900/35">
                            <td class="px-3 py-2 text-slate-400 whitespace-nowrap">{{ $visit->created_at?->format('Y-m-d H:i') ?? '—' }}</td>
                            <td class="px-3 py-2 text-slate-100">/{{ ltrim($visit->path, '/') }}</td>
                            <td class="px-3 py-2 text-slate-300">{{ $visit->ip ?? '—' }}</td>
                            <td class="px-3 py-2 text-slate-400 max-w-xs md:max-w-md truncate" title="{{ $visit->user_agent }}">{{ $visit->user_agent }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $visits->links() }}
        </div>
    @endif
@endsection
