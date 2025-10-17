<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\Menu;
use App\Models\HomePage;

class HomeController extends Controller
{
    public function index()
    {
        $banners = Banner::where('is_active', true)->get();
         $menus = Menu::with('children')
        ->whereNull('parent_id')
        ->orderBy('order')
        ->get();

    return view('front.home', compact('banners', 'menus'));
     //return view('front.home', compact('banners'));
    }
}
