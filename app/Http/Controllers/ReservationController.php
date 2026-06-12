<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\MeetingRoom;
use App\Models\Reservation;
use Illuminate\Http\Request;

class ReservationController extends Controller
{
    public function index(Request $request)
    {
        $query = Reservation::with(['meetingRoom', 'customer']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('meeting_room_id')) {
            $query->where('meeting_room_id', $request->meeting_room_id);
        }

        if ($request->filled('customer_id')) {
            $query->where('customer_id', $request->customer_id);
        }

        $reservations = $query->latest()->paginate(10);

        return view('reservations.index', compact('reservations'));
    }

    public function create()
    {
        $meetingRooms = MeetingRoom::where('status', 'available')->get();
        $customers = Customer::all();

        return view('reservations.create', compact('meetingRooms', 'customers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'meeting_room_id' => 'required|exists:meeting_rooms,id',
            'customer_id' => 'required|exists:customers,id',
            'start_time' => 'required|date|after:now',
            'end_time' => 'required|date|after:start_time',
            'purpose' => 'nullable|string|max:255',
            'status' => 'required|in:pending,confirmed,cancelled',
            'notes' => 'nullable|string',
        ]);

        $conflict = Reservation::where('meeting_room_id', $validated['meeting_room_id'])
            ->whereNotIn('status', ['cancelled'])
            ->where(function ($query) use ($validated) {
                $query->whereBetween('start_time', [$validated['start_time'], $validated['end_time']])
                    ->orWhereBetween('end_time', [$validated['start_time'], $validated['end_time']])
                    ->orWhere(function ($q) use ($validated) {
                        $q->where('start_time', '<=', $validated['start_time'])
                            ->where('end_time', '>=', $validated['end_time']);
                    });
            })
            ->exists();

        if ($conflict) {
            return back()->withErrors(['start_time' => 'The meeting room is already reserved for this time slot.'])->withInput();
        }

        Reservation::create($validated);

        return redirect()->route('reservations.index')->with('success', 'Reservation created successfully.');
    }

    public function show(Reservation $reservation)
    {
        $reservation->load(['meetingRoom', 'customer']);

        return view('reservations.show', compact('reservation'));
    }

    public function edit(Reservation $reservation)
    {
        $meetingRooms = MeetingRoom::where('status', 'available')->get();
        $customers = Customer::all();

        return view('reservations.edit', compact('reservation', 'meetingRooms', 'customers'));
    }

    public function update(Request $request, Reservation $reservation)
    {
        $validated = $request->validate([
            'meeting_room_id' => 'required|exists:meeting_rooms,id',
            'customer_id' => 'required|exists:customers,id',
            'start_time' => 'required|date',
            'end_time' => 'required|date|after:start_time',
            'purpose' => 'nullable|string|max:255',
            'status' => 'required|in:pending,confirmed,cancelled',
            'notes' => 'nullable|string',
        ]);

        $conflict = Reservation::where('meeting_room_id', $validated['meeting_room_id'])
            ->whereNotIn('status', ['cancelled'])
            ->where('id', '!=', $reservation->id)
            ->where(function ($query) use ($validated) {
                $query->whereBetween('start_time', [$validated['start_time'], $validated['end_time']])
                    ->orWhereBetween('end_time', [$validated['start_time'], $validated['end_time']])
                    ->orWhere(function ($q) use ($validated) {
                        $q->where('start_time', '<=', $validated['start_time'])
                            ->where('end_time', '>=', $validated['end_time']);
                    });
            })
            ->exists();

        if ($conflict) {
            return back()->withErrors(['start_time' => 'The meeting room is already reserved for this time slot.'])->withInput();
        }

        $reservation->update($validated);

        return redirect()->route('reservations.index')->with('success', 'Reservation updated successfully.');
    }

    public function destroy(Reservation $reservation)
    {
        $reservation->delete();

        return redirect()->route('reservations.index')->with('success', 'Reservation deleted successfully.');
    }
}
