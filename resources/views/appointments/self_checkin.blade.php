@extends('layouts.app')

@section('title','Riwayat Booking')

@section('content')
<div class="container mx-auto px-4 py-12">
    <h1 class="text-2xl font-bold mb-6">Riwayat Booking</h1>

    @if($appointments->isEmpty())
        <div class="bg-white p-6 rounded shadow text-center">
            <p class="text-gray-700">Anda belum membuat janji. Gunakan tombol di bawah untuk membuat janji baru.</p>
            <div class="mt-4">
                <a href="{{ route('appointments.create') }}" class="inline-block bg-indigo-600 text-white px-4 py-2 rounded">Buat Janji</a>
                @if(app()->environment() === 'local' || str_contains(request()->getHost(),'127.0.0.1'))
                    <a href="{{ route('appointments.debug-auto') }}" class="inline-block ml-3 bg-gray-200 px-4 py-2 rounded">Demo (dev)</a>
                @endif
            </div>
        </div>
    @else
        <div class="space-y-4">
            @foreach($appointments as $a)
                <div class="p-4 border rounded">
                    <div class="flex items-center justify-between">
                        <div>
                            <div class="font-semibold">{{ $a->scheduled_at->format('Y-m-d H:i') }} @if($a->status) <span class="text-sm text-gray-500">({{ $a->status }})</span> @endif</div>
                            <div class="text-sm text-gray-600">Terapis: {{ $a->therapist->name ?? 'Belum ditentukan' }}</div>
                            @if($a->service)
                                <div class="text-sm text-gray-600">Layanan: {{ $a->service->nama ?? $a->service->name }}</div>
                            @endif
                        </div>

                        <div class="text-right">
                            @if($a->status === 'checked_in' || $a->checkins->isNotEmpty())
                                <div class="text-sm text-green-700 font-semibold">Sudah Check-in</div>
                                <div class="text-xs text-gray-600 mt-2">
                                    @foreach($a->checkins as $c)
                                        <div>- {{ optional($c->created_at)->format('Y-m-d H:i') }} via {{ $c->method }}</div>
                                    @endforeach
                                </div>
                            @else
                                <form action="{{ route('appointments.checkin', $a->id) }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="method" value="web">
                                    <button class="bg-green-600 text-white px-4 py-2 rounded">Check-in Sekarang</button>
                                </form>
                                <div class="mt-2 text-sm text-gray-600">Belum terdaftar? <a href="{{ route('appointments.create') }}" class="text-indigo-600">Daftar sekarang</a></div>
                            @endif
                        </div>
                    </div>
                    @if($a->medical_history)
                        <div class="mt-3 text-sm text-gray-700">Riwayat medis: {{ Str::limit($a->medical_history, 200) }}</div>
                    @endif
                </div>
            @endforeach
        </div>
    @endif

    <div class="mt-8 flex gap-3">
        <a href="{{ route('appointments.create') }}" class="bg-indigo-600 text-white px-4 py-2 rounded">Booking</a>
        <a href="{{ route('appointments.self-checkin') }}" class="bg-gray-200 px-4 py-2 rounded">Riwayat</a>
    </div>
</div>
@endsection
