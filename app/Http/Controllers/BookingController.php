<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Room;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function index()
    {
        $bookings = Booking::with(['room', 'user'])->latest()->get();

        return view('bookings.index', compact('bookings'));
    }

    public function create()
    {
        $rooms = Room::all();

        return view('bookings.create', compact('rooms'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'room_id'    => ['required', 'exists:rooms,id'],
            'start_time' => ['required', 'date'],
            'end_time'   => ['required', 'date', 'after:start_time'],
            'purpose'    => ['required', 'string', 'max:1000'],
        ]);

        Booking::create([
            'user_id'    => auth()->id(),
            'room_id'    => $validated['room_id'],
            'start_time' => $validated['start_time'],
            'end_time'   => $validated['end_time'],
            'purpose'    => $validated['purpose'],
        ]);

        return redirect()
            ->route('bookings.index')
            ->with('success', 'Peminjaman ruangan berhasil disimpan.');
    }
}