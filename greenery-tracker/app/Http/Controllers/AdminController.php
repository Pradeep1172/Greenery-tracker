<?php

namespace App\Http\Controllers;

use App\Models\PlantationEvent;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'pending_users' => User::where('status', User::STATUS_PENDING)->count(),
            'approved_users' => User::where('status', User::STATUS_APPROVED)->count(),
            'total_events' => PlantationEvent::count(),
            'published_events' => PlantationEvent::where('status', PlantationEvent::STATUS_PUBLISHED)->count(),
        ];

        $pendingUsers = User::where('status', User::STATUS_PENDING)
            ->latest()
            ->limit(10)
            ->get();

        return view('admin.dashboard', compact('stats', 'pendingUsers'));
    }

    public function users(Request $request)
    {
        $query = User::query()->where('role', '!=', User::ROLE_ADMIN);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $users = $query->latest()->paginate(15)->withQueryString();

        return view('admin.users', compact('users'));
    }

    public function approve(User $user)
    {
        abort_if($user->isAdmin(), 403);

        $user->update([
            'status' => User::STATUS_APPROVED,
            'rejection_reason' => null,
        ]);

        $user->notify(new \App\Notifications\AccountApprovedNotification());

        return back()->with('success', "User {$user->name} has been approved.");
    }

    public function reject(Request $request, User $user)
    {
        abort_if($user->isAdmin(), 403);

        $request->validate([
            'rejection_reason' => ['required', 'string', 'max:1000'],
        ]);

        $user->update([
            'status' => User::STATUS_REJECTED,
            'rejection_reason' => $request->rejection_reason,
        ]);

        return back()->with('success', "User {$user->name} has been rejected.");
    }

    public function events()
    {
        $events = PlantationEvent::with('proposer')->latest()->paginate(15);

        return view('admin.events', compact('events'));
    }
}
