<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Destination;
use App\Models\Province;

class DashboardController extends Controller
{
    /**
     * Display the admin dashboard statistics.
     */
    public function __invoke()
    {
        $totalDestinations = Destination::count();
        $totalCategories = Category::count();
        $totalProvinces = Province::count();

        // 5 latest destinations added
        $latestDestinations = Destination::with(['province', 'category'])
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('totalDestinations', 'totalCategories', 'totalProvinces', 'latestDestinations'));
    }
}
