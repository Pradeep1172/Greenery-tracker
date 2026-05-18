@extends('layouts.app')
@section('title', $event->title)

@section('content')
<div class="bg-gray-50 dark:bg-gray-900 pb-12 -mt-20 pt-20">
    <!-- Hero Header -->
    <div class="relative w-full h-64 md:h-96">
        <div class="absolute inset-0 bg-gray-900 z-10 opacity-40"></div>
        <img src="{{ $event->image_path ? Storage::url($event->image_path) : 'https://images.unsplash.com/photo-1542601906990-b4d3fb778b09?ixlib=rb-4.0.3&auto=format&fit=crop&w=2000&q=80' }}" alt="{{ $event->title }}" class="w-full h-full object-cover">
        
        <div class="absolute inset-0 z-20 flex flex-col justify-end container mx-auto px-4 sm:px-6 lg:px-8 pb-8" data-aos="fade-up">
            <div class="flex flex-wrap gap-2 mb-4">
                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold bg-white/20 backdrop-blur-md text-white border border-white/30">
                    <i data-lucide="leaf" class="w-4 h-4 mr-1"></i> {{ $event->treeType->name }}
                </span>
                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold {{ $event->status === 'published' ? 'bg-green-500/80' : 'bg-gray-500/80' }} backdrop-blur-md text-white">
                    {{ ucfirst($event->status) }}
                </span>
            </div>
            <h1 class="text-3xl md:text-5xl font-heading font-extrabold text-white mb-2">{{ $event->title }}</h1>
            <p class="text-white/80 flex items-center gap-2 text-lg">
                <i data-lucide="map-pin" class="w-5 h-5"></i> {{ $event->fullLocation() }}
            </p>
        </div>
    </div>

    <div class="container mx-auto px-4 sm:px-6 lg:px-8 -mt-8 relative z-30">
        <div class="flex flex-col lg:flex-row gap-8">
            <!-- Main Content -->
            <div class="w-full lg:w-2/3 space-y-8">
                <!-- Description Card -->
                <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 p-6 sm:p-8" data-aos="fade-up">
                    <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-4">About this Event</h2>
                    <p class="text-gray-600 dark:text-gray-300 leading-relaxed whitespace-pre-line">{{ $event->description }}</p>
                    
                    <div class="mt-8 grid grid-cols-2 md:grid-cols-4 gap-4 border-t border-gray-100 dark:border-gray-700 pt-6">
                        <div>
                            <p class="text-sm text-gray-500 dark:text-gray-400 mb-1">Trees to plant</p>
                            <p class="text-lg font-bold text-gray-900 dark:text-white">{{ number_format($event->trees_count) }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500 dark:text-gray-400 mb-1">Date</p>
                            <p class="text-lg font-bold text-gray-900 dark:text-white">{{ $event->planting_date->format('M d, Y') }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500 dark:text-gray-400 mb-1">Time</p>
                            <p class="text-lg font-bold text-gray-900 dark:text-white">{{ $event->planting_time ? \Carbon\Carbon::parse($event->planting_time)->format('g:i A') : 'TBD' }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500 dark:text-gray-400 mb-1">Volunteers</p>
                            <p class="text-lg font-bold text-gray-900 dark:text-white">{{ $event->participantsCount() }} {{ $event->max_participants ? '/ '.$event->max_participants : '' }}</p>
                        </div>
                    </div>
                </div>

                <!-- Organizer Info -->
                <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 p-6 sm:p-8" data-aos="fade-up">
                    <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-6">Organized By</h3>
                    <div class="flex items-center gap-4 mb-6">
                        <img class="h-16 w-16 rounded-full border border-gray-200 dark:border-gray-600 object-cover" src="https://ui-avatars.com/api/?name={{ urlencode($event->proposer->name) }}&background=22c55e&color=fff" alt="">
                        <div>
                            <p class="text-lg font-bold text-gray-900 dark:text-white">{{ $event->proposer->name }}</p>
                            @if($event->proposer->organization)
                                <p class="text-sm text-greenery-600 dark:text-greenery-400 font-medium">{{ $event->proposer->organization->name }}</p>
                            @endif
                        </div>
                    </div>
                    
                    @if($event->contact_phone || $event->contact_email)
                        <div class="bg-gray-50 dark:bg-gray-700/50 rounded-xl p-4 flex flex-col sm:flex-row gap-4 sm:gap-8">
                            @if($event->contact_phone)
                                <div class="flex items-center gap-2">
                                    <div class="bg-white dark:bg-gray-800 p-2 rounded-lg text-gray-500 dark:text-gray-400">
                                        <i data-lucide="phone" class="w-4 h-4"></i>
                                    </div>
                                    <span class="text-gray-700 dark:text-gray-300">{{ $event->contact_phone }}</span>
                                </div>
                            @endif
                            @if($event->contact_email)
                                <div class="flex items-center gap-2">
                                    <div class="bg-white dark:bg-gray-800 p-2 rounded-lg text-gray-500 dark:text-gray-400">
                                        <i data-lucide="mail" class="w-4 h-4"></i>
                                    </div>
                                    <span class="text-gray-700 dark:text-gray-300">{{ $event->contact_email }}</span>
                                </div>
                            @endif
                        </div>
                    @endif
                </div>

                <!-- Feedback Section -->
                @if($event->status === 'completed' && auth()->check() && (auth()->user()->isCitizen() || auth()->user()->isAdmin()))
                    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 p-6 sm:p-8" data-aos="fade-up">
                        <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-4">Leave Feedback</h3>
                        <form action="{{ route('events.feedback.store', $event) }}" method="POST" class="space-y-4">
                            @csrf
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Rating</label>
                                <select name="rating" class="mt-1 block w-full sm:w-48 pl-3 pr-10 py-2 text-base border-gray-300 dark:border-gray-600 focus:outline-none focus:ring-greenery-500 focus:border-greenery-500 sm:text-sm rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                                    <option value="5">5 - Excellent</option>
                                    <option value="4">4 - Good</option>
                                    <option value="3">3 - Average</option>
                                    <option value="2">2 - Poor</option>
                                    <option value="1">1 - Terrible</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Comment</label>
                                <textarea name="comment" rows="3" required class="shadow-sm focus:ring-greenery-500 focus:border-greenery-500 block w-full sm:text-sm border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white p-3"></textarea>
                            </div>
                            <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-lg shadow-sm text-white bg-greenery-600 hover:bg-greenery-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-greenery-500">
                                Submit Feedback
                            </button>
                        </form>
                    </div>
                @endif

                @if($event->feedbacks->isNotEmpty())
                    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 p-6 sm:p-8" data-aos="fade-up">
                        <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-6">Community Feedback</h3>
                        <div class="space-y-6">
                            @foreach($event->feedbacks as $feedback)
                                <div class="flex gap-4 {{ !$loop->last ? 'border-b border-gray-100 dark:border-gray-700 pb-6' : '' }}">
                                    <img class="h-10 w-10 rounded-full bg-gray-100 flex-shrink-0" src="https://ui-avatars.com/api/?name={{ urlencode($feedback->user->name) }}&background=f3f4f6&color=374151" alt="">
                                    <div class="flex-1">
                                        <div class="flex items-center justify-between mb-1">
                                            <h4 class="text-sm font-bold text-gray-900 dark:text-white">{{ $feedback->user->name }}</h4>
                                            <span class="text-xs text-gray-500 dark:text-gray-400">{{ $feedback->created_at->diffForHumans() }}</span>
                                        </div>
                                        <div class="flex text-amber-400 mb-2">
                                            @for($i = 0; $i < 5; $i++)
                                                @if($i < $feedback->rating)
                                                    <i data-lucide="star" class="w-3.5 h-3.5 fill-current"></i>
                                                @else
                                                    <i data-lucide="star" class="w-3.5 h-3.5 text-gray-300 dark:text-gray-600"></i>
                                                @endif
                                            @endfor
                                        </div>
                                        <p class="text-sm text-gray-600 dark:text-gray-300">{{ $feedback->comment }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            <!-- Sidebar -->
            <div class="w-full lg:w-1/3">
                <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 p-6 sticky top-24" data-aos="fade-left">
                    <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-6">Participate</h3>
                    
                    @if(auth()->check() && auth()->user()->isCitizen())
                        @if($userParticipation && $userParticipation->status === 'confirmed')
                            <div class="bg-green-50 dark:bg-green-900/30 border border-green-200 dark:border-green-800 rounded-xl p-4 mb-6">
                                <div class="flex items-center gap-3">
                                    <i data-lucide="check-circle-2" class="w-5 h-5 text-green-600 dark:text-green-400 flex-shrink-0"></i>
                                    <p class="text-sm text-green-800 dark:text-green-300 font-medium">You are registered for this event.</p>
                                </div>
                            </div>
                            <form action="{{ route('events.leave', $event) }}" method="POST">
                                @csrf
                                <button type="submit" class="w-full flex justify-center py-2.5 px-4 border border-gray-300 dark:border-gray-600 rounded-lg shadow-sm text-sm font-medium text-red-600 bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors" onclick="return confirm('Leave this event?')">
                                    Leave Event
                                </button>
                            </form>
                        @elseif($event->hasCapacity())
                            <form action="{{ route('events.join', $event) }}" method="POST" class="space-y-4">
                                @csrf
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Additional Notes (Optional)</label>
                                    <textarea name="notes" rows="2" class="shadow-sm focus:ring-greenery-500 focus:border-greenery-500 block w-full sm:text-sm border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white p-3" placeholder="Any tools you are bringing, etc."></textarea>
                                </div>
                                <button type="submit" class="w-full flex justify-center items-center py-3 px-4 border border-transparent rounded-lg shadow-sm text-sm font-bold text-white bg-greenery-600 hover:bg-greenery-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-greenery-500 transition-colors transform hover:-translate-y-0.5">
                                    <i data-lucide="user-plus" class="w-4 h-4 mr-2"></i> Join as Volunteer
                                </button>
                            </form>
                        @else
                            <div class="bg-gray-100 dark:bg-gray-700 rounded-xl p-4 text-center">
                                <p class="text-gray-600 dark:text-gray-300 font-medium">This event has reached full capacity.</p>
                            </div>
                        @endif
                    @elseif(auth()->check() && auth()->user()->isProposer())
                        <div class="bg-blue-50 dark:bg-blue-900/30 border border-blue-200 dark:border-blue-800 rounded-xl p-4">
                            <div class="flex items-start gap-3">
                                <i data-lucide="info" class="w-5 h-5 text-blue-600 dark:text-blue-400 flex-shrink-0 mt-0.5"></i>
                                <p class="text-sm text-blue-800 dark:text-blue-300 leading-relaxed">Proposers can view events but need a separate citizen account to join as a volunteer.</p>
                            </div>
                        </div>
                    @else
                        <div class="bg-gray-50 dark:bg-gray-700/50 rounded-xl p-6 text-center border border-gray-200 dark:border-gray-600">
                            <i data-lucide="lock" class="w-8 h-8 mx-auto text-gray-400 mb-3"></i>
                            <p class="text-sm text-gray-600 dark:text-gray-300 mb-4">Please log in to participate in this plantation drive.</p>
                            <a href="{{ route('login') }}" class="inline-flex items-center justify-center w-full py-2 px-4 border border-transparent rounded-lg shadow-sm text-sm font-medium text-white bg-greenery-600 hover:bg-greenery-700">
                                Sign In
                            </a>
                        </div>
                    @endif
                    
                    <div class="mt-6 pt-6 border-t border-gray-100 dark:border-gray-700">
                        <a href="{{ route('events.index') }}" class="flex items-center justify-center text-sm font-medium text-gray-600 hover:text-greenery-600 dark:text-gray-400 dark:hover:text-greenery-400 transition-colors">
                            <i data-lucide="arrow-left" class="w-4 h-4 mr-2"></i> Back to all events
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
