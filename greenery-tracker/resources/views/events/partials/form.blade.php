<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <div class="md:col-span-2">
        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Event Title</label>
        <input type="text" name="title" value="{{ old('title', $event?->title ?? '') }}" class="block w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-greenery-500 focus:border-greenery-500 bg-white dark:bg-gray-700 text-gray-900 dark:text-white sm:text-sm @error('title') border-red-500 @enderror" required>
        @error('title')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
    </div>

    <div class="md:col-span-2">
        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Description</label>
        <textarea name="description" rows="4" class="block w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-greenery-500 focus:border-greenery-500 bg-white dark:bg-gray-700 text-gray-900 dark:text-white sm:text-sm @error('description') border-red-500 @enderror" required>{{ old('description', $event?->description ?? '') }}</textarea>
        @error('description')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
    </div>

    <div class="md:col-span-2">
        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Venue / Location Name</label>
        <input type="text" name="location_name" value="{{ old('location_name', $event?->location_name ?? '') }}" class="block w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-greenery-500 focus:border-greenery-500 bg-white dark:bg-gray-700 text-gray-900 dark:text-white sm:text-sm @error('location_name') border-red-500 @enderror" required>
        @error('location_name')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">City</label>
        <input type="text" name="city" value="{{ old('city', $event?->city ?? auth()->user()->city) }}" class="block w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-greenery-500 focus:border-greenery-500 bg-white dark:bg-gray-700 text-gray-900 dark:text-white sm:text-sm @error('city') border-red-500 @enderror" required>
        @error('city')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">State</label>
        <input type="text" name="state" value="{{ old('state', $event?->state ?? auth()->user()->state) }}" class="block w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-greenery-500 focus:border-greenery-500 bg-white dark:bg-gray-700 text-gray-900 dark:text-white sm:text-sm @error('state') border-red-500 @enderror" required>
        @error('state')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Tree Type</label>
        <select name="tree_type_id" class="block w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-greenery-500 focus:border-greenery-500 bg-white dark:bg-gray-700 text-gray-900 dark:text-white sm:text-sm @error('tree_type_id') border-red-500 @enderror" required>
            <option value="">Select type</option>
            @foreach($treeTypes as $type)
                <option value="{{ $type->id }}" @selected(old('tree_type_id', $event?->tree_type_id ?? '') == $type->id)>{{ $type->name }}</option>
            @endforeach
        </select>
        @error('tree_type_id')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Number of Trees</label>
        <input type="number" name="trees_count" min="1" value="{{ old('trees_count', $event?->trees_count ?? 10) }}" class="block w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-greenery-500 focus:border-greenery-500 bg-white dark:bg-gray-700 text-gray-900 dark:text-white sm:text-sm @error('trees_count') border-red-500 @enderror" required>
        @error('trees_count')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Max Participants (Optional)</label>
        <input type="number" name="max_participants" min="1" value="{{ old('max_participants', $event?->max_participants ?? '') }}" placeholder="Leave blank for unlimited" class="block w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-greenery-500 focus:border-greenery-500 bg-white dark:bg-gray-700 text-gray-900 dark:text-white sm:text-sm @error('max_participants') border-red-500 @enderror">
        @error('max_participants')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Status</label>
        <select name="status" class="block w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-greenery-500 focus:border-greenery-500 bg-white dark:bg-gray-700 text-gray-900 dark:text-white sm:text-sm @error('status') border-red-500 @enderror" required>
            <option value="published" @selected(old('status', $event?->status ?? 'published') === 'published')>Published</option>
            <option value="cancelled" @selected(old('status', $event?->status ?? '') === 'cancelled')>Cancelled</option>
            @if(isset($event))
                <option value="completed" @selected(old('status', $event?->status ?? '') === 'completed')>Completed</option>
            @endif
        </select>
        @error('status')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Planting Date</label>
        <input type="date" name="planting_date" value="{{ old('planting_date', isset($event) ? $event->planting_date->format('Y-m-d') : '') }}" class="block w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-greenery-500 focus:border-greenery-500 bg-white dark:bg-gray-700 text-gray-900 dark:text-white sm:text-sm @error('planting_date') border-red-500 @enderror" required>
        @error('planting_date')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Planting Time (Optional)</label>
        <input type="time" name="planting_time" value="{{ old('planting_time', isset($event) && $event?->planting_time ? \Carbon\Carbon::parse($event?->planting_time)->format('H:i') : '') }}" class="block w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-greenery-500 focus:border-greenery-500 bg-white dark:bg-gray-700 text-gray-900 dark:text-white sm:text-sm @error('planting_time') border-red-500 @enderror">
        @error('planting_time')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
    </div>

    <div class="md:col-span-2">
        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Event Cover Image (Optional)</label>
        <input type="file" name="image" accept="image/*" class="block w-full text-sm text-gray-500 dark:text-gray-400 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-greenery-50 file:text-greenery-700 dark:file:bg-greenery-900/30 dark:file:text-greenery-400 hover:file:bg-greenery-100 dark:hover:file:bg-greenery-900/50 @error('image') border border-red-500 @enderror">
        @error('image')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        @if(isset($event) && $event->image_path)
            <div class="mt-3 relative inline-block rounded-xl overflow-hidden border border-gray-200 dark:border-gray-700">
                <img src="{{ Storage::url($event->image_path) }}" alt="Event Image" class="h-32 w-auto object-cover">
            </div>
        @endif
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Contact Phone (Optional)</label>
        <input type="text" name="contact_phone" value="{{ old('contact_phone', $event?->contact_phone ?? auth()->user()->phone) }}" class="block w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-greenery-500 focus:border-greenery-500 bg-white dark:bg-gray-700 text-gray-900 dark:text-white sm:text-sm @error('contact_phone') border-red-500 @enderror">
        @error('contact_phone')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Contact Email (Optional)</label>
        <input type="email" name="contact_email" value="{{ old('contact_email', $event?->contact_email ?? auth()->user()->email) }}" class="block w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-greenery-500 focus:border-greenery-500 bg-white dark:bg-gray-700 text-gray-900 dark:text-white sm:text-sm @error('contact_email') border-red-500 @enderror">
        @error('contact_email')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
    </div>
</div>
