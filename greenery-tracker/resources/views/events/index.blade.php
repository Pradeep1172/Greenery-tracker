@extends('layouts.app')
@section('title', 'Plantation Events')

@section('content')
<div class="container mx-auto px-4 sm:px-6 lg:px-8 py-8 lg:py-12">
    <!-- Header -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-end gap-4 mb-8" data-aos="fade-down">
        <div>
            <h1 class="text-3xl font-heading font-extrabold text-gray-900 dark:text-white mb-2">Plantation Events</h1>
            <p class="text-gray-600 dark:text-gray-400">Discover and join upcoming tree plantation drives near you.</p>
        </div>
        @if(auth()->check() && auth()->user()->isProposer())
            <a href="{{ route('proposer.events.create') }}" class="inline-flex items-center justify-center px-5 py-2.5 border border-transparent text-sm font-medium rounded-xl text-white bg-greenery-600 hover:bg-greenery-700 shadow-sm transition-colors">
                <i data-lucide="plus" class="w-4 h-4 mr-2"></i> Create Event
            </a>
        @endif
    </div>

    <div class="flex flex-col lg:flex-row gap-8">
        <!-- Filter Sidebar -->
        <div class="w-full lg:w-1/4" data-aos="fade-right">
            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 p-6 sticky top-24">
                <h3 class="text-lg font-bold text-gray-900 dark:text-white flex items-center mb-6">
                    <i data-lucide="filter" class="w-5 h-5 mr-2 text-greenery-500"></i> Filters
                </h3>
                
                <form method="GET" action="{{ route('events.index') }}" class="space-y-5" x-data>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Search</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i data-lucide="search" class="h-4 w-4 text-gray-400"></i>
                            </div>
                            <input type="text" name="search" value="{{ $filters['search'] ?? '' }}" placeholder="Title or location..." class="block w-full pl-9 pr-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-greenery-500 focus:border-greenery-500 bg-white dark:bg-gray-700 text-gray-900 dark:text-white sm:text-sm">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">City</label>
                        <input type="text" name="city" value="{{ $filters['city'] ?? '' }}" list="cityList" class="block w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-greenery-500 focus:border-greenery-500 bg-white dark:bg-gray-700 text-gray-900 dark:text-white sm:text-sm">
                        <datalist id="cityList">
                            @foreach($cities as $city)
                                <option value="{{ $city }}">
                            @endforeach
                        </datalist>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">State</label>
                        <input type="text" name="state" value="{{ $filters['state'] ?? '' }}" list="stateList" class="block w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-greenery-500 focus:border-greenery-500 bg-white dark:bg-gray-700 text-gray-900 dark:text-white sm:text-sm">
                        <datalist id="stateList">
                            @foreach($states as $state)
                                <option value="{{ $state }}">
                            @endforeach
                        </datalist>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Tree Type</label>
                        <select name="tree_type_id" class="block w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-greenery-500 focus:border-greenery-500 bg-white dark:bg-gray-700 text-gray-900 dark:text-white sm:text-sm">
                            <option value="">All Types</option>
                            @foreach($treeTypes as $type)
                                <option value="{{ $type->id }}" @selected(($filters['tree_type_id'] ?? '') == $type->id)>{{ $type->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1">Date From</label>
                            <input type="date" name="date_from" value="{{ $filters['date_from'] ?? '' }}" class="block w-full px-2 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-greenery-500 focus:border-greenery-500 bg-white dark:bg-gray-700 text-gray-900 dark:text-white text-xs">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1">Date To</label>
                            <input type="date" name="date_to" value="{{ $filters['date_to'] ?? '' }}" class="block w-full px-2 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-greenery-500 focus:border-greenery-500 bg-white dark:bg-gray-700 text-gray-900 dark:text-white text-xs">
                        </div>
                    </div>

                    <div class="pt-2 flex flex-col gap-2">
                        <button type="submit" class="w-full flex justify-center py-2.5 px-4 border border-transparent rounded-lg shadow-sm text-sm font-medium text-white bg-greenery-600 hover:bg-greenery-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-greenery-500 transition-colors">
                            Apply Filters
                        </button>
                        <a href="{{ route('events.index') }}" class="w-full flex justify-center py-2.5 px-4 border border-gray-300 dark:border-gray-600 rounded-lg shadow-sm text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700 focus:outline-none transition-colors">
                            Clear
                        </a>
                    </div>
                </form>
            </div>
        </div>

        <!-- Main Content -->
        <div class="w-full lg:w-3/4">
            @if($events->isEmpty())
                <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 p-12 text-center" data-aos="fade-up">
                    <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-gray-100 dark:bg-gray-700 mb-4 text-gray-400">
                        <i data-lucide="trees" class="w-8 h-8"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2">No events found</h3>
                    <p class="text-gray-500 dark:text-gray-400 mb-6">Try adjusting your filters or check back later for new plantation drives.</p>
                    <a href="{{ route('events.index') }}" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-lg text-greenery-700 bg-greenery-100 hover:bg-greenery-200 dark:bg-greenery-900/30 dark:text-greenery-400 transition-colors">
                        Clear all filters
                    </a>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
                    @foreach($events as $event)
                        @include('events.partials.card', ['event' => $event, 'delay' => $loop->index * 50])
                    @endforeach
                </div>
                
                <div class="mt-10">
                    {{ $events->links('pagination::tailwind') }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
