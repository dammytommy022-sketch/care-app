<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'CareHome')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
<style>
.input {
    width: 100%;
    border: 1px solid #cbd5e1;
    border-radius: 0.5rem;
    padding: 0.5rem 0.75rem;
    font-size: 0.875rem;
}
.input:focus {
    outline: none;
    border-color: #0f172a;
    box-shadow: 0 0 0 2px rgba(15, 23, 42, 0.3);
}
</style>



</head>

<body class="min-h-screen bg-slate-50">
        @include('components.icons.sprite')
        @php
            $user = auth()->user();
            $role = $user->role;

            $navItems = [
                ['name' => 'Dashboard', 'route' => $role.'.dashboard', 'icon' => '📊'],
                ['name' => 'Residents', 'route' => 'residents.index', 'icon' => '👥'],
                ['name' => 'Tasks', 'route' => $role.'.tasks', 'icon' => '📋'],
                ['name' => 'Staff', 'route' => $role.'.staff', 'icon' => '🧑‍💼', 'administrator' => true],
            ];
        @endphp
        <div x-data="{ mobileOpen: false }" class="min-h-screen">

            {{-- DESKTOP SIDEBAR --}}
            <aside class="hidden lg:fixed lg:inset-y-0 lg:left-0 lg:flex lg:w-64">
                <div class="flex flex-col flex-1 bg-white border-r border-slate-100">

                    {{-- Logo --}}
                    <div class="flex items-center gap-3 px-6 py-5 border-b border-slate-100">
                        <div class="p-2 bg-slate-900 rounded-xl text-white">❤️</div>
                        <span class="text-xl font-bold text-slate-900">CareHome</span>
                    </div>

                    {{-- Nav --}}
                    <nav class="flex-1 px-4 py-6 space-y-1">
                        @foreach ($navItems as $item)
                            @if (!isset($item['administrator']) || $user->role === 'admin' || $user->role === 'manager')
                                <a
                                    href="{{ route($item['route']) }}"
                                    class="flex items-center gap-3 px-4 py-2.5 rounded-xl transition
                                        {{ request()->routeIs($item['route'])
                                            ? 'bg-slate-900 text-white'
                                            : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}"
                                >
                                    <span class="text-lg">{{ $item['icon'] }}</span>
                                    <span class="font-medium">{{ $item['name'] }}</span>
                                </a>
                            @endif
                        @endforeach
                    </nav>

                    {{-- User Dropdown --}}
                    <div class="p-4 border-t border-slate-100" x-data="{ open: false }">
                        <button
                            @click="open = !open"
                            class="flex items-center gap-3 w-full p-3 rounded-xl hover:bg-slate-50"
                        >
                            <div class="h-9 w-9 rounded-full bg-slate-200 flex items-center justify-center font-bold">
                                {{ strtoupper(substr($user->name, 0, 2)) }}
                            </div>

                            <div class="flex-1 text-left">
                                <p class="text-sm font-medium text-slate-900 truncate">
                                    {{ $user->name }}
                                </p>
                                <p class="text-xs text-slate-500">
                                    {{ ucfirst($user->role) }}
                                </p>
                            </div>

                            <span>⌄</span>
                        </button>

                        <div
                            x-show="open"
                            @click.outside="open = false"
                            class="mt-2 bg-white border rounded-xl shadow text-sm"
                        >
                            <a href="{{ route('profile') }}" class="block px-4 py-2 hover:bg-slate-50">
                                My Profile
                            </a>

                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button class="w-full text-left px-4 py-2 text-red-600 hover:bg-red-50">
                                    Sign Out
                                </button>
                            </form>
                        </div>
                    </div>

                </div>
            </aside>

            {{-- MOBILE HEADER --}}
            <header class="lg:hidden fixed top-0 left-0 right-0 z-50 bg-white border-b border-slate-100">
                <div class="flex items-center justify-between px-4 py-3">
                    <div class="flex items-center gap-2">
                        <div class="p-1.5 bg-slate-900 rounded-lg text-white">❤️</div>
                        <span class="text-lg font-bold text-slate-900">CareHome</span>
                    </div>

                    <button @click="mobileOpen = !mobileOpen">
                        <span x-show="!mobileOpen">☰</span>
                        <span x-show="mobileOpen">✕</span>
                    </button>
                </div>

                {{-- MOBILE MENU --}}
                <div x-show="mobileOpen" class="bg-white border-t shadow">
                    <nav class="p-4 space-y-1">
                        @foreach ($navItems as $item)
                            @if (!isset($item['administrator']) || $user->role === 'admin' || $user->role === 'manager')

                                <a
                                    href="{{ route($item['route']) }}"
                                    class="block px-4 py-3 rounded-xl text-slate-600 hover:bg-slate-100"
                                >
                                    {{ $item['name'] }}
                                </a>
                            @endif
                        @endforeach

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="w-full text-left px-4 py-3 text-red-600 hover:bg-red-50">
                                Sign Out
                            </button>
                        </form>
                    </nav>
                </div>
            </header>

            {{-- MAIN CONTENT --}}
            <main class="lg:pl-64 pt-14 lg:pt-0 min-h-screen">
                @yield('content')
            </main>

            

        </div>
       
        @include('residents.partials.modal')


        <script>
            function closeResidentModal() {
                document.getElementById('residentModal').classList.add('hidden')
            }
            
            function openResidentModal() { 
                document.getElementById('residentForm').action = "/residents";
                document.getElementById('formMethod').value = "POST";
                document.getElementById('modalTitle').innerText = "Add Resident";
                document.getElementById('residentModal').classList.remove('hidden');
            }

            function editResident(id) {
                fetch(`/residents/${id}/edit`)
                    .then(res => res.json())
                    .then(data => {
                        fillResidentForm(data);
                        document.getElementById('residentForm').action = `/residents/${id}`;
                        document.getElementById('formMethod').value = "PUT";
                        document.getElementById('modalTitle').innerText = "Edit Resident";
                        document.getElementById('residentModal').classList.remove('hidden');
                    });
            }
            
        </script>

    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <!-- FontAwesome JS-->
    <script defer src="{{asset('assets/fontawesome/js/all.min.js')}}"></script>
    


</body>
</html>




