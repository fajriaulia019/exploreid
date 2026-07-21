<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Destination;

class CategoryController extends Controller
{
    /**
     * Display destinations belonging to a category.
     */
    public function show(Category $category)
    {
        $destinations = Destination::with(['province', 'category'])
            ->where('category_id', $category->id)
            ->where('status', 'published')
            ->latest()
            ->paginate(9);

        return view('frontend.categories.show', compact('category', 'destinations'));
    }
}
