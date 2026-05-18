<!DOCTYPE html>
<html lang="en" class="scroll-smooth h-full bg-gray-50 dark:bg-gray-900">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') - Greenery Tracker</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: { sans: ['Inter', 'sans-serif'], heading: ['Outfit', 'sans-serif'] },
                    colors: {
                        greenery: { 50: '#f0fdf4', 100: '#dcfce7', 200: '#bbf7d0', 300: '#86efac', 400: '#4ade80', 500: '#22c55e', 600: '#16a34a', 700: '#15803d', 800: '#166534', 900: '#14532d' }
                    }
                }
            }
        }
    </script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>[x-cloak] { display: none !important; }</style>
</head>
<body class="h-full text-gray-800 dark:text-gray-100 antialiased font-sans flex overflow-hidden" x-data="{ darkMode: localStorage.getItem('theme') === 'dark', sidebarOpen: false }" x-init="$watch('darkMode', val => localStorage.setItem('theme', val ? 'dark' : 'light')); if (darkMode) document.documentElement.classList.add('dark');" :class="{ 'dark': darkMode }">

    <!-- Mobile sidebar backdrop -->
    <div x-show="sidebarOpen" class="fixed inset-0 z-40 bg-gray-900/80 backdrop-blur-sm lg:hidden" @click="sidebarOpen = false" x-transition.opacity></div>

    <!-- Sidebar -->
    <div class="fixed inset-y-0 left-0 z-50 w-64 bg-white dark:bg-gray-800 border-r border-gray-200 dark:border-gray-700 transform transition-transform duration-300 lg:translate-x-0 lg:static lg:flex-shrink-0 flex flex-col" :class="{'translate-x-0': sidebarOpen, '-translate-x-full': !sidebarOpen}">
        <div class="h-16 flex items-center px-6 border-b border-gray-200 dark:border-gray-700">
            <a href="{{ route('home') }}" class="flex items-center gap-2 group">
                <div class="bg-greenery-500 text-white p-1.5 rounded-lg">
                    <i data-lucide="leaf" class="w-5 h-5"></i>
                </div>
                <span class="font-heading font-bold text-xl text-gray-900 dark:text-white">GreeneryTracker</span>
            </a>
        </div>
        <div class="flex-1 overflow-y-auto py-4 px-3">
            <nav class="space-y-1">
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center px-3 py-2.5 text-sm font-medium rounded-lg {{ request()->routeIs('admin.dashboard') ? 'bg-greenery-50 text-greenery-700 dark:bg-greenery-900/30 dark:text-greenery-400' : 'text-gray-700 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-700/50' }}">
                        <i data-lucide="layout-dashboard" class="w-5 h-5 mr-3 {{ request()->routeIs('admin.dashboard') ? 'text-greenery-600 dark:text-greenery-400' : 'text-gray-400' }}"></i> Dashboard
                    </a>
                    <a href="{{ route('admin.users') }}" class="flex items-center px-3 py-2.5 text-sm font-medium rounded-lg {{ request()->routeIs('admin.users') ? 'bg-greenery-50 text-greenery-700 dark:bg-greenery-900/30 dark:text-greenery-400' : 'text-gray-700 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-700/50' }}">
                        <i data-lucide="users" class="w-5 h-5 mr-3 {{ request()->routeIs('admin.users') ? 'text-greenery-600 dark:text-greenery-400' : 'text-gray-400' }}"></i> Manage Users
                    </a>
                    <a href="{{ route('admin.events') }}" class="flex items-center px-3 py-2.5 text-sm font-medium rounded-lg {{ request()->routeIs('admin.events') ? 'bg-greenery-50 text-greenery-700 dark:bg-greenery-900/30 dark:text-greenery-400' : 'text-gray-700 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-700/50' }}">
                        <i data-lucide="calendar" class="w-5 h-5 mr-3 {{ request()->routeIs('admin.events') ? 'text-greenery-600 dark:text-greenery-400' : 'text-gray-400' }}"></i> All Events
                    </a>
                @elseif(auth()->user()->isProposer())
                    <a href="{{ route('proposer.events.index') }}" class="flex items-center px-3 py-2.5 text-sm font-medium rounded-lg {{ request()->routeIs('proposer.events.index') ? 'bg-greenery-50 text-greenery-700 dark:bg-greenery-900/30 dark:text-greenery-400' : 'text-gray-700 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-700/50' }}">
                        <i data-lucide="layout-dashboard" class="w-5 h-5 mr-3 {{ request()->routeIs('proposer.events.index') ? 'text-greenery-600 dark:text-greenery-400' : 'text-gray-400' }}"></i> My Events
                    </a>
                    <a href="{{ route('proposer.events.create') }}" class="flex items-center px-3 py-2.5 text-sm font-medium rounded-lg {{ request()->routeIs('proposer.events.create') ? 'bg-greenery-50 text-greenery-700 dark:bg-greenery-900/30 dark:text-greenery-400' : 'text-gray-700 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-700/50' }}">
                        <i data-lucide="plus-circle" class="w-5 h-5 mr-3 {{ request()->routeIs('proposer.events.create') ? 'text-greenery-600 dark:text-greenery-400' : 'text-gray-400' }}"></i> Create Event
                    </a>
                @else
                    <a href="{{ route('dashboard') }}" class="flex items-center px-3 py-2.5 text-sm font-medium rounded-lg {{ request()->routeIs('dashboard') ? 'bg-greenery-50 text-greenery-700 dark:bg-greenery-900/30 dark:text-greenery-400' : 'text-gray-700 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-700/50' }}">
                        <i data-lucide="layout-dashboard" class="w-5 h-5 mr-3 {{ request()->routeIs('dashboard') ? 'text-greenery-600 dark:text-greenery-400' : 'text-gray-400' }}"></i> Dashboard
                    </a>
                    <a href="{{ route('events.index') }}" class="flex items-center px-3 py-2.5 text-sm font-medium rounded-lg text-gray-700 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-700/50">
                        <i data-lucide="compass" class="w-5 h-5 mr-3 text-gray-400"></i> Explore Events
                    </a>
                @endif
            </nav>
        </div>
        <div class="p-4 border-t border-gray-200 dark:border-gray-700">
            <div class="flex items-center gap-3 mb-4 px-2">
                <img class="h-10 w-10 rounded-full border-2 border-gray-200 dark:border-gray-600 object-cover" src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=f3f4f6&color=374151" alt="">
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-medium text-gray-900 dark:text-white truncate">{{ auth()->user()->name }}</p>
                    <p class="text-xs text-gray-500 dark:text-gray-400 truncate">{{ auth()->user()->roleLabel() }}</p>
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full flex items-center px-3 py-2 text-sm font-medium rounded-lg text-red-600 hover:bg-red-50 dark:hover:bg-gray-700/50 transition">
                    <i data-lucide="log-out" class="w-5 h-5 mr-3"></i> Sign out
                </button>
            </form>
        </div>
    </div>

    <!-- Main Column -->
    <div class="flex-1 flex flex-col overflow-hidden">
        <!-- Topbar -->
        <header class="h-16 flex items-center justify-between px-4 sm:px-6 lg:px-8 bg-white dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700 shadow-sm z-10">
            <div class="flex items-center">
                <button @click="sidebarOpen = true" class="text-gray-500 hover:text-gray-600 lg:hidden focus:outline-none mr-4">
                    <i data-lucide="menu" class="w-6 h-6"></i>
                </button>
                <h1 class="text-xl font-heading font-semibold text-gray-800 dark:text-white truncate">@yield('title')</h1>
            </div>
            <div class="flex items-center gap-4">
                <button class="text-gray-400 hover:text-greenery-500 transition relative">
                    <i data-lucide="bell" class="w-5 h-5"></i>
                    <span class="absolute top-0 right-0 block h-2 w-2 rounded-full bg-red-500 ring-2 ring-white dark:ring-gray-800"></span>
                </button>
                <button @click="darkMode = !darkMode" class="p-2 text-gray-500 hover:text-greenery-600 dark:text-gray-400 transition rounded-full hover:bg-gray-100 dark:hover:bg-gray-700">
                    <i data-lucide="moon" x-show="!darkMode" class="w-5 h-5"></i>
                    <i data-lucide="sun" x-show="darkMode" class="w-5 h-5" x-cloak></i>
                </button>
            </div>
        </header>

        <!-- Main Content -->
        <main class="flex-1 overflow-y-auto bg-gray-50 dark:bg-gray-900 p-4 sm:p-6 lg:p-8">
            @if (session('success') || session('error'))
                <div class="mb-6" x-data="{ show: true }" x-show="show" x-transition>
                    @if(session('success'))
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-xl relative flex items-center gap-3 shadow-sm">
                            <i data-lucide="check-circle" class="w-5 h-5"></i>
                            <span>{{ session('success') }}</span>
                            <button @click="show = false" class="absolute top-0 bottom-0 right-0 px-4 py-3"><i data-lucide="x" class="w-4 h-4"></i></button>
                        </div>
                    @endif
                    @if(session('error'))
                        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-xl relative flex items-center gap-3 shadow-sm">
                            <i data-lucide="alert-circle" class="w-5 h-5"></i>
                            <span>{{ session('error') }}</span>
                            <button @click="show = false" class="absolute top-0 bottom-0 right-0 px-4 py-3"><i data-lucide="x" class="w-4 h-4"></i></button>
                        </div>
                    @endif
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({ once: true, duration: 600 });
        lucide.createIcons();
    </script>
    @stack('scripts')
</body>
</html>
