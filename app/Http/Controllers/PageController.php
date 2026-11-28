<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function index()
    {
        return view('pages.index');
    }

    public function services()
    {
        $services = Service::get();
        return view('pages.services')->with('services', $services);
    }
}
