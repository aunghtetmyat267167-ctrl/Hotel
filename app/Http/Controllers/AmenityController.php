<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Amenity;

class AmenityController extends Controller
{
    /**
     * စာရင်းကြည့်ရန်
     */
    public function index()
    {
        $amenities = Amenity::all(); 
        return view('amenities.amenities', compact('amenities')); 
    }

    /**
     * အသစ်ထည့်ရန် Form ပြရန်
     */
    public function create()
    {
        return view('amenities.create');
    }

    /**
     * ဒေတာအသစ် သိမ်းဆည်းရန်
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
        ]);

        Amenity::create([
            'name' => $request->name,
            'description' => $request->description,
        ]);

        return redirect()->route('amenities.index')->with('success', 'Amenity created successfully!');
    }

    /**
     * ပြင်ဆင်ရန် Form ပြရန်
     */
    public function edit(string $id)
    {
        $amenity = Amenity::findOrFail($id);
        return view('amenities.edit', compact('amenity'));
    }

    /**
     * ပြင်ဆင်ချက်ကို Update လုပ်ရန်
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'name' => 'required',
        ]);

        $amenity = Amenity::findOrFail($id);
        $amenity->update([
            'name' => $request->name,
            'description' => $request->description,
        ]);

        return redirect()->route('amenities.index')->with('success', 'Amenity updated successfully!');
    }

    /**
     * ဒေတာကို ဖျက်ပစ်ရန်
     */
    public function destroy(string $id)
    {
        $amenity = Amenity::findOrFail($id);
        $amenity->delete();

        return redirect()->route('amenities.index')->with('success', 'Amenity deleted successfully!');
    }
}