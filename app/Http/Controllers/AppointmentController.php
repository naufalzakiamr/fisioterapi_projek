<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Appointment;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use App\Models\User;

class AppointmentController extends Controller
{
    public function create()
    {
        // fetch therapists (users with role 'terapis')
        $therapists = [];
        try {
            $therapists = User::role('terapis')->get();
        } catch (\Throwable $e) {
            // fallback: empty collection if roles not configured
            $therapists = User::whereNotNull('id')->limit(0)->get();
        }

        $services = \App\Models\RefLayanan::all();

        $historyAppointments = collect();
        if (auth()->check()) {
            $historyAppointments = Appointment::where('user_id', auth()->id())
                ->with('therapist','service','checkins')
                ->orderBy('scheduled_at', 'desc')
                ->limit(10)
                ->get();
        }

        return view('appointments.create', compact('therapists','services','historyAppointments'));
    }

    /**
     * Return available hourly slots for a given date and therapist.
     * Query params: date=YYYY-MM-DD, therapist_id
     */
    public function availableSlots(Request $request)
    {
        $date = $request->query('date');
        $therapistId = $request->query('therapist_id');
        $duration = (int) $request->query('duration', 60);

        if (! $date) {
            return response()->json(['error' => 'date is required'], 422);
        }

    // working hours: 09:00 to 16:00, hourly slots
    $startHour = 9;
    $endHour = 16; // last slot starts at 16:00

        $slots = [];
        for ($h = $startHour; $h <= $endHour; $h++) {
            $slots[] = Carbon::createFromFormat('Y-m-d H:i', "$date " . sprintf('%02d:00', $h))->format('Y-m-d H:i');
        }

        // filter out slots overlapping with existing appointments for the therapist
        if ($therapistId) {
            $takenAppointments = Appointment::where('therapist_id', $therapistId)
                ->whereDate('scheduled_at', $date)
                ->get();

            $available = [];
            foreach ($slots as $slot) {
                $slotStart = Carbon::createFromFormat('Y-m-d H:i', $slot);
                $slotEnd = (clone $slotStart)->addMinutes($duration);

                $overlap = false;
                foreach ($takenAppointments as $ta) {
                    $taStart = Carbon::parse($ta->scheduled_at);
                    $taEnd = (clone $taStart)->addMinutes($ta->duration ?? 60);

                    if ($slotStart < $taEnd && $slotEnd > $taStart) {
                        $overlap = true;
                        break;
                    }
                }

                if (! $overlap) {
                    $available[] = $slot;
                }
            }
        } else {
            // if no therapist specified, show all slots
            $available = $slots;
        }

        return response()->json(['slots' => $available]);
    }

    /**
     * Show self-checkin view for authenticated user with today's appointments
     */
    public function selfCheckinView()
    {
        $user = auth()->user();
        if (! $user) {
            return redirect()->route('login');
        }

        // Show full booking history for the authenticated user, including checkins
        $appointments = Appointment::where('user_id', $user->id)
            ->with(['therapist', 'service', 'checkins'])
            ->orderBy('scheduled_at', 'desc')
            ->get();

        return view('appointments.self_checkin', compact('appointments'));
    }

    // Debug helper to create a sample appointment for the authenticated user
    public function debugCreate()
    {
        $user = auth()->user();
        if (! $user) return redirect()->route('login');

        $therapist = \App\Models\User::where('id', '!=', $user->id)->first();
        if (! $therapist) {
            return back()->with('error', 'No therapist found in DB to create demo appointment.');
        }

        $appt = Appointment::create([
            'user_id' => $user->id,
            'therapist_id' => $therapist->id,
            'scheduled_at' => now()->format('Y-m-d H:00'),
            'status' => 'booked',
            'duration' => 60,
            'patient_name' => $user->name,
            'patient_contact' => $user->email,
        ]);

        return redirect()->route('appointments.self-checkin')->with('success','Demo appointment created.');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'scheduled_at' => 'required|date_format:Y-m-d H:i',
            'therapist_id' => 'nullable|exists:users,id',
            'duration' => 'nullable|integer',
            'patient_name' => 'nullable|string|max:255',
            'patient_age' => 'nullable|integer',
            'patient_contact' => 'nullable|string|max:255',
            'medical_history' => 'nullable|string',
            'service_id' => 'nullable|exists:ref_layanans,id',
        ]);

        $scheduled = Carbon::createFromFormat('Y-m-d H:i', $data['scheduled_at']);

        // Check double-booking for therapist if therapist specified
        if (!empty($data['therapist_id'])) {
            $exists = Appointment::where('therapist_id', $data['therapist_id'])
                ->where('scheduled_at', $scheduled)
                ->exists();
            if ($exists) {
                return back()->withErrors(['scheduled_at' => 'Waktu ini sudah terpakai untuk terapis yang dipilih.']);
            }
        } else {
            // If no therapist specified, check any appointment at that time for same user
            $exists = Appointment::where('user_id', Auth::id())
                ->where('scheduled_at', $scheduled)
                ->exists();
            if ($exists) {
                return back()->withErrors(['scheduled_at' => 'Anda sudah memiliki booking pada waktu ini.']);
            }
        }

        $appt = Appointment::create([
            'user_id' => Auth::id(),
            'therapist_id' => $data['therapist_id'] ?? null,
            'scheduled_at' => $scheduled,
            'status' => 'booked',
            'duration' => $data['duration'] ?? 60,
            'patient_name' => $data['patient_name'] ?? Auth::user()->name,
            'patient_age' => $data['patient_age'] ?? null,
            'patient_contact' => $data['patient_contact'] ?? Auth::user()->email,
            'medical_history' => $data['medical_history'] ?? null,
            'service_id' => $data['service_id'] ?? null,
        ]);

        return redirect()->route('beranda')->with('success', 'Booking berhasil dibuat.');
    }
}
