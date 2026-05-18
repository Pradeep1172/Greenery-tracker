@extends('layouts.app')

@section('content')
<!-- Hero Section -->
<section class="relative overflow-hidden pt-20 pb-32 lg:pt-32 lg:pb-48">
    <div class="absolute inset-0 z-0">
        <div class="absolute inset-0 bg-gradient-to-r from-greenery-50/90 to-white/90 dark:from-gray-900/90 dark:to-gray-800/90 z-10"></div>
        <img src="https://images.unsplash.com/photo-1542601906990-b4d3fb778b09?ixlib=rb-4.0.3&auto=format&fit=crop&w=2000&q=80" alt="Forest" class="w-full h-full object-cover" />
    </div>
    
    <!-- Floating blobs -->
    <div class="absolute top-1/4 right-1/4 w-72 h-72 bg-greenery-300 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-blob z-0 dark:mix-blend-screen"></div>
    <div class="absolute top-1/3 left-1/4 w-72 h-72 bg-emerald-300 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-blob animation-delay-2000 z-0 dark:mix-blend-screen"></div>

    <div class="container mx-auto px-4 sm:px-6 lg:px-8 relative z-20">
        <div class="max-w-3xl mx-auto text-center" data-aos="fade-up" data-aos-duration="1000">
            <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-greenery-100 dark:bg-greenery-900/50 text-greenery-800 dark:text-greenery-200 mb-8 border border-greenery-200 dark:border-greenery-800/50">
                <span class="flex h-2 w-2 relative">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-greenery-400 opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-2 w-2 bg-greenery-500"></span>
                </span>
                <span class="text-sm font-semibold tracking-wide uppercase">Join the movement</span>
            </div>
            
            <h1 class="text-5xl lg:text-7xl font-heading font-extrabold text-gray-900 dark:text-white leading-tight mb-6">
                Plant a Tree, <br/>
                <span class="text-transparent bg-clip-text bg-gradient-to-r from-greenery-500 to-emerald-600">Grow a Legacy</span>
            </h1>
            
            <p class="text-lg lg:text-xl text-gray-600 dark:text-gray-300 mb-10 leading-relaxed max-w-2xl mx-auto">
                Connect with local communities, organize plantation drives, and track your environmental impact. Together, we can restore the planet.
            </p>
            
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ route('events.index') }}" class="inline-flex items-center justify-center px-8 py-4 text-base font-bold rounded-full text-white bg-greenery-600 hover:bg-greenery-700 shadow-lg shadow-greenery-500/30 transform hover:-translate-y-1 transition-all duration-300">
                    Find Events Near You
                    <i data-lucide="arrow-right" class="ml-2 w-5 h-5"></i>
                </a>
                @guest
                <a href="{{ route('register') }}" class="inline-flex items-center justify-center px-8 py-4 text-base font-bold rounded-full text-gray-900 dark:text-white bg-white dark:bg-gray-800 border-2 border-gray-200 dark:border-gray-700 hover:border-greenery-500 dark:hover:border-greenery-500 hover:text-greenery-600 dark:hover:text-greenery-400 shadow-md transform hover:-translate-y-1 transition-all duration-300">
                    Become an Organizer
                </a>
                @endguest
            </div>
        </div>
    </div>
</section>

