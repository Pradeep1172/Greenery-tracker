@extends('layouts.dashboard')
@section('title', 'Create Event')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden" data-aos="fade-up">
        <div class="px-6 py-5 border-b border-gray-100 dark:border-gray-700">
            <h3 class="text-lg font-bold text-gray-900 dark:text-white">Create Plantation Event</h3>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Share your tree planting initiative with the community.</p>
        </div>
        
        <div class="p-6">
            <form method="POST" action="{{ route('proposer.events.store') }}" enctype="multipart/form-data">
                @csrf
                @include('events.partials.form', ['treeTypes' => $treeTypes])
                
                <div class="mt-8 flex gap-3 pt-6 border-t border-gray-100 dark:border-gray-700">
                    <button type="submit" class="inline-flex justify-center px-6 py-2.5 border border-transparent shadow-sm text-sm font-medium rounded-lg text-white bg-greenery-600 hover:bg-greenery-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-greenery-500 transition-colors">
                        Publish Event
                    </button>
                    <a href="{{ route('proposer.events.index') }}" class="inline-flex justify-center px-6 py-2.5 border border-gray-300 dark:border-gray-600 shadow-sm text-sm font-medium rounded-lg text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
