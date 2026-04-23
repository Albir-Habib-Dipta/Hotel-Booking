<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Room;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Show the dashboard.
     */
    public function index(): View
    {
        $user = Auth::user();

        $stats = [
            'total_bookings'     => Booking::where('user_id', $user->id)->count(),
            'active_bookings'    => Booking::where('user_id', $user->id)
                                          ->whereIn('status', ['pending', 'confirmed'])
                                          ->count(),
            'completed_bookings' => Booking::where('user_id', $user->id)
                                          ->where('status', 'completed')
                                          ->count(),
            'available_rooms'    => Room::where('is_available', true)->count(),
        ];

        $recentBookings = Booking::with('room')
            ->where('user_id', $user->id)
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard', compact('stats', 'recentBookings', 'user'));
    }
}
