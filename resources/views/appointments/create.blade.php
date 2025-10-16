@extends('layouts.app')

@section('title','Buat Janji')

@section('content')
<div class="container mx-auto px-4 py-12">
    <h1 class="text-2xl font-bold mb-4">Buat Janji</h1>

    <form action="{{ route('appointments.store') }}" method="POST">
        @csrf
        <div class="grid grid-cols-1 gap-4 max-w-lg">
            <label for="therapist_id">Pilih Terapis</label>
            <select id="therapist_id" name="therapist_id" class="border p-2 rounded">
                <option value="">-- Pilih Terapis --</option>
                @foreach($therapists as $t)
                    <option value="{{ $t->id }}">{{ $t->name }} ({{ $t->email }})</option>
                @endforeach
            </select>

            <label for="date">Pilih Tanggal</label>
            <input id="date" type="date" class="border p-2 rounded" />

            <label for="service_id">Pilih Layanan</label>
            <select id="service_id" name="service_id" class="border p-2 rounded">
                <option value="">-- Pilih Layanan --</option>
                @foreach($services as $s)
                    <option value="{{ $s->id }}">{{ $s->nama ?? $s->name }}</option>
                @endforeach
            </select>

            <label for="duration">Durasi (menit)</label>
            <select id="duration" name="duration" class="border p-2 rounded">
                <option value="30">30</option>
                <option value="45">45</option>
                <option value="60" selected>60</option>
            </select>

            <h4 class="font-semibold">Data Pasien</h4>
            <input type="text" name="patient_name" placeholder="Nama lengkap" class="border p-2 rounded" value="{{ auth()->user()->name ?? '' }}">
            <input type="number" name="patient_age" placeholder="Umur" class="border p-2 rounded" value=""> 
            <input type="text" name="patient_contact" placeholder="Telepon / Email" class="border p-2 rounded" value="{{ auth()->user()->email ?? '' }}">
            <textarea name="medical_history" placeholder="Ringkasan riwayat medis (opsional)" class="border p-2 rounded" rows="3"></textarea>

            <div id="slots" class="grid grid-cols-2 gap-2"></div>

            <input type="hidden" name="scheduled_at" id="scheduled_at" required>

            <div class="flex gap-2">
                <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded">Booking</button>
                <a href="{{ route('beranda') }}" class="inline-block px-4 py-2 border rounded">Batal</a>
            </div>
        </div>
    </form>

    @if(isset($historyAppointments) && $historyAppointments->isNotEmpty())
        <div class="mt-8 max-w-lg">
            <h3 class="text-lg font-semibold mb-3">Riwayat Booking Terbaru</h3>
            <div class="space-y-3">
                @foreach($historyAppointments as $h)
                    <div class="p-3 border rounded bg-white">
                        <div class="flex justify-between items-center">
                            <div>
                                <div class="font-semibold">{{ optional($h->scheduled_at)->format('Y-m-d H:i') ?? '-' }} @if($h->duration) <span class="text-sm text-gray-500">({{ $h->duration }} menit)</span> @endif</div>
                                <div class="text-sm text-gray-600">Terapis: {{ $h->therapist->name ?? 'Belum ditentukan' }} @if($h->service) • {{ $h->service->nama ?? $h->service->name }} @endif</div>
                            </div>
                            <div class="text-right text-sm">
                                <div class="font-medium">{{ $h->status }}</div>
                                @if($h->checkins->isNotEmpty())
                                    <div class="text-xs text-green-700">Check-in:</div>
                                    @foreach($h->checkins as $c)
                                        <div class="text-xs text-gray-600">- {{ optional($c->created_at)->format('Y-m-d H:i') }} ({{ $c->method }})</div>
                                    @endforeach
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <script>
        (function(){
            const therapistSelect = document.getElementById('therapist_id');
            const dateInput = document.getElementById('date');
            const slotsDiv = document.getElementById('slots');
            const scheduledInput = document.getElementById('scheduled_at');

            async function fetchSlots(){
                slotsDiv.innerHTML = '';
                scheduledInput.value = '';

                const date = dateInput.value;
                const therapistId = therapistSelect.value;
                if (!date || !therapistId) return;

                const url = new URL("{{ route('appointments.available-slots') }}", window.location.origin);
                url.searchParams.set('date', date);
                url.searchParams.set('therapist_id', therapistId);
                url.searchParams.set('duration', document.getElementById('duration').value || 60);

                const res = await fetch(url);
                if (!res.ok) {
                    slotsDiv.innerHTML = '<div class="col-span-2 text-red-600">Gagal mengambil slot</div>';
                    return;
                }
                const data = await res.json();
                if (!data.slots || data.slots.length===0){
                    slotsDiv.innerHTML = '<div class="col-span-2">Tidak ada slot tersedia untuk tanggal ini.</div>';
                    return;
                }

                data.slots.forEach(s => {
                    const btn = document.createElement('button');
                    btn.type = 'button';
                    btn.className = 'border p-2 rounded text-sm';
                    btn.textContent = new Date(s).toLocaleString();
                    btn.dataset.slot = s;
                    btn.addEventListener('click', () => {
                        // mark selection
                        document.querySelectorAll('#slots button').forEach(b => b.classList.remove('bg-indigo-600','text-white'));
                        btn.classList.add('bg-indigo-600','text-white');
                        scheduledInput.value = s;
                    });
                    slotsDiv.appendChild(btn);
                });
            }

            therapistSelect.addEventListener('change', fetchSlots);
            dateInput.addEventListener('change', fetchSlots);
        })();
    </script>
</div>
@endsection