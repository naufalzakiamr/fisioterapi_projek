<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\RefLayanan;
use App\Models\TrxPost;

class PageController extends Controller
{
    public function about()
    {
        return view('pages.about');
    }

    public function contact()
    {
        return view('pages.contact');
    }
}
