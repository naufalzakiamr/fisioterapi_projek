<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BodyRegionController extends Controller
{
    public function index()
    {
        // Placeholder data - in future can load regions from DB
        $regions = [
            ['id' => 'neck', 'label' => 'Leher'],
            ['id' => 'shoulder', 'label' => 'Bahu'],
            ['id' => 'back', 'label' => 'Punggung'],
            ['id' => 'knee', 'label' => 'Lutut'],
        ];

        return view('body-region.index', compact('regions'));
    }
}
