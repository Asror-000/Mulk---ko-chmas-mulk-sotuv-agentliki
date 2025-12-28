<?php

    namespace App\Http\Controllers;

    use Illuminate\Http\Request;
    use App\Models\Property;
    use App\Models\PropertyImage;
    use App\Models\Agent;
    use App\Models\User;
    use App\Models\District;

    class PropertyController extends Controller
    {
        // Admin uchun auth middleware
        public function __construct()
        {
            $this->middleware('auth');
        }

public function index()
{
    // Admin har doim barcha e’lonlarni ko‘radi
    $properties = Property::with('agent')
        ->latest()
        ->get();

    return view('admin.properties.index', compact('properties'));
}

    

        // EDIT – bitta propertyni tahrirlash
        public function edit($id)
        {
            $property = Property::with('images')->findOrFail($id);
            $agents = User::where('role', 'agent')->get();
            $districts = District::all();
            return view('admin.properties.edit', compact('property', 'agents','districts'));
        }

        // UPDATE – propertyni yangilash
        public function update(Request $request, $id)
        {
    $data = $request->validate([
        'title' => 'required|string|max:255',

        'address' => 'string|min:20|max:300',
        'price' => 'required|numeric|min:0',
        'district_id' => 'required|exists:districts,id', // eski 'district' o‘rniga

        // Telefon — faqat 9 raqam (masalan: 906668888)
        'phone' => [
            'required',
            'regex:/^[0-9]{9}$/'
        ],

        'description' => 'nullable|string|max:2000',
        'status' => 'required|in:pending,approved,assigned,sold,rejected',
        'agent_id' => 'nullable|exists:users,id',


        // Rasmlar — kamida 1 ta bo‘lishi shart
        'images.*' => 'image|mimes:jpg,jpeg,png,webp|max:4096'
    ], [
        'address.required' => 'Joylashuvni kiriting',
        'address.min' => "Joylashuvni kamida 20ta belgidan iborat bo'lishi kerak",
        'address.max' => "Joylashuvni ko'pi bilan 300ta belgidan iborat bo'lishi kerak",
        'district_id.required' => 'Tuman nomi majburiy.',
        // Xabarlar (ixtiyoriy)
        'phone.regex' => 'Telefon raqam 9 ta raqamdan iborat boʻlishi kerak. Masalan: 906668888',
        'images.*.image' => 'Rasm faqat jpg, jpeg, png yoki webp formatda bo‘lishi kerak.',
        'images.*.max' => 'Rasm hajmi 4 MB dan oshmasligi kerak.',
    ]);


            $property = Property::findOrFail($id);

            $property->update($data);

            // Yangi rasm qo‘shish
            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $img) {
                    $path = $img->store('property_images', 'public');

                    PropertyImage::create([
                        'property_id' => $property->id,
                        'image' => $path
                    ]);
                }
            }

            return redirect()->route('admin.properties.index')->with('success', 'E’lon yangilandi!');
        }

        // DELETE – propertyni o‘chirish
        public function destroy($id)
        {
            $property = Property::findOrFail($id);
            $property->delete(); // rasmlar cascade bilan o‘chadi

            return back()->with('success', 'E’lon o‘chirildi!');
        }

    public function deleteImage($id)
    {
        $img = PropertyImage::findOrFail($id);

        // storage dan o‘chirish
        \Storage::disk('public')->delete($img->image);

        // DB dan o‘chirish
        $img->delete();

        return response()->json(['success' => true]);
    }



    }
