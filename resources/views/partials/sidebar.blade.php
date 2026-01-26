<aside class="w-64 bg-slate-900 text-white flex flex-col">
    <div class="h-16 flex items-center px-6 text-xl font-bold border-b border-slate-800">
        Care App
    </div>

    <nav class="flex-1 px-4 py-6 space-y-2 text-sm">

        {{-- ADMIN --}}
        @if(auth()->user()->role === 'admin')
            <a href="{{ route('admin.dashboard') }}" class="nav-link">
                Dashboard
            </a>
            <a href="#" class="nav-link">
                Residents
            </a>
            <a href="#" class="nav-link">
                Workers
            </a>
        @endif

        {{-- MANAGER --}}
        @if(auth()->user()->role === 'manager')
            <a href="{{ route('manager.dashboard') }}" class="nav-link">
                Dashboard
            </a>
            <a href="{{ route('residents.index') }}" class="nav-link">
                Residents
            </a>
            <a href="#" class="nav-link">
                Tasks
            </a>
        @endif

        {{-- WORKER --}}
        @if(auth()->user()->role === 'worker')
            <a href="{{ route('worker.dashboard') }}" class="nav-link">
                My Tasks
            </a>
            <a href="#" class="nav-link">
                Care Logs
            </a>
        @endif

    </nav>

    <div class="px-4 py-4 border-t border-slate-800">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="w-full text-left px-4 py-2 hover:bg-red-600 rounded">
                Logout
            </button>
        </form>
    </div>
</aside>

<style>
.nav-link {
    display: block;
    padding: 0.5rem 1rem;
    border-radius: 0.375rem;
}
.nav-link:hover {
    background-color: #334155;
}
</style>
