<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\RefLayanan;
use App\Models\TrxPost;
use App\Models\Testimonial;
use App\Models\Checkin;
use App\Models\Appointment;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function index()
    {
        $layanan = RefLayanan::with('ref_jenis_layanan')->paginate(10);
        $posts = TrxPost::with('post_category')->latest()->paginate(6);
        $testimonials = Testimonial::where('approved', true)->latest()->take(5)->get();
    $todayAppointment = null;
    $alreadyCheckedIn = false;
    $checkedInDates = []; // ensure variable exists for view even when guest

    if (Auth::check()) {
            $todayAppointment = Appointment::where('user_id', Auth::id())
                ->whereDate('scheduled_at', now()->toDateString())
                ->first();

            if ($todayAppointment) {
                $alreadyCheckedIn = $todayAppointment->status === 'checked_in' || $todayAppointment->checkins()->exists();
            }
            // collect distinct dates the user has checked in
            $checkedInDates = Checkin::where('user_id', Auth::id())
                ->with('appointment')
                ->get()
                ->map(function ($c) {
                    return optional($c->appointment->scheduled_at)->toDateString();
                })
                ->filter()
                ->unique()
                ->values()
                ->all();
        }

        return view('home', compact('layanan', 'posts', 'testimonials', 'todayAppointment', 'alreadyCheckedIn', 'checkedInDates'));
    }
}
