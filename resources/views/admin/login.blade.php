@php(/** @var \Illuminate\Support\ViewErrorBag $errors */ null)
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - fmoweb</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen flex items-center justify-center bg-slate-950 text-slate-100">
<div class="w-full max-w-md px-4">
    <div class="bg-slate-900/90 border border-slate-800 rounded-lg shadow-xl p-6 space-y-5">
        <div class="flex items-center gap-2 mb-2">
            <img src="{{ asset('fMOWEB.png') }}" alt="fmoweb logo" class="h-7 w-auto">
            <div>
                <p class="text-xs uppercase tracking-[0.25em] text-slate-400">Admin</p>
                <h1 class="text-base font-semibold">Sign in to dashboard</h1>
            </div>
        </div>

        @if ($errors->any())
            <div class="mb-2 rounded-md border border-rose-500/70 bg-rose-900/40 px-3 py-2 text-xs text-rose-100">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('admin.login.submit') }}" class="space-y-4">
            @csrf
            <div class="space-y-1">
                <label for="email" class="block text-xs font-medium text-slate-200">Admin email</label>
                <input id="email" name="email" type="email" required autofocus value="{{ old('email') }}" class="w-full rounded-md border border-slate-700 bg-slate-900 px-3 py-2 text-sm text-slate-100 focus:outline-none focus:ring-1 focus:ring-orange-400" />
            </div>

            <div class="space-y-1">
                <label for="password" class="block text-xs font-medium text-slate-200">Password</label>
                <input id="password" name="password" type="password" required class="w-full rounded-md border border-slate-700 bg-slate-900 px-3 py-2 text-sm text-slate-100 focus:outline-none focus:ring-1 focus:ring-orange-400" />
            </div>

            <button type="submit" class="w-full inline-flex justify-center items-center rounded-md bg-orange-500 px-3 py-2 text-sm font-semibold text-slate-950 hover:bg-orange-400 transition">
                Log in
            </button>
        </form>

        <p class="text-[11px] text-slate-400 mt-1 leading-snug">
            Set your admin credentials in the <span class="font-mono text-slate-200">.env</span> file using
            <span class="font-mono text-slate-200">ADMIN_EMAIL</span> and
            <span class="font-mono text-slate-200">ADMIN_PASSWORD</span>.
        </p>
    </div>
</div>
</body>
</html>
