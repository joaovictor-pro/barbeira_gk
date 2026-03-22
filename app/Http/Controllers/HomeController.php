<?php

namespace App\Http\Controllers;

use App\Models\Service;

class HomeController extends Controller
{
    public function index()
    {
        $services = Service::where('is_active', true)->get();
        return view('home.index', compact('services'));
    }

    public function services()
    {
        $services = Service::where('is_active', true)->get();
        return view('home.services', compact('services'));
    }

    public function gallery()
    {
        return view('home.gallery');
    }

    public function about()
    {
        return view('home.about');
    }
}