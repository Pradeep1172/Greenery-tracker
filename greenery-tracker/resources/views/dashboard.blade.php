@extends('layouts.dashboard')
@section('title', 'My Dashboard')

@section('content')
<div class="space-y-6">
    <!-- Welcome section -->
    <div class="bg-gradient-to-r from-greenery-600 to-greenery-800 rounded-3xl p-8 text-white shadow-lg relative overflow-hidden" data-aos="fade-up">
        <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')] opacity-10"></div>
        <div class="absolute -right-20 -top-20 w-64 h-64 bg-white opacity-10 rounded-full blur-3xl"></div>
        
        <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div>
                <h2 class="text-3xl font-heading font-bold mb-2">Welcome back, {{ explode(' ', auth()->user()->name)[0] }}!</h2>
                <p class="text-greenery-100 max-w-xl">
                    {{ auth()->user()->isPending() ? 'Your account is currently pending approval.' : 'Ready to make an impact today? Check out the latest events or track your past contributions.' }}
                </p>
            </div>
            
            @if(auth()->user()->isPending())
                <div class="bg-white/20 backdrop-blur-md rounded-xl p-4 flex items-center gap-4">
                    <div class="bg-amber-400 text-white rounded-full p-2">
                        <i data-lucide="clock" class="w-6 h-6"></i>
                    </div>
                    <div>
                        <p class="font-bold text-white">Status: Pending</p>
                        <p class="text-sm text-greenery-100">Pending admin review</p>
                    </div>
                </div>
            @else
                <div class="bg-white/20 backdrop-blur-md rounded-xl p-4 flex items-center gap-4">
                    <div class="bg-green-400 text-white rounded-full p-2">
                        <i data-lucide="check-circle" class="w-6 h-6"></i>
                    </div>
                    <div>
                        <p class="font-bold text-white">Status: Approved</p>
                        <p class="text-sm text-greenery-100">Ready to participate</p>
                    </div>
                </div>
            @endif
        </div>
    </div>

    <!-- Main Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Left Column -->
        <div class="lg:col-span-2 space-y-6">
            @if(auth()->user()->isCitizen())
                <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden" data-aos="fade-up" data-aos-delay="100">
                    <div class="px-6 py-5 border-b border-gray-100 dark:border-gray-700 flex justify-between items-center">
                        <h3 class="text-lg font-bold text-gray-900 dark:text-white">My Participations</h3>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-greenery-100 text-greenery-800 dark:bg-greenery-900/30 dark:text-greenery-400">
                            {{ $participations->count() }} total
                        </span>
                    </div>
                    
                    @if($participations->isEmpty())
                        <div class="p-8 text-center">
                            <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-gray-50 dark:bg-gray-700 mb-4">
                                <i data-lucide="calendar" class="w-8 h-8 text-gray-400"></i>
                            </div>
                            <h4 class="text-lg font-medium text-gray-900 dark:text-white mb-2">No events yet</h4>
                            <p class="text-gray-500 dark:text-gray-400 mb-6">You haven't joined any plantation drives.</p>
                            <a href="{{ route('events.index') }}" class="inline-flex items-center justify-center px-4 py-2 border border-transparent text-sm font-medium rounded-lg shadow-sm text-white bg-greenery-600 hover:bg-greenery-700">
                                Browse Events
                            </a>
                        </div>
                    @else
                        <div class="divide-y divide-gray-100 dark:divide-gray-700">
                            @foreach($participations as $participation)
                                <div class="p-6 hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors">
                                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                                        <div class="flex items-start gap-4">
                                            <div class="bg-greenery-100 dark:bg-greenery-900/50 text-greenery-600 dark:text-greenery-400 p-3 rounded-xl flex-shrink-0">
                                                <i data-lucide="calendar-check" class="w-6 h-6"></i>
                                            </div>
                                            <div>
                                                <a href="{{ route('events.show', $participation->event) }}" class="text-lg font-bold text-gray-900 dark:text-white hover:text-greenery-600 dark:hover:text-greenery-400 transition-colors">
                                                    {{ $participation->event->title }}
                                                </a>
                                                <p class="text-sm text-gray-500 dark:text-gray-400 flex items-center gap-1 mt-1">
                                                    <i data-lucide="map-pin" class="w-3.5 h-3.5"></i> {{ $participation->event->city }}, {{ $participation->event->state }}
                                                </p>
                                                <p class="text-sm text-gray-500 dark:text-gray-400 flex items-center gap-1 mt-1">
                                                    <i data-lucide="clock" class="w-3.5 h-3.5"></i> {{ $participation->event->planting_date->format('M d, Y') }}
                                                </p>
                                            </div>
                                        </div>
                                        <div class="flex flex-row sm:flex-col items-center sm:items-end justify-between sm:justify-center gap-2">
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $participation->status === 'confirmed' ? 'bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400' : 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-400' }}">
                                                {{ ucfirst($participation->status) }}
                                            </span>
                                            @if($participation->status === 'confirmed')
                                                <form action="{{ route('events.leave', $participation->event) }}" method="POST">
                                                    @csrf
                                                    <button type="submit" class="text-xs text-red-600 hover:text-red-700 dark:text-red-400 font-medium" onclick="return confirm('Leave this event?')">Cancel</button>
                                                </form>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            @endif

            @if(auth()->user()->isProposer())
                <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 p-6" data-aos="fade-up" data-aos-delay="100">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="text-lg font-bold text-gray-900 dark:text-white">Proposer Quick Actions</h3>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <a href="{{ route('proposer.events.create') }}" class="group flex flex-col items-center justify-center p-6 bg-gray-50 dark:bg-gray-700/50 rounded-xl border-2 border-dashed border-gray-300 dark:border-gray-600 hover:border-greenery-500 hover:bg-greenery-50 dark:hover:bg-gray-700 transition-all">
                            <div class="bg-white dark:bg-gray-800 p-3 rounded-full shadow-sm mb-3 group-hover:scale-110 transition-transform">
                                <i data-lucide="plus" class="w-6 h-6 text-greenery-600"></i>
                            </div>
                            <span class="font-medium text-gray-900 dark:text-white">Create New Event</span>
                        </a>
                        <a href="{{ route('proposer.events.index') }}" class="group flex flex-col items-center justify-center p-6 bg-gray-50 dark:bg-gray-700/50 rounded-xl border-2 border-dashed border-gray-300 dark:border-gray-600 hover:border-blue-500 hover:bg-blue-50 dark:hover:bg-gray-700 transition-all">
                            <div class="bg-white dark:bg-gray-800 p-3 rounded-full shadow-sm mb-3 group-hover:scale-110 transition-transform">
                                <i data-lucide="list" class="w-6 h-6 text-blue-600"></i>
                            </div>
                            <span class="font-medium text-gray-900 dark:text-white">Manage Events</span>
                        </a>
                    </div>
                </div>
            @endif
        </div>

        <!-- Right Column -->
        <div class="space-y-6">
            <!-- Profile Card -->
            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden" data-aos="fade-left">
                <div class="h-24 bg-gradient-to-r from-gray-100 to-gray-200 dark:from-gray-700 dark:to-gray-600"></div>
                <div class="px-6 pb-6 relative">
                    <img class="h-20 w-20 rounded-full border-4 border-white dark:border-gray-800 bg-white object-cover -mt-10 mx-auto mb-4" src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=22c55e&color=fff&size=128" alt="">
                    <div class="text-center">
                        <h4 class="text-lg font-bold text-gray-900 dark:text-white">{{ auth()->user()->name }}</h4>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mb-2">{{ auth()->user()->roleLabel() }}</p>
                        <div class="flex items-center justify-center gap-2 text-sm text-gray-600 dark:text-gray-300 mt-4">
                            <i data-lucide="map-pin" class="w-4 h-4"></i> {{ auth()->user()->city }}, {{ auth()->user()->state }}
                        </div>
                    </div>
                </div>
            </div>

            <!-- Activity Timeline -->
            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 p-6" data-aos="fade-up" data-aos-delay="100">
                <h4 class="text-lg font-bold text-gray-900 dark:text-white mb-6">Recent Activity</h4>
                <div class="relative border-l border-gray-200 dark:border-gray-700 ml-3 space-y-6">
                    <div class="relative pl-6">
                        <span class="absolute -left-1.5 top-1.5 w-3 h-3 rounded-full bg-greenery-500 ring-4 ring-white dark:ring-gray-800"></span>
                        <p class="text-sm font-medium text-gray-900 dark:text-white">Logged in</p>
                        <p class="text-xs text-gray-500 dark:text-gray-400">Just now</p>
                    </div>
                    <div class="relative pl-6">
                        <span class="absolute -left-1.5 top-1.5 w-3 h-3 rounded-full bg-blue-500 ring-4 ring-white dark:ring-gray-800"></span>
                        <p class="text-sm font-medium text-gray-900 dark:text-white">Account created</p>
                        <p class="text-xs text-gray-500 dark:text-gray-400">{{ auth()->user()->created_at->diffForHumans() }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
