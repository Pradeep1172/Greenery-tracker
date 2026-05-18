<div class="group bg-white dark:bg-gray-800 rounded-2xl shadow-sm hover:shadow-xl overflow-hidden transition-all duration-300 transform hover:-translate-y-2 border border-gray-100 dark:border-gray-700 flex flex-col h-full" data-aos="fade-up" data-aos-delay="{{ isset($delay) ? $delay : 0 }}">
    <div class="relative h-48 overflow-hidden">
        <img src="{{ $event->image_path ? Storage::url($event->image_path) : 'https://images.unsplash.com/photo-1542601906990-b4d3fb778b09?ixlib=rb-4.0.3&w=800&q=80' }}" class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-500" alt="{{ $event->title }}">
        <div class="absolute top-4 left-4 flex gap-2">
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-white/90 dark:bg-gray-900/90 text-greenery-600 dark:text-greenery-400 backdrop-blur-sm shadow-sm">
                {{ $event->treeType->name ?? 'Mixed Trees' }}
            </span>
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold {{ $event->status === 'published' ? 'bg-blue-500/90 text-white' : 'bg-gray-500/90 text-white' }} backdrop-blur-sm shadow-sm">
                {{ ucfirst($event->status) }}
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
        
        <div class="mt-auto">
            @if($event->max_participants)
                <div class="mb-4">
                    <div class="flex justify-between text-xs text-gray-500 dark:text-gray-400 mb-1">
                        <span>Participants</span>
                        <span>{{ $event->participantsCount() }} / {{ $event->max_participants }}</span>
                    </div>
                    <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-1.5">
                        <div class="bg-greenery-500 h-1.5 rounded-full" style="width: {{ ($event->participantsCount() / $event->max_participants) * 100 }}%"></div>
                    </div>
                </div>
            @endif
            
            <div class="pt-4 border-t border-gray-100 dark:border-gray-700 flex justify-between items-center">
                <div class="flex items-center gap-2 text-sm text-gray-500 dark:text-gray-400">
                    <i data-lucide="map-pin" class="w-4 h-4 text-greenery-500"></i>
                    <span class="truncate max-w-[120px]">{{ $event->city }}</span>
                </div>
                <a href="{{ route('events.show', $event) }}" class="text-sm font-semibold text-greenery-600 hover:text-greenery-700 dark:text-greenery-400 transition">Details &rarr;</a>
            </div>
        </div>
    </div>
</div>
