<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Destination;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Display the home page with featured destinations.
     */
    public function __invoke(Request $request)
    {
        // 6 latest published destinations
        $featuredDestinations = Destination::with(['province', 'category'])
            ->where('status', 'published')
            ->latest()
            ->take(6)
            ->get();

        $categories = Category::withCount([
            'destinations' => function ($query) {
                $query->where('status', 'published');
            }
        ])->get();

        return view('frontend.home', compact('featuredDestinations', 'categories'));
    }
}