<!-- Impact Stats Section -->
<section class="py-16 -mt-20 relative z-30">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="glass rounded-3xl shadow-xl p-8 lg:p-12" data-aos="fade-up" data-aos-delay="200">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-center divide-y md:divide-y-0 md:divide-x divide-gray-200 dark:divide-gray-700">
                <div class="pt-8 md:pt-0">
                    <div class="mx-auto w-12 h-12 bg-greenery-100 dark:bg-greenery-900/50 rounded-2xl flex items-center justify-center mb-4 text-greenery-600 dark:text-greenery-400">
                        <i data-lucide="trees" class="w-6 h-6"></i>
                    </div>
                    <h3 class="text-4xl font-heading font-extrabold text-gray-900 dark:text-white mb-2" x-data="{ count: 0 }" x-init="let interval = setInterval(() => { if(count < 15420) count += 150; else { count = 15420; clearInterval(interval); } }, 20)" x-text="count.toLocaleString()">0</h3>
                    <p class="text-gray-500 dark:text-gray-400 font-medium">Trees Planted</p>
                </div>
                <div class="pt-8 md:pt-0">
                    <div class="mx-auto w-12 h-12 bg-blue-100 dark:bg-blue-900/50 rounded-2xl flex items-center justify-center mb-4 text-blue-600 dark:text-blue-400">
                        <i data-lucide="users" class="w-6 h-6"></i>
                    </div>
                    <h3 class="text-4xl font-heading font-extrabold text-gray-900 dark:text-white mb-2" x-data="{ count: 0 }" x-init="let interval = setInterval(() => { if(count < 8900) count += 80; else { count = 8900; clearInterval(interval); } }, 20)" x-text="count.toLocaleString()">0</h3>
                    <p class="text-gray-500 dark:text-gray-400 font-medium">Active Volunteers</p>
                </div>
                <div class="pt-8 md:pt-0">
                    <div class="mx-auto w-12 h-12 bg-amber-100 dark:bg-amber-900/50 rounded-2xl flex items-center justify-center mb-4 text-amber-600 dark:text-amber-400">
                        <i data-lucide="map-pin" class="w-6 h-6"></i>
                    </div>
                    <h3 class="text-4xl font-heading font-extrabold text-gray-900 dark:text-white mb-2" x-data="{ count: 0 }" x-init="let interval = setInterval(() => { if(count < 125) count += 2; else { count = 125; clearInterval(interval); } }, 20)" x-text="count.toLocaleString()">0</h3>
                    <p class="text-gray-500 dark:text-gray-400 font-medium">Cities Covered</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Featured Events -->
