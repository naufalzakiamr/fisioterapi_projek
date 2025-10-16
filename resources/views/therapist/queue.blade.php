@extends('layouts.app')

@section('title','Antrian Terapis')

@section('content')
<div class="container mx-auto px-4 py-12">
    <h1 class="text-2xl font-bold mb-4">Antrian Hari Ini</h1>

    @if($appts->isEmpty())
        <p>Tidak ada pasien yang check-in hari ini.</p>
    @else
        <table class="w-full table-auto border-collapse">
            <thead>
                <tr class="bg-gray-100">
                    <th class="border px-4 py-2">Waktu</th>
                    <th class="border px-4 py-2">Pasien</th>
                    <th class="border px-4 py-2">Terapis</th>
                    <th class="border px-4 py-2">Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($appts as $a)
                <tr>
                    <td class="border px-4 py-2">{{ $a->scheduled_at }}</td>
                    <td class="border px-4 py-2">{{ $a->user->name ?? '—' }}</td>
                    <td class="border px-4 py-2">{{ $a->therapist->name ?? '—' }}</td>
                    <td class="border px-4 py-2">{{ $a->status }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection