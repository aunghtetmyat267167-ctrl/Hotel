<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\{Room, RoomDetail};

class RoomController extends Controller
{
    public function index() {
        $rooms = Room::with('details')->latest()->get();
        return view('rooms.index', compact('rooms'));
    }

    public function create() {
        return view('rooms.create');
    }

    public function store(Request $request) {
        $data = $request->only(['room_number', 'price']);
        
        // Checkbox ကလာတဲ့ Amenities ကို array အနေနဲ့ သိမ်းမယ်
        $data['amenities'] = $request->input('amenities', []);

        if($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images'), $filename);
            $data['image'] = 'images/' . $filename;
        }

        $room = Room::create($data);

        $room->details()->create([
            'bed_type' => $request->bed_type,
            'has_wifi' => $request->has('has_wifi')
        ]);

        return redirect()->route('rooms.index')->with('success', 'Room Saved!');
    }

    public function edit($id) {
        $room = Room::findOrFail($id);
        $room->load('details');
        return view('rooms.edit', compact('room'));
    }

    public function update(Request $request, $id) {
        $room = Room::findOrFail($id);

        $room->update([
            'room_number' => $request->room_number,
            'price'       => $request->price,
            'amenities'   => $request->input('amenities', [])
        ]);

        $room->details()->updateOrCreate(
            ['room_id' => $room->id],
            [
                'bed_type' => $request->bed_type,
                'has_wifi' => $request->has('has_wifi')
            ]
        );

        return redirect()->route('rooms.index')->with('success', 'Room Updated!');
    }

    public function destroy($id) {
        $room = Room::findOrFail($id);
        $room->delete();
        return redirect()->route('rooms.index');
    }
}