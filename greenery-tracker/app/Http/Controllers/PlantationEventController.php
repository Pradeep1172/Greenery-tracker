<?php

namespace App\Http\Controllers;

use App\Models\EventParticipation;
use App\Models\PlantationEvent;
use App\Models\TreeType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
class PlantationEventController extends Controller
{
    public function index(Request $request)
    {
        $query = PlantationEvent::with('proposer')
            ->where('status', PlantationEvent::STATUS_PUBLISHED);

        if ($request->filled('city')) {
            $query->where('city', 'like', '%'.$request->city.'%');
        }

        if ($request->filled('state')) {
            $query->where('state', 'like', '%'.$request->state.'%');
        }

        if ($request->filled('tree_type_id')) {
            $query->where('tree_type_id', $request->tree_type_id);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('planting_date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('planting_date', '<=', $request->date_to);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhere('location_name', 'like', "%{$search}%");
            });
        }

        $events = $query->orderBy('planting_date')->paginate(9)->withQueryString();

        $cities = PlantationEvent::where('status', PlantationEvent::STATUS_PUBLISHED)
            ->distinct()
            ->orderBy('city')
            ->pluck('city');

        $states = PlantationEvent::where('status', PlantationEvent::STATUS_PUBLISHED)
            ->distinct()
            ->orderBy('state')
            ->pluck('state');

        return view('events.index', [
            'events' => $events,
            'treeTypes' => TreeType::all(),
            'cities' => $cities,
            'states' => $states,
            'filters' => $request->only(['city', 'state', 'tree_type_id', 'date_from', 'date_to', 'search']),
        ]);
    }

    public function show(PlantationEvent $event)
    {
        abort_unless($event->isPublished(), 404);

        $event->load(['proposer', 'participations.user', 'treeType', 'feedbacks.user']);

        $userParticipation = auth()->user()
            ? EventParticipation::where('user_id', auth()->id())
                ->where('plantation_event_id', $event->id)
                ->first()
            : null;

        return view('events.show', compact('event', 'userParticipation'));
    }

    public function create()
    {
        return view('events.create', [
            'treeTypes' => TreeType::all(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $this->validateEvent($request);

        if ($request->hasFile('image')) {
            $validated['image_path'] = $request->file('image')->store('events', 'public');
        }

        $request->user()->plantationEvents()->create($validated);

        return redirect()
            ->route('proposer.events.index')
            ->with('success', 'Plantation event created successfully.');
    }

    public function proposerIndex()
    {
        $events = auth()->user()
            ->plantationEvents()
            ->withCount(['participations as participants_count' => function ($q) {
                $q->where('status', EventParticipation::STATUS_CONFIRMED);
            }])
            ->latest()
            ->paginate(10);

        return view('events.proposer-index', compact('events'));
    }

    public function edit(PlantationEvent $event)
    {
        $this->authorizeEvent($event);

        return view('events.edit', [
            'event' => $event,
            'treeTypes' => TreeType::all(),
        ]);
    }

    public function update(Request $request, PlantationEvent $event)
    {
        $this->authorizeEvent($event);

        $validated = $this->validateEvent($request, $event);

        if ($request->hasFile('image')) {
            if ($event->image_path) {
                Storage::disk('public')->delete($event->image_path);
            }
            $validated['image_path'] = $request->file('image')->store('events', 'public');
        }

        $event->update($validated);

        return redirect()
            ->route('proposer.events.index')
            ->with('success', 'Event updated successfully.');
    }

    public function destroy(PlantationEvent $event)
    {
        $this->authorizeEvent($event);
        if ($event->image_path) {
            Storage::disk('public')->delete($event->image_path);
        }
        $event->delete();

        return redirect()
            ->route('proposer.events.index')
            ->with('success', 'Event deleted successfully.');
    }

    public function join(Request $request, PlantationEvent $event)
    {
        abort_unless($event->isPublished(), 404);
        abort_unless(auth()->user()->isCitizen(), 403);

        if (! $event->hasCapacity()) {
            return back()->with('error', 'This event has reached maximum participants.');
        }

        $existing = EventParticipation::where('user_id', auth()->id())
            ->where('plantation_event_id', $event->id)
            ->first();

        if ($existing && $existing->status === EventParticipation::STATUS_CONFIRMED) {
            return back()->with('info', 'You are already registered for this event.');
        }

        EventParticipation::updateOrCreate(
            [
                'user_id' => auth()->id(),
                'plantation_event_id' => $event->id,
            ],
            [
                'status' => EventParticipation::STATUS_CONFIRMED,
                'notes' => $request->input('notes'),
            ]
        );

        auth()->user()->notify(new \App\Notifications\EventJoinedNotification($event));

        return back()->with('success', 'You have joined this plantation event!');
    }

    public function leave(PlantationEvent $event)
    {
        EventParticipation::where('user_id', auth()->id())
            ->where('plantation_event_id', $event->id)
            ->update(['status' => EventParticipation::STATUS_CANCELLED]);

        return back()->with('success', 'You have left this event.');
    }

    protected function validateEvent(Request $request, ?PlantationEvent $event = null): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:5000'],
            'location_name' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:100'],
            'state' => ['required', 'string', 'max:100'],
            'tree_type_id' => ['required', 'exists:tree_types,id'],
            'trees_count' => ['required', 'integer', 'min:1', 'max:100000'],
            'planting_date' => [
                'required',
                'date',
                ...($event ? [] : ['after_or_equal:today']),
            ],
            'planting_time' => ['nullable', 'date_format:H:i'],
            'status' => ['required', Rule::in([PlantationEvent::STATUS_PUBLISHED, PlantationEvent::STATUS_CANCELLED])],
            'max_participants' => ['nullable', 'integer', 'min:1', 'max:10000'],
            'contact_phone' => ['nullable', 'string', 'max:20'],
            'contact_email' => ['nullable', 'email', 'max:255'],
            'image' => ['nullable', 'image', 'max:2048'],
        ]);
    }

    protected function authorizeEvent(PlantationEvent $event): void
    {
        abort_unless($event->user_id === auth()->id(), 403);
    }
}
