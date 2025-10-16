<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\RefLayanan;

class ServicesController extends Controller
{
    public function index()
    {
        $layanan = RefLayanan::with('ref_jenis_layanan')->get();
        return view('services.index', compact('layanan'));
    }

    public function show($id)
    {
        $item = RefLayanan::with('ref_jenis_layanan')->findOrFail($id);
        return view('services.show', compact('item'));
    }
}
