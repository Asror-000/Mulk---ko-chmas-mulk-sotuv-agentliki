<?php

namespace App\Http\Controllers;

use App\Models\Href;
use Illuminate\Http\Request;

class HrefController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $hrefs = Href::all();   
        return view('admin.hrefs.index',compact('hrefs'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.hrefs.create');
    }
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $requestData = $request->validate([
            'name' => 'required|string|min:3|max:200'
        
        ],[
            'name.required' => 'Ismni kiriting',
            'name.min' => "Ism kamida 3 ta harfdan iborat bo‘lishi kerak",
            'name.max' => "Ism ko‘pi bilan 200 ta harfdan iborat bo‘lishi kerak",
        ]);

        Href::create($requestData);

        return redirect()->route('admin.hrefs.index')->with('success',"Ishtimoiy tarmoq msnzili qo'shildi");
    }

    /**
     * Display the specified resource.
     */
    public function show(href $href)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Href $href)
    {
        return view('admin.hrefs.edit',compact('href'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Href $href)
    {
        $requestData = $request->validate([
            'name' => 'required|string|min:3|max:200'
        ],[
            'name.required' => 'Ismni kiriting',
            'name.min' => "Ism kamida 3 ta harfdan iborat bo‘lishi kerak",
            'name.max' => "Ism ko‘pi bilan 200 ta harfdan iborat bo‘lishi kerak",
        ]);

        $href->update($requestData);

        return redirect()->route('admin.hrefs.index')->with('success',"Ishtimoiy tarmoq msnzili o'zgartirildi");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Href $href)
    {
        $href->delete();

        return redirect()->back()->with('success',"Ishtimoiy tarmoq msnzili o'chirildi");
    }
}
