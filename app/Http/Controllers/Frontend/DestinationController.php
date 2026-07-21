<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Province;
use App\Models\Destination;
use Illuminate\Http\Request;

class DestinationController extends Controller
{
    /**
     * Display a listing of destinations with search and filters.
     */
    public function index(Request $request)
    {
        $query = Destination::with(['province', 'category'])
            ->where('status', 'published');

        // Search by Title / Name or Location
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('location', 'like', "%{$search}%");
            });
        }

        // Filter by Category
        if ($request->filled('category')) {
            $query->whereHas('category', function ($q) use ($request) {
                $q->where('slug', $request->input('category'));
            });
        }

        // Filter by Province
        if ($request->filled('province')) {
            $query->whereHas('province', function ($q) use ($request) {
                $q->where('slug', $request->input('province'));
            });
        }

        // Paginate by 9 records
        $destinations = $query->latest()->paginate(9)->withQueryString();
        $categories = Category::all();
        $provinces = Province::all();

        return view('frontend.destinations.index', compact('destinations', 'categories', 'provinces'));
    }

    /**
     * Display destination details.
     */
    public function show(Destination $destination)
    {
        if ($destination->status !== 'published') {
            abort(404);
        }

        return view('frontend.destinations.show', compact('destination'));
    }
}
