<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PlantationEvent;
use Illuminate\Http\Request;

class PlantationEventApiController extends Controller
{
    public function index(Request $request)
    {
        $events = PlantationEvent::with('treeType', 'proposer')
            ->where('status', PlantationEvent::STATUS_PUBLISHED)
            ->paginate(15);
            
        return response()->json($events);
    }

    public function show($id)
    {
        $event = PlantationEvent::with('treeType', 'proposer', 'feedbacks')->find($id);
        
        if (!$event) {
            return response()->json(['message' => 'Event not found'], 404);
        }
        
        return response()->json($event);
    }

    public function store(Request $request)
    {
        // For demonstration of API syllabus
        return response()->json(['message' => 'Store method reached via API']);
    }

    public function update(Request $request, $id)
    {
        return response()->json(['message' => 'Update method reached via API']);
    }

    public function destroy($id)
    {
        return response()->json(['message' => 'Destroy method reached via API']);
    }
}
