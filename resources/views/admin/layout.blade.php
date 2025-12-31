<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }} - Admin</title>

    <!-- Fonts -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@100;200;300;400;500;600;700;800;900&display=swap">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        [x-cloak] { display: none !important; }
        
        /* Smooth transitions for theme switching */
        .transition-bg {
            transition: background-color 0.3s ease, border-color 0.3s ease;
        }
        
        .admin-shell {
            background-color: #F3F4F6;
        }
        
        .dark .admin-shell {
            background-color: #F3F4F6;
        }
        
        .admin-card {
            @apply rounded-xl shadow-sm border border-slate-100 dark:border-slate-700/50;
            background-image: linear-gradient(135deg, rgba(255, 255, 255, 0.98), rgba(239, 246, 255, 0.95));
            transition: all 0.2s ease;
        }

        body[data-admin-theme='dark'] .admin-card {
            background-image: radial-gradient(circle at top left, rgba(56, 189, 248, 0.16), transparent 55%),
                              radial-gradient(circle at bottom right, rgba(249, 115, 22, 0.18), transparent 55%),
                              linear-gradient(135deg, #020617, #020617);
        }

        .admin-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 18px 45px rgba(15, 23, 42, 0.85);
        }

        .admin-table-wrapper {
            transition: background-color 0.2s ease, border-color 0.2s ease, box-shadow 0.2s ease;
        }

        body[data-admin-theme='light'] .admin-table-wrapper {
            background-image: linear-gradient(to bottom right, #f9fafb, #e5e7eb);
        }

        body[data-admin-theme='dark'] .admin-table-wrapper {
            background-image: radial-gradient(circle at top, rgba(56, 189, 248, 0.10), transparent 55%),
                              radial-gradient(circle at bottom, rgba(249, 115, 22, 0.12), transparent 55%),
                              linear-gradient(to bottom, #020617, #020617);
        }

        /* Glassmorphism effects */
        .glass-card {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
        }
        
        .glass-sidebar {
            background: rgba(15, 23, 42, 0.8);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .glass-header {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .neon-blue { color: #60A5FA; text-shadow: 0 0 10px rgba(96, 165, 250, 0.5); }
        .neon-orange { color: #FB923C; text-shadow: 0 0 10px rgba(251, 146, 60, 0.5); }
        .neon-green { color: #34D399; text-shadow: 0 0 10px rgba(52, 211, 153, 0.5); }
        .neon-purple { color: #A78BFA; text-shadow: 0 0 10px rgba(167, 139, 250, 0.5); }
        
        /* Theme toggle buttons removed; admin uses a single bright dark theme */

        body[data-admin-theme='light'] .admin-header {
            background-color: rgba(255, 255, 255, 0.96);
            border-color: #e2e8f0;
        }

        body[data-admin-theme='dark'] .admin-header {
            background-image: linear-gradient(to right, rgba(15, 23, 42, 0.98), rgba(30, 64, 175, 0.9), rgba(15, 23, 42, 0.98));
            border-color: rgba(56, 189, 248, 0.55);
        }

        body[data-admin-theme='light'] .admin-card {
            background-color: #12acc7ff;
            border-color: #e5e7eb;
            color: #0f172a;
        }

        body[data-admin-theme='light'] .admin-table-wrapper {
            background-color: #ffffff;
            border-color: #9caa1aff;
        }

        body[data-admin-theme='light'] .admin-table-head {
            background-color: #1a4f85ff;
            border-color: #25478bff;
        }

        body[data-admin-theme='dark'] .admin-shell {
            background:
                radial-gradient(circle at 20% 30%, rgba(59, 130, 246, 0.4), transparent 60%),
                radial-gradient(circle at 80% 70%, rgba(168, 85, 247, 0.4), transparent 60%),
                radial-gradient(circle at 50% 10%, rgba(34, 211, 238, 0.3), transparent 50%),
                radial-gradient(circle at 10% 90%, rgba(16, 185, 129, 0.3), transparent 50%),
                linear-gradient(135deg, #0f172a, #1e293b, #0f172a);
        }

        body[data-admin-theme='light'] .admin-shell {
            background:
                radial-gradient(circle at top left, rgba(37, 99, 235, 0.10), transparent 55%),
                #305db8ff;
        }
     </style>
 </head>
 <body class="min-h-screen text-white" data-admin-theme="dark">
<div class="min-h-screen flex admin-shell">
    <!-- Sidebar -->
    <aside class="hidden md:flex md:w-64 lg:w-72 flex-col glass-sidebar text-white">
        <div class="px-4 py-4 flex items-center gap-2 border-b border-slate-800/80">
            <img src="{{ asset('fMOWEB.png') }}" alt="fmoweb logo" class="h-7 w-auto">
            <div>
                <p class="text-[10px] uppercase tracking-[0.25em] text-sky-400">Admin</p>
                <p class="text-sm font-semibold">fmoweb</p>
            </div>
        </div>

        @if (session('is_admin'))
            <nav class="flex-1 px-3 py-4 space-y-1 text-[13px]">
                <p class="px-3 mb-2 text-[10px] uppercase tracking-[0.25em] text-slate-500">Main</p>

                <a href="{{ route('admin.dashboard') }}"
                   class="flex items-center gap-2 rounded-md px-3 py-2 {{ request()->routeIs('admin.dashboard') ? 'bg-sky-500/15 text-sky-200 border border-sky-500/50' : 'text-slate-300 hover:text-slate-100 hover:bg-slate-900/60' }}">
                    <span class="text-xs">🏠</span>
                    <span>Dashboard</span>
                </a>

                <a href="{{ route('admin.projects.index') }}"
                   class="flex items-center gap-2 rounded-md px-3 py-2 {{ request()->routeIs('admin.projects.*') ? 'bg-sky-500/15 text-sky-200 border border-sky-500/50' : 'text-slate-300 hover:text-slate-100 hover:bg-slate-900/60' }}">
                    <span class="text-xs">📁</span>
                    <span>Projects</span>
                </a>

                <a href="{{ route('admin.visits.index') }}"
                   class="flex items-center gap-2 rounded-md px-3 py-2 {{ request()->routeIs('admin.visits.*') ? 'bg-sky-500/15 text-sky-200 border border-sky-500/50' : 'text-slate-300 hover:text-slate-100 hover:bg-slate-900/60' }}">
                    <span class="text-xs">📊</span>
                    <span>Activity</span>
                </a>
            </nav>

            <div class="px-3 py-4 border-t border-slate-800/80 text-[12px]">
                <a href="{{ url('/') }}" target="_blank" class="flex items-center gap-2 rounded-md px-3 py-2 text-slate-300 hover:text-slate-50 hover:bg-slate-900/80">
                    <span class="text-xs">↗</span>
                    <span>Open public site</span>
                </a>
            </div>
        @endif
    </aside>

    <!-- Main content column -->
    <div class="flex-1 flex flex-col">
        @php
            $adminCurrentPage = 'Dashboard';
            if (request()->routeIs('admin.projects.*')) {
                $adminCurrentPage = 'Projects';
            } elseif (request()->routeIs('admin.visits.*')) {
                $adminCurrentPage = 'Activity';
            }
        @endphp

        <header class="h-14 flex items-center justify-between px-6 md:px-8 glass-header">
            <div class="flex flex-col">
                <p class="text-[11px] uppercase tracking-[0.25em] text-white/60">Admin</p>
                <h2 class="text-sm font-medium text-white">{{ $adminCurrentPage }}</h2>
            </div>

            @if (session('is_admin'))
                <div class="flex items-center gap-3">
                    <form method="POST" action="{{ route('admin.logout') }}">
                        @csrf
                        <button type="submit" class="inline-flex items-center px-3 py-1.5 rounded-md bg-orange-500 text-xs font-semibold text-slate-950 hover:bg-orange-400 transition">
                            Log out
                        </button>
                    </form>
                </div>
            @endif
        </header>

        <main class="flex-1 w-full max-w-7xl mx-auto px-6 md:px-8 py-6 md:py-8 admin-main">
            @if (session('status'))
                <div class="mb-4 rounded-md border border-emerald-500/70 bg-emerald-900/40 px-3 py-2 text-xs text-emerald-100">
                    {{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-4 rounded-md border border-rose-500/70 bg-rose-900/40 px-3 py-2 text-xs text-rose-100">
                    <ul class="list-disc list-inside space-y-0.5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>

<script>
    (function () {
        const body = document.body;

        // Always use bright dark theme in admin
        body.setAttribute('data-admin-theme', 'dark');
        document.documentElement.classList.add('dark');
        body.classList.add('dark');
    })();
</script>
</body>
</html>
