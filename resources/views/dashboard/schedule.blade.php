@extends('layouts.app')

@section('title', 'Jadwal')

@section('content')
    <div class="container mx-auto px-4">
        <h1 class="text-2xl font-bold mb-4">Jadwal & Progress - {{ $today }}</h1>

        <div class="md:flex gap-6">
            <div class="md:w-2/3 bg-white p-6 rounded shadow">
                <h2 class="font-semibold mb-3">Kalender Hari Ini</h2>
                <ul class="space-y-3">
                    @foreach($tasks as $t)
                        <li class="flex items-center justify-between">
                            <div>
                                <div class="text-sm text-gray-600">{{ $t['time'] }}</div>
                                <div>{{ $t['title'] }}</div>
                            </div>
                            <div>
                                <input type="checkbox" class="task-check" data-time="{{ $t['time'] }}" {{ $t['done'] ? 'checked' : '' }} />
                            </div>
                        </li>
                    @endforeach
                </ul>

                <button id="checkin" class="mt-6 bg-green-600 text-white px-4 py-2 rounded">Check-in Hari Ini</button>
            </div>

            <div class="md:w-1/3 bg-white p-6 rounded shadow">
                <h3 class="font-semibold">Statistik</h3>
                <div class="mt-3">
                    <div>Performance Minggu: <strong>{{ $stats['week'] }}</strong></div>
                    <div class="mt-2">Performance Bulan: <strong>{{ $stats['month'] }}</strong></div>
                </div>
            </div>
        </div>

    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function(){
            document.getElementById('checkin').addEventListener('click', function(){
                alert('Check-in dicatat (placeholder)');
            });
            document.querySelectorAll('.task-check').forEach(function(cb){
                cb.addEventListener('change', function(){
                    alert('Status tugas diubah (placeholder)');
                });
            });
        });
    </script>
@endsection
