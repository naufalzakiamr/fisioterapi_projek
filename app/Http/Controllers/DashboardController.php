<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function schedule()
    {
        // Placeholder: in future connect to user's schedule
        $today = now()->toDateString();
        $tasks = [
            ['time' => '08:00', 'title' => 'Latihan Peregangan Leher', 'done' => false],
            ['time' => '12:00', 'title' => 'Latihan Punggung Bawah', 'done' => true],
            ['time' => '18:00', 'title' => 'Latihan Lutut', 'done' => false],
        ];

        $stats = [
            'week' => '70%',
            'month' => '62%'
        ];

        return view('dashboard.schedule', compact('today', 'tasks', 'stats'));
    }
}
