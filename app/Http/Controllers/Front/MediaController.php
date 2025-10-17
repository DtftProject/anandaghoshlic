<?php

namespace App\Http\Controllers\front;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Gallery;
use App\Models\Blog;
use App\Models\Event;
use App\Models\ErpRegistrationDetail;

class MediaController extends Controller
{
   public function index()
    {
        return view('front.media_coverage');
    }

    public function awards()
    {
        return view('front.awards');
    }

    public function portfolioCategory()
    {
        // Fetch all active gallery items
        $galleries = Gallery::where('status', 1)->orderBy('order', 'asc')->get();

        return view('front.portfolio_category', compact('galleries'));
    }

      public function blog()
    {
        // Fetch active blog posts
        $blogs = Blog::where('status', 1)->orderBy('id', 'desc')->get();

        return view('front.blog', compact('blogs'));
    }

    public function showBlog(Request $request)
    {
        $id = $request->query('edit_id'); // get ?edit_id=13
        $blog = Blog::findOrFail($id);

        return view('front.blog_show', compact('blog'));
    }


    public function factoryLocator()
    {
        $locations = [];  // or fetch from DB

        return view('front.factory_locator', compact('locations'));
    }

    public function eprRegistrationDetails()
    {
        $details = ErpRegistrationDetail::where('status', 1)->orderBy('id', 'desc')->get();

        return view('front.epr_registration_details', compact('details'));
    }

    public function milkprocurement()
    {
        return view('front.milk_production');
    }

    public function gaushala()
    {
        return view('front.gaushala');
    }



    public function showEvent(Request $request)
    {
        $edit_id = $request->query('edit_id');

        $event = Event::findOrFail($edit_id);

        return view('front.event_show', compact('event'));
    }

    public function ourStores()
    {
        return view('front.our_stores');
    }

    public function recipes()
    {
        return view('front.recipes');
    }

    public function recipeDetails(Request $request)
    {
        return view('front.recipe_details');
    }
}
