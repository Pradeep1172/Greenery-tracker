<?php

namespace App\Http\Controllers;

use App\Models\EventParticipation;
use App\Models\PlantationEvent;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if ($user->isProposer()) {
            $myEvents = PlantationEvent::where('user_id', $user->id)
                ->latest()
                ->limit(5)
                ->get();

            $stats = [
                'total_events' => PlantationEvent::where('user_id', $user->id)->count(),
                'upcoming' => PlantationEvent::where('user_id', $user->id)
                    ->where('planting_date', '>=', now()->toDateString())
                    ->where('status', PlantationEvent::STATUS_PUBLISHED)
                    ->count(),
                'participants' => EventParticipation::whereHas('event', fn ($q) => $q->where('user_id', $user->id))
                    ->where('status', EventParticipation::STATUS_CONFIRMED)
                    ->count(),
            ];

            return view('dashboard.proposer', compact('myEvents', 'stats'));
        }

        $myParticipations = EventParticipation::with('event.proposer')
            ->where('user_id', $user->id)
            ->where('status', EventParticipation::STATUS_CONFIRMED)
            ->latest()
            ->limit(5)
            ->get();

        $upcomingJoined = $myParticipations->filter(
            fn ($p) => $p->event && $p->event->planting_date >= now()->toDateString()
        );

        return view('dashboard.citizen', compact('myParticipations', 'upcomingJoined'));
    }
}
