<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>VPOS Dashboard - Data Siswa</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/remixicon/fonts/remixicon.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
        aside {
            flex-shrink: 0;
        }
        main {
            overflow-x: hidden;
        }
    </style>
</head>
<body class="flex h-screen bg-gray-100">

    <!-- Sidebar (Codinglab Style) -->
    <aside class="w-64 bg-white shadow-md flex flex-col justify-between">
        <div>
            <!-- Logo -->
            <div class="flex items-center justify-center h-16 border-b">
                <h1 class="text-2xl font-bold text-gray-800">Codinglab</h1>
            </div>

            <!-- Menu -->
            <nav class="p-4 space-y-2">
                <a href="{{ route('students.index') }}" 
                   class="flex items-center gap-3 p-3 rounded-lg font-medium 
                   {{ Request::routeIs('students.*') ? 'bg-blue-500 text-white' : 'text-gray-700 hover:bg-gray-100' }}">
                    <i class="ri-bar-chart-box-line"></i>
                    Data Siswa
                </a>

                <a href="{{ route('teachers.index') }}" 
                   class="flex items-center gap-3 p-3 rounded-lg font-medium 
                   {{ Request::routeIs('teachers.*') ? 'bg-blue-500 text-white' : 'text-gray-700 hover:bg-gray-100' }}">
                    <i class="ri-user-2-line"></i>
                    Data Guru
                </a>

                <a href="{{ route('inventories.index') }}" 
                   class="flex items-center gap-3 p-3 rounded-lg font-medium 
                   {{ Request::routeIs('inventories.*') ? 'bg-blue-500 text-white' : 'text-gray-700 hover:bg-gray-100' }}">
                    <i class="ri-shopping-cart-2-line"></i>
                    Inventory
                </a>

                <a href="#" class="flex items-center gap-3 p-3 rounded-lg text-gray-700 hover:bg-gray-100 transition">
                    <i class="ri-bar-chart-line"></i>
                    Analytics
                </a>

                <a href="#" class="flex items-center gap-3 p-3 rounded-lg text-gray-700 hover:bg-gray-100 transition">
                    <i class="ri-file-list-3-line"></i>
                    Reports
                </a>

                <a href="{{ route('profile.edit') }}" 
                   class="flex items-center gap-3 p-3 rounded-lg font-medium 
                   {{ Request::routeIs('profile.edit') ? 'bg-blue-500 text-white' : 'text-gray-700 hover:bg-gray-100' }}">
                    <i class="ri-user-settings-line"></i>
                    Profile
                </a>
            </nav>
        </div>

        <!-- Bottom -->
        <div class="p-4 border-t space-y-2">
            <form method="POST" action="{{ route('logout') }}" x-data>
                @csrf
                <button type="submit" 
                        class="flex items-center gap-3 p-3 rounded-lg text-gray-700 hover:bg-gray-100 w-full text-left">
                    <i class="ri-logout-box-line"></i>
                    Logout
                </button>
            </form>

            <a href="#" class="flex items-center gap-3 p-3 rounded-lg text-gray-700 hover:bg-gray-100 transition">
                <i class="ri-settings-3-line"></i>
                Settings
            </a>
        </div>
    </aside>

    <!-- Main Section -->
    <div class="flex-1 flex flex-col min-w-0">
        <header class="h-16 bg-white shadow flex items-center justify-between px-6 z-10">
            <h2 class="text-lg font-semibold">@yield('title', 'VPOS Dashboard')</h2>
            <div class="flex items-center gap-3">
                <span class="text-gray-600">Hello, {{ Auth::user()->name }}</span>
                <img src="https://i.pravatar.cc/40?u={{ Auth::user()->email }}" alt="profile" class="w-10 h-10 rounded-full border">
            </div>
        </header>

        <main class="flex-1 p-6 overflow-y-auto">
            <div class="container mx-auto">
                @if (session('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                        <span class="block sm:inline">{{ session('success') }}</span>
                    </div>
                @endif
                
                @if ($errors->any())
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
                        <strong class="font-bold">Oops!</strong>
                        <span class="block sm:inline">Ada beberapa kesalahan dalam inputmu.</span>
                        <ul class="mt-2 list-disc list-inside text-sm">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- Konten Dinamis --}}
                @yield('content') 
            </div>
        </main>
        
        <footer class="h-12 bg-white border-t flex items-center justify-center text-gray-500 text-sm">
            © 2025 VPOS. All rights reserved.
        </footer>
    </div>
</body>
</html>
