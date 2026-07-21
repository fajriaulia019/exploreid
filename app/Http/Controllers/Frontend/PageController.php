<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;

class PageController extends Controller
{
    /**
     * Display the about page.
     */
    public function tentang()
    {
        return view('frontend.about');
    }

    /**
     * Display the contact page.
     */
    public function kontak()
    {
        return view('frontend.contact');
    }
}
