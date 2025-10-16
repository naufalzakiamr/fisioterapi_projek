@extends('layouts.app')

@section('title','Reception Check-in')

@section('content')
<div class="container mx-auto px-4 py-12">
    <h1 class="text-2xl font-bold mb-6">Reception - Check-in Pasien</h1>

    <form action="{{ route('reception.checkin.post') }}" method="POST" class="mb-6">
        @csrf
        <div class="grid grid-cols-1 gap-4 max-w-md">
            <label>Nomor Janji / ID Janji</label>
            <input type="text" name="appointment_id" class="border p-2 rounded" placeholder="Masukkan ID Janji" required>
            <label>Metode</label>
            <select name="method" class="border p-2 rounded">
                <option value="reception">Reception</option>
                <option value="web">Web</option>
            </select>
            <button class="bg-green-600 text-white px-4 py-2 rounded">Check-in</button>
        </div>
    </form>

    @if(session('message'))
        <div class="p-3 bg-green-100 text-green-800 rounded">{{ session('message') }}</div>
    @endif

</div>
@endsection