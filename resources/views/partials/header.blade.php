<header class="h-16 bg-white border-b border-slate-200 flex items-center justify-between px-6">
    <h1 class="text-lg font-semibold text-slate-800">
        @yield('page-title', 'Dashboard')
    </h1>

    <div class="flex items-center gap-3">
        <span class="text-sm text-slate-600">
            {{ auth()->user()->name }} ({{ ucfirst(auth()->user()->role) }})
        </span>

        <div class="h-8 w-8 rounded-full bg-slate-300 flex items-center justify-center font-bold text-sm">
            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
        </div>
    </div>
</header>
