<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Logbook Harian') — {{ config('app.name') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-gray-100 min-h-screen flex flex-col">

    {{-- Navbar --}}
    <nav class="bg-white border-b border-gray-200 px-6 py-3 flex items-center justify-between shadow-sm">
        <div class="flex items-center gap-3">
            <span class="font-semibold text-gray-800 text-lg">📋 Logbook Harian</span>
            <span class="text-xs px-2 py-0.5 rounded-full font-medium
                {{ auth()->user()->role === 'admin'    ? 'bg-purple-100 text-purple-700' : '' }}
                {{ auth()->user()->role === 'staff'    ? 'bg-teal-100 text-teal-700'    : '' }}
                {{ auth()->user()->role === 'verifier' ? 'bg-orange-100 text-orange-700': '' }}">
                {{ ucfirst(auth()->user()->role) }}
            </span>
        </div>
        <div class="flex items-center gap-4">
            <span class="text-sm text-gray-600">{{ auth()->user()->name }}</span>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="text-sm text-red-500 hover:underline">Keluar</button>
            </form>
        </div>
    </nav>

    {{-- Sidebar + Content --}}
    <div class="flex flex-1">
        {{-- Sidebar --}}
        <aside class="w-56 bg-white border-r border-gray-200 py-6 px-4 flex flex-col gap-1 shrink-0">
            @include('layouts.sidebar')
        </aside>

        {{-- Main --}}
        <main class="flex-1 p-8 max-w-6xl">
            {{-- Flash messages --}}
            @if (session('success'))
                <div class="mb-4 bg-green-50 border border-green-300 text-green-800 text-sm rounded-lg px-4 py-3">
                    ✅ {{ session('success') }}
                </div>
            @endif
            @if (session('error'))
                <div class="mb-4 bg-red-50 border border-red-300 text-red-800 text-sm rounded-lg px-4 py-3">
                    ❌ {{ session('error') }}
                </div>
            @endif

            @yield('content')
        </main>
    </div>

</body>
</html>
