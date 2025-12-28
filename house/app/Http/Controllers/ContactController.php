<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Property;
use App\Models\PropertyImage;

class ContactController extends Controller
{
    // Mijoz formini qabul qilish
    public function store(Request $request)
    {
        // === VALIDATSIYA ===
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'district_id' => 'required|exists:districts,id', // eski 'district' o‘rniga
            'description' => 'nullable|string',
            'address' => 'string|min:20|max:300',
            'price' => 'required|integer|min:1',
            'phone' => [
                'required',
                'regex:/^[0-9]{9}$/',
                'max:9'
            ],
            'images'=>'required',
            'images.*' => 'image|mimes:jpg,jpeg,png,webp,gif|max:4096'
        ],
        [
            'title.required' => 'Sarlavha kiritilishi shart.',
            'district_id.required' => 'Tuman nomi majburiy.',
            'price.required' => 'Narx kiritilishi shart.',
            'price.integer' => 'Narx faqat son bo‘lishi kerak.',
            'address.required' => 'Joylashuvni kiriting',
            'address.min' => "Joylashuvni kamida 20ta belgidan iborat bo'lishi kerak",
            'address.max' => "Joylashuvni ko'pi bilan 300ta belgidan iborat bo'lishi kerak",
            'phone.required' => 'Telefon raqamni kiriting.',
            'phone.regex' => "Telefon raqamn shu ko'rinishda bolishi kerak masalan: 906667788",
            'images.required'=>'Rasmini kiriting',
            'images.*.image' => 'Faqat rasm fayllari yuklanishi mumkin.',
            'images.*.mimes' => 'Rasm faqat JPG, JPEG, PNG, WEBP yoki GIF formatida bo‘lishi kerak.',
            'images.*.max' => 'Rasm hajmi 4 MB dan oshmasligi kerak.',
        ]);

        // === PROPERTY YARATISH ===
       $property = Property::create([
            'title' => $request->title,
            'district_id' => $request->district_id,
            'description' => $request->description,
            'address' => $request->address,
            'price' => $request->price,
            'phone' => $request->phone,
            'status' => 'pending',
        ]);

        // === RASMLARNI SAQLASH ===
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $img) {

                // faylni papkaga saqlash
                $path = $img->store('property_images', 'public');

                PropertyImage::create([
                    'property_id' => $property->id,
                    'image' => $path
                ]);
            }
        }

        return back()->with('success', 'Ma’lumot muvaffaqiyatli yuborildi!');
    }
}
