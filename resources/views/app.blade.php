<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'CareHome')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">


</head>

<body class="min-h-screen bg-slate-50">
    <div class="min-h-screen flex items-center justify-center px-4">
        <div class="w-full max-w-md">

            <!-- Card -->
            <div class="bg-white rounded-2xl shadow-lg p-8">
                
                <!-- Header -->
                <div class="mb-6 text-center">
                    <h1 class="text-2xl font-bold">Sign in</h1>
                    <p class="text-slate-500 text-sm mt-1">
                        Access your care dashboard
                    </p>
                </div>

                <!-- Errors -->
                @if ($errors->any())
                    <div class="bg-red-50 text-red-700 text-sm p-3 rounded-lg mb-4">
                        {{ $errors->first() }}
                    </div>
                @endif

                <!-- Form -->
                <form method="POST" action="{{ route('authenticate') }}" class="space-y-4">
                    @csrf

                    <!-- Email -->
                    <div>
                        <label class="block text-sm font-medium mb-1">
                            Email
                        </label>
                        <input
                            type="email"
                            name="email"
                            required
                            autofocus
                            value="{{ old('email') }}"
                            class="w-full rounded-lg border border-slate-200 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-slate-900"
                            placeholder="you@example.com"
                        >
                    </div>

                    <!-- Password -->
                    <div>
                        <label class="block text-sm font-medium mb-1">
                            Password
                        </label>
                        <input
                            type="password"
                            name="password"
                            required
                            class="w-full rounded-lg border border-slate-200 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-slate-900"
                            placeholder="••••••••"
                        >
                    </div>

                    <!-- Remember -->
                    <div class="flex items-center justify-between text-sm">
                        <label class="flex items-center gap-2">
                            <input
                                type="checkbox"
                                name="remember"
                                class="rounded border-slate-300"
                            >
                            Remember me
                        </label>

                        <a href="#" class="text-slate-600 hover:text-slate-900">
                            Forgot password?
                        </a>
                    </div>

                    <!-- Submit -->
                    <button
                        type="submit"
                        class="w-full bg-slate-900 text-white py-2 rounded-lg hover:bg-slate-800 transition"
                    >
                        Sign In
                    </button>
                </form>
            </div>

            <!-- Footer -->
            <p class="text-center text-xs text-slate-500 mt-6">
                © {{ date('Y') }} Care System
            </p>
        </div>
    </div>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
   

</body>
</html>