<?php

namespace App\Http\Controllers\Agent;

use App\Http\Controllers\Controller;
use App\Models\Property;
use Illuminate\Support\Facades\Auth;

class AgentPropertyController extends Controller
{
    public function index()
    {
        // Faqat agentga biriktirilgan e’lonlar
        $properties = Property::where('agent_id', Auth::id())
                              ->with(['district', 'images'])
                              ->latest()
                              ->get();

        return view('agent.properties.index', compact('properties'));
    }

    public function sold(Property $property)
    {
        if ($property->agent_id != Auth::id()) {
            abort(403);
        }

        $property->status = 'sold';
        $property->save();

        return back()->with('success', 'E’lon sotilgan deb belgilandi!');
    }
}
