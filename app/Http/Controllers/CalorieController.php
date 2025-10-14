<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CalorieController extends Controller
{
    public function index()
    {
        // Show the calorie calculator page
        return view('front.caloriecalc');
    }
}

