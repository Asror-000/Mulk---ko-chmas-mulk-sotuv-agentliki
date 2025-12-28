<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\District;
use App\Models\Property;
use App\Models\Team;
use App\Models\Review;

class PageController extends Controller
{

public function homePage()
{
    $properties = Property::with('images')
    ->whereIn('status', ['approved', 'assigned'])
    ->latest()
    ->get();

    $reviews = Review::all();
    
    return view('index', compact('properties','reviews'));
}


    public function servisePage(){
        $reviews = Review::all();

        return view('servise',compact('reviews'));
    }

    public function aboutPage(){
        $teams = Team::all();
        return view('about',compact('teams'));
    }

    public function contactPage(){
        $districts = District::all();
        return view('contact', compact('districts'));
    }

    public function reviewPage(){
        return view('review');
    }

public function houseDetailPage($id)
{
    $property = Property::with(['agent', 'images'])->findOrFail($id);

    return view('houseDetail', compact('property'));
}

}
