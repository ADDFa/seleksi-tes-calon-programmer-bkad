<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sistem Manajemen Laporan')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">
    <nav class="bg-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex justify-between h-16">
                <div class="flex">
                    <div class="flex-shrink-0 flex items-center">
                        <h1 class="text-xl font-bold">Sistem Laporan</h1>
                    </div>
                    <div class="hidden md:ml-6 md:flex md:space-x-8">
                        <a href="{{ route('home') }}"
                            class="inline-flex items-center px-3 py-2 text-sm font-medium {{ request()->routeIs('home') ? 'text-blue-600 border-b-2 border-blue-600' : 'text-gray-700' }}">
                            Beranda
                        </a>

                        {{-- Menu untuk user yang sudah login --}}
                        @auth
                            {{-- Dashboard untuk semua user login --}}
                            <a href="{{ route('dashboard') }}"
                                class="inline-flex items-center px-3 py-2 text-sm font-medium {{ request()->routeIs('dashboard') ? 'text-blue-600 border-b-2 border-blue-600' : 'text-gray-700' }}">
                                Dashboard
                            </a>

                            {{-- Rekap untuk semua user login --}}
                            <a href="{{ route('rekap.index') }}"
                                class="inline-flex items-center px-3 py-2 text-sm font-medium {{ request()->routeIs('rekap.index') ? 'text-blue-600 border-b-2 border-blue-600' : 'text-gray-700' }}">
                                Rekap
                            </a>

                            {{-- Kategori untuk semua user login --}}
                            <a href="{{ route('kategoris.index') }}"
                                class="inline-flex items-center px-3 py-2 text-sm font-medium {{ request()->routeIs('kategoris.*') ? 'text-blue-600 border-b-2 border-blue-600' : 'text-gray-700' }}">
                                Kategori
                            </a>

                            {{-- Create Laporan (akan kita handle di halaman laporan) --}}
                        @endauth
                    </div>
                </div>

                {{-- User menu --}}
                <div class="flex items-center">
                    @auth
                        <span class="text-sm text-gray-700 mr-4">{{ auth()->user()->name }}
                            ({{ auth()->user()->role }})
                        </span>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="text-sm text-red-600 hover:text-red-800">Logout</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="text-sm text-blue-600 hover:text-blue-800">Login</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <main class="py-6">
        @if (session('success'))
            <div class="max-w-7xl mx-auto px-4 mb-4">
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                    {{ session('success') }}
                </div>
            </div>
        @endif

        @if (session('error'))
            <div class="max-w-7xl mx-auto px-4 mb-4">
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                    {{ session('error') }}
                </div>
            </div>
        @endif

        @yield('content')
    </main>
</body>

</html>