<section class="py-20 bg-gray-50 dark:bg-gray-900">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-end mb-12" data-aos="fade-right">
            <div>
                <h2 class="text-3xl md:text-4xl font-heading font-bold text-gray-900 dark:text-white mb-4">Upcoming Drives</h2>
                <p class="text-gray-600 dark:text-gray-400">Join our upcoming plantation events and make a difference.</p>
            </div>
            <a href="{{ route('events.index') }}" class="hidden md:inline-flex items-center text-greenery-600 hover:text-greenery-700 dark:text-greenery-400 font-semibold group">
                View all events
                <i data-lucide="arrow-right" class="ml-1 w-4 h-4 transform group-hover:translate-x-1 transition-transform"></i>
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($featuredEvents ?? [] as $event)
                <div class="group bg-white dark:bg-gray-800 rounded-2xl shadow-sm hover:shadow-xl overflow-hidden transition-all duration-300 transform hover:-translate-y-2 border border-gray-100 dark:border-gray-700 flex flex-col h-full" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
                    <div class="relative h-48 overflow-hidden">
                        <img src="{{ $event->image_path ? Storage::url($event->image_path) : 'https://images.unsplash.com/photo-1542601906990-b4d3fb778b09?ixlib=rb-4.0.3&w=800&q=80' }}" class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-500" alt="{{ $event->title }}">
                        <div class="absolute top-4 left-4">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-white/90 dark:bg-gray-900/90 text-greenery-600 dark:text-greenery-400 backdrop-blur-sm shadow-sm">
                                {{ $event->treeType->name ?? 'Mixed Trees' }}
                            </span>
                        </div>
                    </div>
                    <div class="p-6 flex-grow flex flex-col">
                        <div class="flex items-center gap-2 text-sm text-gray-500 dark:text-gray-400 mb-3">
                            <i data-lucide="calendar" class="w-4 h-4"></i>
                            <span>{{ $event->planting_date->format('M d, Y') }}</span>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2 line-clamp-1"><a href="{{ route('events.show', $event) }}" class="hover:text-greenery-600 transition">{{ $event->title }}</a></h3>
                        <p class="text-gray-600 dark:text-gray-300 text-sm mb-4 line-clamp-2">{{ $event->description }}</p>
                        
                        <div class="mt-auto pt-4 border-t border-gray-100 dark:border-gray-700 flex justify-between items-center">
                            <div class="flex items-center gap-2 text-sm text-gray-500 dark:text-gray-400">
                                <i data-lucide="map-pin" class="w-4 h-4 text-greenery-500"></i>
                                <span class="truncate max-w-[120px]">{{ $event->city }}</span>
                            </div>
                            <a href="{{ route('events.show', $event) }}" class="text-sm font-semibold text-greenery-600 hover:text-greenery-700 dark:text-greenery-400 transition">Details &rarr;</a>
                        </div>
                    </div>
                </div>
            @empty
                <!-- Placeholders for design if no events -->
                @for($i=1; $i<=3; $i++)
                <div class="group bg-white dark:bg-gray-800 rounded-2xl shadow-sm hover:shadow-xl overflow-hidden transition-all duration-300 transform hover:-translate-y-2 border border-gray-100 dark:border-gray-700" data-aos="fade-up" data-aos-delay="{{ $i * 100 }}">
                    <div class="h-48 bg-gray-200 dark:bg-gray-700 animate-pulse"></div>
                    <div class="p-6">
                        <div class="h-4 bg-gray-200 dark:bg-gray-700 rounded w-1/4 mb-4 animate-pulse"></div>
                        <div class="h-6 bg-gray-200 dark:bg-gray-700 rounded w-3/4 mb-4 animate-pulse"></div>
                        <div class="h-4 bg-gray-200 dark:bg-gray-700 rounded w-full mb-2 animate-pulse"></div>
                        <div class="h-4 bg-gray-200 dark:bg-gray-700 rounded w-5/6 mb-6 animate-pulse"></div>
                        <div class="flex justify-between items-center border-t border-gray-100 dark:border-gray-700 pt-4">
                            <div class="h-4 bg-gray-200 dark:bg-gray-700 rounded w-1/3 animate-pulse"></div>
                            <div class="h-4 bg-gray-200 dark:bg-gray-700 rounded w-1/4 animate-pulse"></div>
                        </div>
                    </div>
                </div>
                @endfor
            @endforelse
        </div>
        
        <div class="mt-10 text-center md:hidden">
            <a href="{{ route('events.index') }}" class="inline-flex items-center px-6 py-3 border border-gray-300 dark:border-gray-600 rounded-full text-base font-medium text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-800 transition">
                View all events
            </a>
        </div>
    </div>
</section>

