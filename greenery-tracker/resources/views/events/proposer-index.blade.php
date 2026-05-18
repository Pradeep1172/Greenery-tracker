@extends('layouts.dashboard')
@section('title', 'My Events')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <p class="text-gray-500 dark:text-gray-400">Manage your plantation drives and track volunteers.</p>
        </div>
        <a href="{{ route('proposer.events.create') }}" class="inline-flex items-center justify-center px-4 py-2 border border-transparent text-sm font-medium rounded-lg text-white bg-greenery-600 hover:bg-greenery-700 shadow-sm transition-colors">
            <i data-lucide="plus" class="w-4 h-4 mr-2"></i> Create Event
        </a>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden" data-aos="fade-up">
        <div class="px-6 py-5 border-b border-gray-100 dark:border-gray-700">
            <h3 class="text-lg font-bold text-gray-900 dark:text-white">Event List</h3>
        </div>
        
        @if($events->isEmpty())
            <div class="p-12 text-center">
                <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-gray-50 dark:bg-gray-700 mb-4 text-gray-400">
                    <i data-lucide="calendar-x" class="w-8 h-8"></i>
                </div>
                <h4 class="text-lg font-medium text-gray-900 dark:text-white mb-2">No events created yet</h4>
                <p class="text-gray-500 dark:text-gray-400 mb-6">Start your first plantation drive today.</p>
                <a href="{{ route('proposer.events.create') }}" class="inline-flex items-center justify-center px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg shadow-sm text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700">
                    Create Event
                </a>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50 dark:bg-gray-700/50">
                            <th class="py-3 px-6 text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Event Details</th>
                            <th class="py-3 px-6 text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Location</th>
                            <th class="py-3 px-6 text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Date</th>
                            <th class="py-3 px-6 text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider text-center">Volunteers</th>
                            <th class="py-3 px-6 text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Status</th>
                            <th class="py-3 px-6 text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                        @foreach($events as $event)
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors">
                                <td class="py-4 px-6">
                                    <div class="flex items-center">
                                        <div class="h-10 w-10 flex-shrink-0 rounded-lg overflow-hidden mr-3">
                                            @if($event->image_path)
                                                <img class="h-full w-full object-cover" src="{{ Storage::url($event->image_path) }}" alt="">
                                            @else
                                                <div class="h-full w-full bg-greenery-100 dark:bg-greenery-900/50 flex items-center justify-center text-greenery-500">
                                                    <i data-lucide="image" class="w-5 h-5"></i>
                                                </div>
                                            @endif
                                        </div>
                                        <div>
                                            <a href="{{ route('events.show', $event) }}" class="text-sm font-bold text-gray-900 dark:text-white hover:text-greenery-600 transition">{{ $event->title }}</a>
                                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">{{ $event->treeType->name }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-4 px-6 text-sm text-gray-600 dark:text-gray-300">
                                    {{ $event->city }}, {{ $event->state }}
                                </td>
                                <td class="py-4 px-6 text-sm text-gray-600 dark:text-gray-300">
                                    {{ $event->planting_date->format('M d, Y') }}
                                </td>
                                <td class="py-4 px-6 text-center text-sm font-medium">
                                    <span class="{{ $event->participants_count >= ($event->max_participants ?? 99999) ? 'text-greenery-600 dark:text-greenery-400' : 'text-gray-600 dark:text-gray-300' }}">
                                        {{ $event->participants_count ?? 0 }}@if($event->max_participants)/{{ $event->max_participants }}@endif
                                    </span>
                                </td>
                                <td class="py-4 px-6">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $event->status === 'published' ? 'bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-400' : ($event->status === 'completed' ? 'bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400' : 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300') }}">
                                        {{ ucfirst($event->status) }}
                                    </span>
                                </td>
                                <td class="py-4 px-6 text-right whitespace-nowrap text-sm font-medium space-x-2">
                                    <a href="{{ route('proposer.events.edit', $event) }}" class="text-greenery-600 hover:text-greenery-900 dark:text-greenery-400 dark:hover:text-greenery-300 inline-flex items-center">
                                        <i data-lucide="edit" class="w-4 h-4 mr-1"></i> Edit
                                    </a>
                                    <form action="{{ route('proposer.events.destroy', $event) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button class="text-red-600 hover:text-red-900 dark:text-red-400 dark:hover:text-red-300 inline-flex items-center ml-2" onclick="return confirm('Delete this event forever?')">
                                            <i data-lucide="trash-2" class="w-4 h-4 mr-1"></i> Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="px-6 py-4 border-t border-gray-100 dark:border-gray-700">
                {{ $events->links('pagination::tailwind') }}
            </div>
        @endif
    </div>
</div>
@endsection
