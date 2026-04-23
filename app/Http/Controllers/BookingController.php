<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
{
    /**
     * Show the booking form.
     */
    public function create(): View
    {
        $rooms = Room::where('is_available', true)->get();
        return view('booking.create', compact('rooms'));
    }

    /**
     * Store a new booking.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'guest_name'       => ['required', 'string', 'max:255'],
            'guest_email'      => ['required', 'email', 'max:255'],
            'guest_phone'      => ['required', 'string', 'max:20'],
            'room_id'          => ['required', 'exists:rooms,id'],
            'check_in_date'    => ['required', 'date', 'after_or_equal:today'],
            'check_out_date'   => ['required', 'date', 'after:check_in_date'],
            'num_guests'       => ['required', 'integer', 'min:1', 'max:10'],
            'special_requests' => ['nullable', 'string', 'max:500'],
        ]);

        $room = Room::findOrFail($validated['room_id']);

        // Calculate total price
        $checkIn  = \Carbon\Carbon::parse($validated['check_in_date']);
        $checkOut = \Carbon\Carbon::parse($validated['check_out_date']);
        $nights   = $checkIn->diffInDays($checkOut);
        $totalPrice = $nights * $room->price_per_night;

        Booking::create([
            ...$validated,
            'user_id'     => Auth::id(),
            'total_price' => $totalPrice,
            'status'      => 'pending',
        ]);

        return redirect()->route('bookings.my')
            ->with('success', "Booking confirmed! Total: $" . number_format($totalPrice, 2) . " for {$nights} night(s).");
    }

    /**
     * Show user's own bookings.
     */
    public function myBookings(): View
    {
        $bookings = Booking::with('room')
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('booking.my-bookings', compact('bookings'));
    }

    /**
     * Cancel a booking.
     */
    public function cancel(Booking $booking): RedirectResponse
    {
        // Ensure user owns this booking
        if ($booking->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        if ($booking->status === 'completed') {
            return back()->with('error', 'Completed bookings cannot be cancelled.');
        }

        $booking->update(['status' => 'cancelled']);

        return back()->with('success', 'Booking cancelled successfully.');
    }
}
