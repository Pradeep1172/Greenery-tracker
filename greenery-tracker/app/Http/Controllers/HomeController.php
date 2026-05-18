<?php

namespace App\Http\Controllers;

use App\Models\PlantationEvent;
use App\Models\User;

class HomeController extends Controller
{
    public function index()
    {
        $stats = [
            'events' => PlantationEvent::where('status', PlantationEvent::STATUS_PUBLISHED)->count(),
            'proposers' => User::where('role', User::ROLE_PROPOSER)->where('status', User::STATUS_APPROVED)->count(),
            'citizens' => User::where('role', User::ROLE_CITIZEN)->where('status', User::STATUS_APPROVED)->count(),
        ];

        $upcomingEvents = PlantationEvent::with('proposer')
            ->where('status', PlantationEvent::STATUS_PUBLISHED)
            ->where('planting_date', '>=', now()->toDateString())
            ->orderBy('planting_date')
            ->limit(3)
            ->get();

        return view('home', compact('stats', 'upcomingEvents'));
    }
}
