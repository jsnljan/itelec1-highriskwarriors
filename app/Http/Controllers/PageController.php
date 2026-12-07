<?php

namespace App\Http\Controllers;

use App\Models\Service;

class PageController extends Controller
{
    public function home()
    {
        $featured = Service::with('category')
            ->where('is_active', true)
            ->orderBy('name')
            ->take(4)
            ->get();

        return view('home', compact('featured'));
    }

    public function about()
    {
        return view('about');
    }
}
