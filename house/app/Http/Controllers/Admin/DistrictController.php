<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\District;

class DistrictController extends Controller
{
    public function index()
    {
        $districts = District::all();
        return view('admin.districts.index', compact('districts'));
    }

    public function create()
    {
        return view('admin.districts.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
        
        ],[

            'name.required' => 'Ismni kiriting',
            'name.max' => "Ism ko'pibilan 255ta harfdan iborat bo'lishi kerak",
        
        ]);

        District::create($data);

        return redirect()->route('admin.districts.index')->with('success', 'Tuman qo‘shildi!');
    }

    public function edit(District $district)
    {
        return view('admin.districts.edit', compact('district'));
    }

    public function update(Request $request, District $district)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
        ],[

            'name.required' => 'Ismni kiriting',
            'name.max' => "Ism ko'pibilan 255ta harfdan iborat bo'lishi kerak",
        
        ]);

        $district->update($data);

        return redirect()->route('admin.districts.index')->with('success', 'Tuman yangilandi!');
    }

    public function destroy(District $district)
    {
        $district->delete();
        return back()->with('success', 'Tuman o‘chirildi!');
    }
}
