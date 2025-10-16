<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Appointment;
use App\Models\Checkin;
use Illuminate\Support\Facades\Auth;

class CheckinController extends Controller
{
    public function checkin(Request $request, $appointmentId)
    {
        $appt = Appointment::findOrFail($appointmentId);

        // ensure user owns the appointment or therapist/admin performs checkin
        if (Auth::id() !== $appt->user_id && !Auth::user()->hasRole('admin') && !Auth::user()->hasRole('terapis')) {
            abort(403);
        }

        // create checkin record
        $checkin = Checkin::create([
            'appointment_id' => $appt->id,
            'user_id' => $appt->user_id,
            'method' => $request->input('method','web'),
        ]);

        // update appointment status
        $appt->update(['status' => 'checked_in']);

        return redirect()->back()->with(['success' => 'Check-in berhasil.', 'booking_success' => true]);
    }
}
