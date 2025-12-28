<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\{
    Agent, District, Href, Ourcontact, Property, Team, User
};


class SearchController extends Controller
{
   public function index(Request $request)
{
    $query = $request->input('query');

    $properties = Property::with('images')
    ->where(function ($q) use ($query) {
        $q->where('title', 'like', "%{$query}%")
          ->orWhere('address', 'like', "%{$query}%")
          ->orWhere('description', 'like', "%{$query}%")
          ->orWhere('price', 'like', "%{$query}%");
    })
    ->orWhereHas('district', function ($q) use ($query) {
        $q->where('name', 'like', "%{$query}%");
    })
    ->paginate(10);


    return view('search.results', compact('properties', 'query'));
}


    public function adminIndex(Request $request)
    {
        $q = $request->q;



        if (!$q) return back();

        return view('admin.search', [
            'q' => $q,
            'agents' => Agent::where('name', 'like', "%$q%")->get(),
            'districts' => District::where('name', 'like', "%$q%")->get(),
            'hrefs' => Href::where('name', 'like', "%$q%")->get(),
            'ourcontacts' => Ourcontact::where('phone', 'like', "%$q%")
                ->orWhere('address', 'like', "%$q%")->get(),
            'properties' => Property::where('title', 'like', "%$q%")->get(),
            'teams' => Team::where('name', 'like', "%$q%")->get(),
            'users' => User::where('name', 'like', "%$q%")
                ->orWhere('email', 'like', "%$q%")->get(),
        ]);
    }

}
