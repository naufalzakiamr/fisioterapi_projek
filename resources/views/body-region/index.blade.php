@extends('layouts.app')

@section('title', 'Body Region')

@section('content')
    <div class="container mx-auto px-4">
        <h1 class="text-2xl font-bold mb-4">Pilih Bagian Tubuh</h1>

        <div class="md:flex gap-6">
            <div class="md:w-1/2">
                <img src="https://via.placeholder.com/500x800.png?text=Interactive+Body+Map" alt="body map" class="w-full rounded shadow">
            </div>
            <div class="md:w-1/2">
                <h2 class="text-xl font-semibold">Video Latihan</h2>
                <div id="video-panel" class="mt-4 bg-white p-4 rounded shadow">
                    <p>Pilih bagian tubuh untuk menampilkan video latihan.</p>
                </div>

                <button id="add-to-schedule" class="mt-4 bg-indigo-600 text-white px-4 py-2 rounded">Tambahkan ke Jadwal</button>
            </div>
        </div>

        <div class="mt-6 grid grid-cols-2 md:grid-cols-4 gap-4">
            @foreach($regions as $r)
                <div class="bg-white p-4 rounded shadow text-center">
                    <button class="region-btn text-indigo-600" data-id="{{ $r['id'] }}">{{ $r['label'] }}</button>
                </div>
            @endforeach
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function(){
            document.querySelectorAll('.region-btn').forEach(function(btn){
                btn.addEventListener('click', function(){
                    var id = btn.getAttribute('data-id');
                    document.getElementById('video-panel').innerHTML = '<iframe width="100%" height="315" src="https://www.youtube.com/embed/dQw4w9WgXcQ?rel=0" frameborder="0" allowfullscreen></iframe>';
                });
            });

            document.getElementById('add-to-schedule').addEventListener('click', function(){
                alert('Latihan ditambahkan ke jadwal (placeholder)');
            });
        });
    </script>
@endsection
