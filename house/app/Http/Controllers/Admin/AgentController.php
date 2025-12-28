<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Agent;
use App\Models\District;

class AgentController extends Controller
{
public function index()
{
    // Faqat role = 'agent' bo‘lgan userlar
    $agents = \App\Models\User::where('role', 'agent')->get();

    return view('admin.agents.index', compact('agents'));
}


    public function create()
    {
        $districts = District::all();
        return view('admin.agents.create',compact('districts'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'district_id' => 'required|string|max:255',
            'phone' => 'nullable|string|max:30',
        ],[
            
            'name.required' => 'Ismni kiriting',
            'name.max' => "Ism ko'pibilan 255ta harfdan iborat bo'lishi kerak",
            'district_id.required' => 'Ismni kiriting',
        ]);

        Agent::create($data);

        return redirect()->route('admin.agents.index')->with('success', 'Agent qo‘shildi!');
    }

    // Admin\AgentController.php
public function edit($id)
{
    $agent = Agent::findOrFail($id);
    return view('admin.agents.edit', compact('agent'));
}


public function update(Request $request, $id)
{
    $agent = Agent::findOrFail($id);

    $data = $request->validate([
        'name' => 'required|string|max:255',
        'district_id' => 'required|string|max:255',
        'phone' => 'nullable|string|max:30',
    ]);

    $agent->update($data);

    return redirect()->route('admin.agents.index')->with('success', 'Agent yangilandi!');
}

public function destroy($id)
{
    $agent = Agent::findOrFail($id);
    $agent->delete();

    return redirect()->route('admin.agents.index')->with('success', 'Agent o‘chirildi!');
}

}
