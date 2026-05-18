<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Greenery Tracker') - Tree Plantation & Community Platform</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- AOS Animation CSS -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        heading: ['Outfit', 'sans-serif'],
                    },
                    colors: {
                        greenery: {
                            50: '#f0fdf4',
                            100: '#dcfce7',
                            200: '#bbf7d0',
                            300: '#86efac',
                            400: '#4ade80',
                            500: '#22c55e',
                            600: '#16a34a',
                            700: '#15803d',
                            800: '#166534',
                            900: '#14532d',
                        }
                    },
                    animation: {
                        'float': 'float 6s ease-in-out infinite',
                        'blob': 'blob 7s infinite',
                    },
                    keyframes: {
                        float: {
                            '0%, 100%': { transform: 'translateY(0)' },
                            '50%': { transform: 'translateY(-20px)' },
                        },
                        blob: {
                            '0%': { transform: 'translate(0px, 0px) scale(1)' },
                            '33%': { transform: 'translate(30px, -50px) scale(1.1)' },
                            '66%': { transform: 'translate(-20px, 20px) scale(0.9)' },
                            '100%': { transform: 'translate(0px, 0px) scale(1)' },
                        }
                    }
                }
            }
        }
    </script>
    
    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>
    
    <style>
        [x-cloak] { display: none !important; }
        .glass {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }
        .dark .glass {
            background: rgba(17, 24, 39, 0.7);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
    </style>
</head>
<body class="bg-gray-50 text-gray-800 dark:bg-gray-900 dark:text-gray-100 antialiased font-sans transition-colors duration-300" x-data="{ darkMode: localStorage.getItem('theme') === 'dark' }" x-init="$watch('darkMode', val => localStorage.setItem('theme', val ? 'dark' : 'light')); if (darkMode) document.documentElement.classList.add('dark'); else document.documentElement.classList.remove('dark')" :class="{ 'dark': darkMode }">

    <!-- Navbar -->
    <nav class="fixed w-full z-50 transition-all duration-300" x-data="{ scrolled: false, mobileMenuOpen: false }" @scroll.window="scrolled = (window.pageYOffset > 20)" :class="{ 'glass shadow-sm py-3': scrolled, 'bg-transparent py-5': !scrolled }">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center">
                <!-- Logo -->
                <div class="flex-shrink-0 flex items-center">
                    <a href="{{ route('home') }}" class="flex items-center gap-2 group">
                        <div class="bg-gradient-to-br from-greenery-400 to-greenery-600 text-white p-2 rounded-lg shadow-lg group-hover:rotate-12 transition duration-300">
                            <i data-lucide="leaf" class="w-6 h-6"></i>
                        </div>
                        <span class="font-heading font-bold text-xl tracking-tight text-gray-900 dark:text-white">GreeneryTracker</span>
                    </a>
                </div>

                <!-- Desktop Menu -->
                <div class="hidden md:flex md:items-center md:space-x-8">
                    <a href="{{ route('home') }}" class="font-medium text-gray-600 hover:text-greenery-600 dark:text-gray-300 dark:hover:text-greenery-400 transition">Home</a>
                    <a href="{{ route('events.index') }}" class="font-medium text-gray-600 hover:text-greenery-600 dark:text-gray-300 dark:hover:text-greenery-400 transition">Events</a>
                    
                    @auth
                        @if(auth()->user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="font-medium text-gray-600 hover:text-greenery-600 dark:text-gray-300 dark:hover:text-greenery-400 transition">Admin</a>
                        @elseif(auth()->user()->isProposer())
                            <a href="{{ route('proposer.events.index') }}" class="font-medium text-gray-600 hover:text-greenery-600 dark:text-gray-300 dark:hover:text-greenery-400 transition">My Events</a>
                        @else
                            <a href="{{ route('dashboard') }}" class="font-medium text-gray-600 hover:text-greenery-600 dark:text-gray-300 dark:hover:text-greenery-400 transition">Dashboard</a>
                        @endif
                        
                        <div class="relative" x-data="{ open: false }" @click.away="open = false">
                            <button @click="open = !open" class="flex items-center gap-2 text-sm font-medium text-gray-700 dark:text-gray-200 hover:text-greenery-600 focus:outline-none transition">
                                <img class="h-8 w-8 rounded-full border-2 border-greenery-500 object-cover" src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=22c55e&color=fff" alt="">
                                <span>{{ explode(' ', auth()->user()->name)[0] }}</span>
                                <i data-lucide="chevron-down" class="w-4 h-4"></i>
                            </button>
                            <div x-show="open" x-transition:enter="transition ease-out duration-100" x-transition:enter-start="transform opacity-0 scale-95" x-transition:enter-end="transform opacity-100 scale-100" x-transition:leave="transition ease-in duration-75" x-transition:leave-start="transform opacity-100 scale-100" x-transition:leave-end="transform opacity-0 scale-95" class="absolute right-0 mt-2 w-48 rounded-xl shadow-lg bg-white dark:bg-gray-800 ring-1 ring-black ring-opacity-5 py-1 focus:outline-none" x-cloak>
                                <div class="px-4 py-2 border-b dark:border-gray-700">
                                    <p class="text-sm font-medium text-gray-900 dark:text-white truncate">{{ auth()->user()->name }}</p>
                                    <p class="text-xs text-gray-500 dark:text-gray-400 truncate">{{ auth()->user()->email }}</p>
                                </div>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50 dark:hover:bg-gray-700 transition">Sign out</button>
                                </form>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="font-medium text-gray-600 hover:text-greenery-600 dark:text-gray-300 dark:hover:text-greenery-400 transition">Log in</a>
                        <a href="{{ route('register') }}" class="inline-flex items-center justify-center px-5 py-2 border border-transparent text-sm font-medium rounded-full text-white bg-greenery-600 hover:bg-greenery-700 shadow-md hover:shadow-lg transform hover:-translate-y-0.5 transition-all duration-200">Get Started</a>
                    @endauth

                    <!-- Theme Toggle -->
                    <button @click="darkMode = !darkMode" class="p-2 text-gray-500 hover:text-greenery-600 dark:text-gray-400 dark:hover:text-greenery-400 focus:outline-none transition rounded-full hover:bg-gray-100 dark:hover:bg-gray-800">
                        <i data-lucide="moon" x-show="!darkMode" class="w-5 h-5"></i>
                        <i data-lucide="sun" x-show="darkMode" class="w-5 h-5" x-cloak></i>
                    </button>
                </div>

                <!-- Mobile menu button -->
                <div class="flex items-center md:hidden gap-4">
                    <button @click="darkMode = !darkMode" class="p-2 text-gray-500 dark:text-gray-400">
                        <i data-lucide="moon" x-show="!darkMode" class="w-5 h-5"></i>
                        <i data-lucide="sun" x-show="darkMode" class="w-5 h-5" x-cloak></i>
                    </button>
                    <button @click="mobileMenuOpen = !mobileMenuOpen" class="text-gray-500 hover:text-greenery-600 focus:outline-none">
                        <i data-lucide="menu" x-show="!mobileMenuOpen" class="w-6 h-6"></i>
                        <i data-lucide="x" x-show="mobileMenuOpen" class="w-6 h-6" x-cloak></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div x-show="mobileMenuOpen" x-collapse class="md:hidden glass border-t border-gray-200 dark:border-gray-700" x-cloak>
            <div class="px-2 pt-2 pb-3 space-y-1 sm:px-3">
                <a href="{{ route('home') }}" class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:text-greenery-600 hover:bg-gray-50 dark:text-gray-300 dark:hover:bg-gray-800">Home</a>
                <a href="{{ route('events.index') }}" class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:text-greenery-600 hover:bg-gray-50 dark:text-gray-300 dark:hover:bg-gray-800">Events</a>
                @auth
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="block w-full text-left px-3 py-2 rounded-md text-base font-medium text-red-600 hover:bg-red-50 dark:hover:bg-gray-800">Sign out</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:text-greenery-600 hover:bg-gray-50 dark:text-gray-300 dark:hover:bg-gray-800">Log in</a>
                    <a href="{{ route('register') }}" class="block px-3 py-2 rounded-md text-base font-medium text-greenery-600 hover:bg-gray-50 dark:hover:bg-gray-800">Get Started</a>
                @endauth
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="min-h-screen pt-20 flex flex-col">
        <!-- Flash Messages -->
        @if (session('success') || session('error') || session('info'))
            <div class="container mx-auto px-4 mt-4 z-40 relative" x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)" x-transition.duration.500ms>
                @if(session('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-xl relative shadow-sm flex items-center gap-3">
                        <i data-lucide="check-circle" class="w-5 h-5"></i>
                        <span class="block sm:inline">{{ session('success') }}</span>
                        <button @click="show = false" class="absolute top-0 bottom-0 right-0 px-4 py-3"><i data-lucide="x" class="w-4 h-4"></i></button>
                    </div>
                @endif
                @if(session('error'))
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-xl relative shadow-sm flex items-center gap-3">
                        <i data-lucide="alert-circle" class="w-5 h-5"></i>
                        <span class="block sm:inline">{{ session('error') }}</span>
                        <button @click="show = false" class="absolute top-0 bottom-0 right-0 px-4 py-3"><i data-lucide="x" class="w-4 h-4"></i></button>
                    </div>
                @endif
                @if(session('info'))
                    <div class="bg-blue-100 border border-blue-400 text-blue-700 px-4 py-3 rounded-xl relative shadow-sm flex items-center gap-3">
                        <i data-lucide="info" class="w-5 h-5"></i>
                        <span class="block sm:inline">{{ session('info') }}</span>
                        <button @click="show = false" class="absolute top-0 bottom-0 right-0 px-4 py-3"><i data-lucide="x" class="w-4 h-4"></i></button>
                    </div>
                @endif
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-white dark:bg-gray-900 border-t border-gray-200 dark:border-gray-800 pt-16 pb-8 mt-auto">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-12">
                <div class="col-span-1 md:col-span-1">
                    <a href="{{ route('home') }}" class="flex items-center gap-2 mb-4">
                        <div class="bg-greenery-500 text-white p-1.5 rounded-lg shadow-sm">
                            <i data-lucide="leaf" class="w-5 h-5"></i>
                        </div>
                        <span class="font-heading font-bold text-lg text-gray-900 dark:text-white">GreeneryTracker</span>
                    </a>
                    <p class="text-gray-500 dark:text-gray-400 text-sm leading-relaxed mb-6">Empowering communities to organize, track, and sustain tree plantation initiatives for a greener tomorrow.</p>
                    <div class="flex space-x-4">
                        <a href="#" class="text-gray-400 hover:text-greenery-500 transition"><i data-lucide="twitter" class="w-5 h-5"></i></a>
                        <a href="#" class="text-gray-400 hover:text-greenery-500 transition"><i data-lucide="facebook" class="w-5 h-5"></i></a>
                        <a href="#" class="text-gray-400 hover:text-greenery-500 transition"><i data-lucide="instagram" class="w-5 h-5"></i></a>
                    </div>
                </div>
                
                <div>
                    <h3 class="text-sm font-bold text-gray-900 dark:text-white uppercase tracking-wider mb-4">Platform</h3>
                    <ul class="space-y-3 text-sm text-gray-500 dark:text-gray-400">
                        <li><a href="{{ route('events.index') }}" class="hover:text-greenery-500 transition">Explore Events</a></li>
                        <li><a href="#" class="hover:text-greenery-500 transition">How it Works</a></li>
                        <li><a href="#" class="hover:text-greenery-500 transition">Impact Stats</a></li>
                        <li><a href="#" class="hover:text-greenery-500 transition">Leaderboard</a></li>
                    </ul>
                </div>

                <div>
                    <h3 class="text-sm font-bold text-gray-900 dark:text-white uppercase tracking-wider mb-4">Community</h3>
                    <ul class="space-y-3 text-sm text-gray-500 dark:text-gray-400">
                        <li><a href="#" class="hover:text-greenery-500 transition">For Organizers</a></li>
                        <li><a href="#" class="hover:text-greenery-500 transition">For Volunteers</a></li>
                        <li><a href="#" class="hover:text-greenery-500 transition">Guidelines</a></li>
                        <li><a href="#" class="hover:text-greenery-500 transition">Success Stories</a></li>
                    </ul>
                </div>

                <div>
                    <h3 class="text-sm font-bold text-gray-900 dark:text-white uppercase tracking-wider mb-4">Legal</h3>
                    <ul class="space-y-3 text-sm text-gray-500 dark:text-gray-400">
                        <li><a href="#" class="hover:text-greenery-500 transition">Privacy Policy</a></li>
                        <li><a href="#" class="hover:text-greenery-500 transition">Terms of Service</a></li>
                        <li><a href="#" class="hover:text-greenery-500 transition">Cookie Policy</a></li>
                        <li><a href="#" class="hover:text-greenery-500 transition">Contact Us</a></li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-gray-200 dark:border-gray-800 pt-8 flex flex-col md:flex-row justify-between items-center">
                <p class="text-sm text-gray-400">&copy; {{ date('Y') }} Greenery Tracker. All rights reserved.</p>
                <p class="text-sm text-gray-400 flex items-center mt-4 md:mt-0">
                    Made with <i data-lucide="heart" class="w-4 h-4 mx-1 text-red-500 fill-current"></i> for the planet
                </p>
            </div>
        </div>
    </footer>

    <!-- AOS JS -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            once: true,
            duration: 800,
            offset: 50,
            easing: 'ease-out-cubic',
        });
        lucide.createIcons();
    </script>
    @stack('scripts')
</body>
</html>
