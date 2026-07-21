<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Province;
use App\Models\Destination;

class ProvinceController extends Controller
{
    /**
     * Display destinations belonging to a province.
     */
    public function show(Province $province)
    {
        $destinations = Destination::with(['province', 'category'])
            ->where('province_id', $province->id)
            ->where('status', 'published')
            ->latest()
            ->paginate(9);

        return view('frontend.provinces.show', compact('province', 'destinations'));
    }
}
