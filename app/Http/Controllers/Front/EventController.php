<?php

namespace App\Http\Controllers\front;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Event; 

class EventController extends Controller
{
      public function index()
    {
        // Fetch all events, you can order by date if needed
        $events = Event::orderBy('date', 'desc')->get();

        // Pass events to the view
        return view('front.events', compact('events'));
    }
}
