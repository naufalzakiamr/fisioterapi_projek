<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Testimonial;

class TestimonialController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:191',
            'email' => 'nullable|email|max:191',
            'comment' => 'required|string|max:2000',
        ]);

        Testimonial::create(array_merge($data, ['approved' => true]));

        return redirect()->back()->with('success', 'Terima kasih! Komentar Anda telah ditambahkan.');
    }
}
