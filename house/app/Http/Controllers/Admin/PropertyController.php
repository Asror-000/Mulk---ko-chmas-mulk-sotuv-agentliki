<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Property;
use App\Models\Agent;
use App\Models\User;
use Illuminate\Http\Request;

class PropertyController extends Controller
{
    // 1) Barcha e’lonlarni chiqarish
    public function index()
    {
        $properties = Property::with('images')->latest()->get();

        return view('admin.properties.index', compact('properties'));
    }

    // 2) Tasdiqlash
public function approve($id)
{
    $property = Property::findOrFail($id);
    $property->status = 'approved';
    $property->save();

    return back()->with('success', 'E’lon tasdiqlandi!');
}

public function reject($id)
{
    $property = Property::findOrFail($id);
    $property->status = 'rejected';
    $property->save();

    return back()->with('success', 'E’lon rad etildi.');
}


public function pending()
{
    $properties = Property::where('status', 'pending')->get();
    $agents = Agent::all();

    return view('admin.properties.pending', compact('properties', 'agents'));
}

public function assignAgent(Request $request, $id)
{
    $request->validate([
        'agent_id' => 'required|exists:users,id'
    ]);

    $property = Property::findOrFail($id);

    $property->agent_id = $request->agent_id;
    $property->status = 'assigned';
    $property->save();

    return back()->with('success', 'Agent muvaffaqiyatli tayinlandi!');
}






}

