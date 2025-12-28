<?php

namespace App\Http\Controllers;

use App\Models\Ourcontact;
use Illuminate\Http\Request;

class OurcontactController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $ourcontacts = Ourcontact::all();
        return view('admin.ourcontacts.index',compact('ourcontacts'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.ourcontacts.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $requestData = $request->validate([
            'address' => 'required|string|min:6|max:250',
            'insta'   => 'required|string|min:6|max:250',
            'href'    => 'required|string|min:6|max:250',
            'phone'   => [
                'required',
                'regex:/^[0-9]{9}$/'
            ],
        ],[
            'address.required' => 'Joylashuvni kiriting',
            'address.min' => "Joylashuvni kamida 6ta belgidan iborat bo'lishi kerak",
            'address.max' => "Joylashuvni ko'pi bilan 250ta belgidan iborat bo'lishi kerak",
            'phone.required' => 'Telefon raqamni kiriting.',
            'phone.regex' => "Telefon raqamn shu ko'rinishda bolishi kerak masalan: 906667788",
            'insta.required' => 'Instagram akkauntni kiriting',
            'insta.min' => "Instagram kamida 6ta belgidan iborat bo'lishi kerak",
            'insta.max' => "Instagram ko'pi bilan 250ta belgidan iborat bo'lishi kerak",
            'href.required' => 'Instagram manzilni kiriting',
            'href.min' => "Instagram manzil kamida 6ta belgidan iborat bo'lishi kerak",
            'href.max' => "Instagram manzil ko'pi bilan 250ta belgidan iborat bo'lishi kerak",
        ]);

        Ourcontact::create($requestData);

        return redirect()
            ->route('admin.ourcontacts.index')
            ->with('success', "Address qo'shildi");
    }


    /**
     * Display the specified resource.
     */
    public function show(Ourcontact $ourcontact)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Ourcontact $ourcontact)
    {
        return view('admin.ourcontacts.edit',compact('ourcontact'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Ourcontact $ourcontact)
    {
        $requestData = $request->validate([
            'address' => 'required|string|min:6|max:250',
            'insta'   => 'required|string|min:6|max:250',
            'href'    => 'required|string|min:6|max:250',
            'phone'   => [
                'required',
                'regex:/^[0-9]{9}$/'
            ],
        ],[
            'address.required' => 'Joylashuvni kiriting',
            'address.min' => "Joylashuvni kamida 6ta belgidan iborat bo'lishi kerak",
            'address.max' => "Joylashuvni ko'pi bilan 250ta belgidan iborat bo'lishi kerak",
            'phone.required' => 'Telefon raqamni kiriting.',
            'phone.regex' => "Telefon raqamn shu ko'rinishda bolishi kerak masalan: 906667788",
            'insta.required' => 'Instagram akkauntni kiriting',
            'insta.min' => "Instagram kamida 6ta belgidan iborat bo'lishi kerak",
            'insta.max' => "Instagram ko'pi bilan 250ta belgidan iborat bo'lishi kerak",
            'href.required' => 'Instagram manzilni kiriting',
            'href.min' => "Instagram manzil kamida 6ta belgidan iborat bo'lishi kerak",
            'href.max' => "Instagram manzil ko'pi bilan 250ta belgidan iborat bo'lishi kerak",
        ]);

        $ourcontact->update($requestData);

        return redirect()
            ->route('admin.ourcontacts.index')
            ->with('success', "Address o'zgartirildi");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Ourcontact $ourcontact)
    {
        $ourcontact->delete();

        return redirect()
            ->back()
            ->with('success', "Address ochirildi");
    }
}
