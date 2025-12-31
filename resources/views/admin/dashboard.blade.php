@extends('admin.layout')

@section('content')
<div class="mb-8">
    <h1 class="text-3xl font-bold text-white tracking-tight">Dashboard</h1>
    <p class="mt-1 text-base text-white/70">Quick overview of your projects and visitors.</p>
</div>

<!-- Stats Grid -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="glass-card p-6 rounded-2xl">
        <div class="flex items-center justify-between mb-4">
            <i class="fas fa-rocket text-2xl neon-blue"></i>
        </div>
        <p class="text-sm font-medium text-white/80">Total Projects</p>
        <p class="text-3xl font-bold mt-2 text-white neon-blue">{{ $projectCount }}</p>
    </div>
    
    <div class="glass-card p-6 rounded-2xl">
        <div class="flex items-center justify-between mb-4">
            <i class="fas fa-check-circle text-2xl neon-orange"></i>
        </div>
        <p class="text-sm font-medium text-white/80">Published</p>
        <p class="text-3xl font-bold mt-2 text-white neon-orange">{{ $publishedProjects }}</p>
    </div>
    
    <div class="glass-card p-6 rounded-2xl">
        <div class="flex items-center justify-between mb-4">
            <i class="fas fa-chart-line text-2xl neon-green"></i>
        </div>
        <p class="text-sm font-medium text-white/80">Total Visits</p>
        <p class="text-3xl font-bold mt-2 text-white neon-green">{{ number_format($totalVisits) }}</p>
    </div>
    
    <div class="glass-card p-6 rounded-2xl">
        <div class="flex items-center justify-between mb-4">
            <i class="fas fa-calendar-day text-2xl neon-purple"></i>
        </div>
        <p class="text-sm font-medium text-white/80">Today's Visits</p>
        <p class="text-3xl font-bold mt-2 text-white neon-purple">{{ $todayVisits }}</p>
    </div>
</div>

<!-- Chart + Today's Visitors -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
    <div class="lg:col-span-2 glass-card p-6 rounded-2xl">
        <h3 class="text-lg font-semibold text-white mb-4">Visits Overview</h3>
        <div class="h-32">
            @php($maxCount = max(1, $maxDaily))
            @php($colors = ['from-pink-500/90 to-rose-400/80', 'from-blue-500/90 to-indigo-400/80', 'from-green-500/90 to-emerald-400/80', 'from-yellow-500/90 to-amber-400/80', 'from-purple-500/90 to-violet-400/80', 'from-red-500/90 to-orange-400/80', 'from-teal-500/90 to-cyan-400/80'])
            @php($colorIndex = 0)
            <div class="flex items-end gap-4 h-full">
                @foreach ($dailyVisits as $day)
                    @php($height = $maxCount > 0 ? max(20, intval($day['count'] / $maxDaily * 100)) : 20)
                    <div class="flex-1 flex flex-col items-center">
                        <div class="w-full bg-gradient-to-t {{ $colors[$colorIndex % 7] }} rounded-t-lg shadow-lg transition-all duration-300 hover:opacity-80" 
                             style="height: {{ $height }}px;"
                             title="{{ $day['count'] }} visits">
                        </div>
                        <span class="text-xs text-white/70 mt-1 font-medium">{{ $day['label'] }}</span>
                    </div>
                    @php($colorIndex++)
                @endforeach
            </div>
        </div>
    </div>

    <div class="glass-card p-6 rounded-2xl">
        <h3 class="text-lg font-semibold text-white mb-2">Today's visitors</h3>
        <p class="text-sm text-white/60 mb-4">Latest visits for today (max 10).</p>

        <div class="space-y-3 max-h-64 overflow-y-auto pr-2">
            @forelse(($todayVisitorDetails ?? []) as $visit)
                <div class="flex items-center gap-3 text-xs bg-white/10 rounded-lg px-3 py-2.5 border border-white/20">
                    <div class="w-8 h-8 rounded-full bg-gradient-to-br from-blue-500/50 to-purple-500/50 flex items-center justify-center">
                        <i class="fas fa-user text-white text-xs"></i>
                    </div>
                    <div class="flex-1 space-y-1">
                        <p class="font-semibold text-white truncate">{{ $visit->path }}</p>
                        <p class="text-[11px] text-white/60">
                            {{ optional($visit->created_at)->format('H:i') }} • IP: {{ $visit->ip ?? 'N/A' }}
                        </p>
                    </div>
                </div>
            @empty
                <p class="text-sm text-white/60">No visitors recorded yet today.</p>
            @endforelse
        </div>

        <a href="{{ route('admin.visits.index') }}" class="mt-4 inline-flex items-center text-sm font-semibold text-white bg-white/10 px-4 py-2 rounded-lg hover:bg-white/20 transition border border-white/20">
            View full activity
        </a>
    </div>
</div>

<!-- Quick Links -->
<div class="glass-card p-6 rounded-2xl">
    <h3 class="text-lg font-bold text-white mb-4">Quick Links</h3>
    <div class="flex flex-wrap gap-3">
        <a href="{{ route('admin.projects.create') }}" class="px-4 py-2 text-sm bg-white/20 text-white font-semibold rounded-lg hover:bg-white/30 transition-colors backdrop-blur border border-white/20">
            <i class="fas fa-plus mr-2"></i>Add Project
        </a>
        <a href="{{ route('admin.projects.index') }}" class="px-4 py-2 text-sm bg-white/10 text-white font-semibold rounded-lg hover:bg-white/20 transition-colors backdrop-blur border border-white/20">
            <i class="fas fa-folder mr-2"></i>View Projects
        </a>
        <a href="{{ route('admin.visits.index') }}" class="px-4 py-2 text-sm bg-white/10 text-white font-semibold rounded-lg hover:bg-white/20 transition-colors backdrop-blur border border-white/20">
            <i class="fas fa-chart-bar mr-2"></i>View Analytics
        </a>
        <a href="{{ url('/') }}" target="_blank" class="px-4 py-2 text-sm bg-white/10 text-white font-semibold rounded-lg hover:bg-white/20 transition-colors backdrop-blur border border-white/20">
            <i class="fas fa-external-link-alt mr-2"></i>Visit Site
        </a>
    </div>
</div>
@endsection
