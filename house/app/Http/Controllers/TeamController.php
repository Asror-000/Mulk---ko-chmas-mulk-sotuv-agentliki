<?php

namespace App\Http\Controllers;

use App\Models\Team;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TeamController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $teams = Team::all();
        return view('admin.teams.index',compact('teams'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $teams = Team::all();
        return view('admin.teams.create',compact('teams'));
    }

    /**
     * Store a newly created resource in storage.
     */
public function store(Request $request)
{
    $requestData = $request->validate([
        'name' => 'required|min:2|max:30',
        'title' => 'required|min:2|max:50',
        'description' => 'required|min:20|max:220',
        'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
    ], [
        'name.required' => 'Ismni kiriting',
        'name.min' => "Ism kamida 2 ta harfdan iborat bo‘lishi kerak",
        'name.max' => "Ism ko‘pi bilan 30 ta harfdan iborat bo‘lishi kerak",

        'title.required' => 'Ish nomini kiriting',
        'title.min' => "Ish kamida 2 ta harfdan iborat bo‘lishi kerak",
        'title.max' => "Ish ko‘pi bilan 50 ta harfdan iborat bo‘lishi kerak",

        'description.required' => 'Izoh kiriting',
        'description.min' => "Izoh kamida 20 ta belgidan iborat bo‘lishi kerak",
        'description.max' => "Izoh ko‘pi bilan 220 ta belgidan iborat bo‘lishi kerak",

        'image.required' => 'Rasm yuklash majburiy',
        'image.image' => 'Fayl rasm bo‘lishi kerak',
        'image.mimes' => 'Rasm faqat jpg, jpeg, png yoki webp formatda bo‘lishi kerak',
        'image.max' => 'Rasm hajmi 2 MB dan oshmasligi kerak',
    ]);

    if ($request->hasFile('image')) {
        $requestData['image'] = $request->file('image')
            ->store('property_images', 'public');
    }

    Team::create($requestData);

    return redirect()
        ->route('admin.teams.index')
        ->with('success', 'Ishchi muvaffaqiyatli qo‘shildi');
}


    /**
     * Display the specified resource.
     */
    public function show(Team $team)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Team $team)
    {
        return view('admin.teams.edit',compact('team'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Team $team)
    {
        $requestData = $request->validate([
            'name' => 'required|min:2|max:30',
            'title' => 'required|min:2|max:50',
            'description' => 'required|min:20|max:220',
            'image' => 'image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'name.required' => 'Ismni kiriting',
            'name.min' => "Ism kamida 2 ta harfdan iborat bo‘lishi kerak",
            'name.max' => "Ism ko‘pi bilan 30 ta harfdan iborat bo‘lishi kerak",

            'title.required' => 'Ish nomini kiriting',
            'title.min' => "Ish kamida 2 ta harfdan iborat bo‘lishi kerak",
            'title.max' => "Ish ko‘pi bilan 50 ta harfdan iborat bo‘lishi kerak",

            'description.required' => 'Izoh kiriting',
            'description.min' => "Izoh kamida 20 ta belgidan iborat bo‘lishi kerak",
            'description.max' => "Izoh ko‘pi bilan 220 ta belgidan iborat bo‘lishi kerak",

            'image.image' => 'Fayl rasm bo‘lishi kerak',
            'image.mimes' => 'Rasm faqat jpg, jpeg, png yoki webp formatda bo‘lishi kerak',
            'image.max' => 'Rasm hajmi 2 MB dan oshmasligi kerak',
        ]);

        
        if ($request->hasFile('image')) {

            // Eski rasmni o'chirish (agar mavjud bo'lsa)
            if (!empty($property->image) && Storage::disk('public')->exists($property->image)) {
                Storage::disk('public')->delete($property->image);
            }

            // Yangi rasmni saqlash
            $requestData['image'] = $request->file('image')->store(
                'property_images',
                'public'
            );
        }

        $team->update($requestData);

        return redirect()->route('admin.teams.index')->with('success', 'Team muvaffaqiyatli tahrirlandi');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Team $team)
    {
        $team->delete();

        return back()->with('success', 'Team muvaffaqiyatli ochirildi');;
    }
}
