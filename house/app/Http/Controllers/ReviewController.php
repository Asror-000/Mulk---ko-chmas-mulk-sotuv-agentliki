<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Review;
use Illuminate\Support\Facades\Auth;
class ReviewController extends Controller
{

    public function reviewIndex(){
        $reviews = Review::all();
        return view('admin.reviews.index',compact('reviews'));
    }
     
     public function store(Request $request)
    {
        $request->validate([
            'description' => 'required|min:5|max:500',
        
        ],[
            
            'description.required' => 'Izoh kiriting',
            'description.min' => "Izoh kamida 5ta belgilardan iborat bo'lishi kerak",
            'description.max' => "Izoh ko'pi bilan 500ta belgilardan iborat bo'lishi kerak",
            
        
        ]);

        Review::create([
            'user_id'     => Auth::id(),
            'name'        => Auth::user()->name,
            'avatar'      => Auth::user()->avatar ?? null,
            'description' => $request->description,
        ]);

        return back()->with('success', 'Otziv yuborildi');
    }

    
    public function destroy(Review $review)
    {
        $review->delete();
        return back()->with("success", "Otziv o'chirildi!");
    }
}
