<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Appointment;
use Carbon\Carbon;

class TherapistController extends Controller
{
    public function todaysQueue()
    {
        $today = Carbon::today();
        $tomorrow = Carbon::tomorrow();

        $appts = Appointment::whereBetween('scheduled_at', [$today, $tomorrow])
            ->where('status', 'checked_in')
            ->with('user')
            ->orderBy('scheduled_at')
            ->get();

        return view('therapist.queue', compact('appts'));
    }
}