<!-- Tree Categories / Map Section -->
<section class="py-24 bg-white dark:bg-gray-900 relative overflow-hidden">
    <!-- Decorative element -->
    <div class="absolute -left-40 top-40 w-96 h-96 bg-greenery-100 dark:bg-greenery-900/30 rounded-full mix-blend-multiply filter blur-3xl opacity-50 z-0"></div>

    <div class="container mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="flex flex-col lg:flex-row items-center gap-16">
            <div class="w-full lg:w-1/2" data-aos="fade-right">
                <div class="mb-8">
                    <span class="text-greenery-600 dark:text-greenery-400 font-bold tracking-wider uppercase text-sm mb-2 block">Our Impact</span>
                    <h2 class="text-4xl font-heading font-bold text-gray-900 dark:text-white leading-tight mb-6">Mapping a greener future together</h2>
                    <p class="text-lg text-gray-600 dark:text-gray-300 mb-8 leading-relaxed">
                        We partner with community leaders and environmental organizations to strategically plant trees where they are needed most. Explore our interactive map to see active projects and completed forests.
                    </p>
                    
                    <ul class="space-y-4 mb-8">
                        <li class="flex items-start">
                            <div class="flex-shrink-0 w-6 h-6 rounded-full bg-greenery-100 dark:bg-greenery-900 flex items-center justify-center mt-1">
                                <i data-lucide="check" class="w-4 h-4 text-greenery-600 dark:text-greenery-400"></i>
                            </div>
                            <p class="ml-3 text-gray-700 dark:text-gray-300">Over 50+ diverse native tree species planted</p>
                        </li>
                        <li class="flex items-start">
                            <div class="flex-shrink-0 w-6 h-6 rounded-full bg-greenery-100 dark:bg-greenery-900 flex items-center justify-center mt-1">
                                <i data-lucide="check" class="w-4 h-4 text-greenery-600 dark:text-greenery-400"></i>
                            </div>
                            <p class="ml-3 text-gray-700 dark:text-gray-300">Real-time survival tracking and maintenance logs</p>
                        </li>
                        <li class="flex items-start">
                            <div class="flex-shrink-0 w-6 h-6 rounded-full bg-greenery-100 dark:bg-greenery-900 flex items-center justify-center mt-1">
                                <i data-lucide="check" class="w-4 h-4 text-greenery-600 dark:text-greenery-400"></i>
                            </div>
                            <p class="ml-3 text-gray-700 dark:text-gray-300">Community-driven post-plantation care</p>
                        </li>
                    </ul>
                    
                    <a href="#" class="inline-flex items-center text-greenery-600 hover:text-greenery-700 dark:text-greenery-400 font-bold border-b-2 border-greenery-200 hover:border-greenery-600 transition-colors pb-1">
                        Explore the Map <i data-lucide="map" class="ml-2 w-5 h-5"></i>
                    </a>
                </div>
            </div>
            
            <div class="w-full lg:w-1/2" data-aos="fade-left">
                <!-- Interactive Map Placeholder -->
                <div class="relative rounded-3xl overflow-hidden shadow-2xl border-4 border-white dark:border-gray-800 bg-gray-100 dark:bg-gray-800 aspect-[4/3] group cursor-pointer">
                    <img src="https://images.unsplash.com/photo-1524661135-423995f22d0b?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80" class="w-full h-full object-cover opacity-80 group-hover:scale-105 transition-transform duration-700" alt="Map">
                    <div class="absolute inset-0 bg-gradient-to-t from-gray-900/80 via-transparent to-transparent flex flex-col justify-end p-8">
                        <div class="bg-white/90 dark:bg-gray-900/90 backdrop-blur-md p-4 rounded-xl inline-block max-w-sm transform group-hover:-translate-y-2 transition-transform duration-300">
                            <div class="flex items-center gap-3 mb-2">
                                <span class="flex h-3 w-3 relative">
                                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-greenery-400 opacity-75"></span>
                                    <span class="relative inline-flex rounded-full h-3 w-3 bg-greenery-500"></span>
                                </span>
                                <h4 class="font-bold text-gray-900 dark:text-white">Active Project: Central Park</h4>
                            </div>
                            <p class="text-sm text-gray-600 dark:text-gray-400">500 Oak saplings being planted this weekend by 120 volunteers.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action -->
<section class="py-20 relative overflow-hidden">
    <div class="absolute inset-0 bg-greenery-600 dark:bg-greenery-800 z-0"></div>
    <div class="absolute inset-0 opacity-20 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')] z-0"></div>
    
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center" data-aos="zoom-in">
        <h2 class="text-4xl font-heading font-extrabold text-white mb-6">Ready to make a difference?</h2>
        <p class="text-xl text-greenery-100 mb-10 max-w-2xl mx-auto">
            Whether you want to organize a plantation drive or volunteer your time, we provide the tools you need to succeed.
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            @guest
                <a href="{{ route('register') }}" class="px-8 py-4 bg-white text-greenery-700 font-bold rounded-full shadow-lg hover:bg-gray-50 transform hover:-translate-y-1 transition-all duration-300">Create an Account</a>
            @endguest
            <a href="{{ route('events.index') }}" class="px-8 py-4 bg-transparent border-2 border-white text-white font-bold rounded-full hover:bg-white/10 transition-colors duration-300">Browse Events</a>
        </div>
    </div>
</section>
@endsection
