<?php

namespace App\Http\Controllers;

use App\Models\Listing;
use App\Models\User;
use Illuminate\Http\Request;

class ListingController extends Controller
{
    public function index()
    {
        $listings = Listing::with(['user','agent'])->get();
        return view('admin.listings.index', compact('listings'));
    }

    public function edit(Listing $listing)
    {
        $agents = User::where('role','agent')->get();
        return view('admin.listings.edit', compact('listing','agents'));
    }

    public function update(Request $request, Listing $listing)
    {
        $request->validate([
            'title'=>'required',
            'location'=>'required',
            'status'=>'required',
            'agent_id'=>'nullable|exists:users,id'
        ]);

        $listing->update($request->only('title','location','status','agent_id'));

        return redirect()->route('admin.listings.index')
                         ->with('success','Listing yangilandi');
    }

    public function destroy(Listing $listing)
    {
        $listing->delete();
        return back()->with('success','Listing o‘chirildi');
    }
}

