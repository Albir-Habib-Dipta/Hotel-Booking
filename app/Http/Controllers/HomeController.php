<?php

namespace App\Http\Controllers;

use App\Models\Room;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Show the home / landing page.
     */
    public function index(): View
    {
        $featuredRooms = Room::where('is_available', true)->take(6)->get();
        return view('home', compact('featuredRooms'));
    }
}
