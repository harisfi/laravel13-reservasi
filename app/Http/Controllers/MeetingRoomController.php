<?php

namespace App\Http\Controllers;

use App\Models\MeetingRoom;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MeetingRoomController extends Controller
{
    public function index(Request $request)
    {
        $query = MeetingRoom::query();

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $meetingRooms = $query->latest()->paginate(10);

        return view('meeting-rooms.index', compact('meetingRooms'));
    }

    public function create()
    {
        return view('meeting-rooms.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:standard,vip',
            'capacity' => 'required|integer|min:1',
            'description' => 'nullable|string',
            'image' => 'nullable|image|max:2048',
            'price_per_hour' => 'required|numeric|min:0',
            'status' => 'required|in:available,unavailable',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('meeting-rooms', 'public');
        }

        MeetingRoom::create($validated);

        return redirect()->route('meeting-rooms.index')->with('success', 'Meeting room created successfully.');
    }

    public function show(MeetingRoom $meetingRoom)
    {
        return view('meeting-rooms.show', compact('meetingRoom'));
    }

    public function edit(MeetingRoom $meetingRoom)
    {
        return view('meeting-rooms.edit', compact('meetingRoom'));
    }

    public function update(Request $request, MeetingRoom $meetingRoom)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:standard,vip',
            'capacity' => 'required|integer|min:1',
            'description' => 'nullable|string',
            'image' => 'nullable|image|max:2048',
            'price_per_hour' => 'required|numeric|min:0',
            'status' => 'required|in:available,unavailable',
        ]);

        if ($request->hasFile('image')) {
            if ($meetingRoom->image) {
                Storage::disk('public')->delete($meetingRoom->image);
            }
            $validated['image'] = $request->file('image')->store('meeting-rooms', 'public');
        }

        $meetingRoom->update($validated);

        return redirect()->route('meeting-rooms.index')->with('success', 'Meeting room updated successfully.');
    }

    public function destroy(MeetingRoom $meetingRoom)
    {
        if ($meetingRoom->image) {
            Storage::disk('public')->delete($meetingRoom->image);
        }

        $meetingRoom->delete();

        return redirect()->route('meeting-rooms.index')->with('success', 'Meeting room deleted successfully.');
    }
}
