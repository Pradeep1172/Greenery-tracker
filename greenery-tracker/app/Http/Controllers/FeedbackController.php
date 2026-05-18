<?php

namespace App\Http\Controllers;

use App\Models\PlantationEvent;
use App\Models\Feedback;
use Illuminate\Http\Request;

class FeedbackController extends Controller
{
    public function store(Request $request, PlantationEvent $event)
    {
        abort_unless($event->status === 'completed', 403, 'Feedback can only be provided for completed events.');
        abort_unless(auth()->user()->isCitizen() || auth()->user()->isAdmin(), 403);

        $validated = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'required|string|max:1000',
        ]);

        Feedback::create([
            'user_id' => auth()->id(),
            'plantation_event_id' => $event->id,
            'rating' => $validated['rating'],
            'comment' => $validated['comment'],
        ]);

        return back()->with('success', 'Thank you for your feedback!');
    }
}
