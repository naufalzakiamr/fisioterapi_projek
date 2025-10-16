@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
    <section class="bg-white py-20">
        <div class="container mx-auto px-4 text-center">
            <h1 class="text-4xl md:text-5xl font-extrabold mb-4">Fisioterapi di Rumah Anda</h1>
            <p class="text-lg text-gray-600 mb-6">Program latihan personal yang mudah diikuti di rumah, dengan pemantauan dan reward harian.</p>
            <a href="{{ route('services.index') }}" class="inline-block bg-indigo-600 text-white px-6 py-3 rounded-md">Mulai Program Saya</a>
        </div>
    </section>
    @if(session('booking_success'))
        <div id="booking-toast" class="fixed bottom-6 right-6 bg-green-600 text-white px-4 py-3 rounded shadow">
            Booking berhasil! Janji Anda telah dicatat.
        </div>
        <script>
            setTimeout(()=>{ document.getElementById('booking-toast')?.remove(); }, 5000);
        </script>
    @endif
    <!-- HERO -->
    <section class="bg-gradient-to-b from-white to-gray-50 py-20">
        <div class="container mx-auto px-4 lg:flex lg:items-center lg:justify-between">
            <div class="lg:w-1/2">
                <h1 class="text-4xl md:text-5xl font-extrabold mb-4">Fisioterapi di Rumah Anda</h1>
                <p class="text-lg text-gray-600 mb-6">Fisioterapi di Rumah Anda dengan Panduan Profesional — latihan terstruktur, pemantauan progress, dan reward untuk konsistensi.</p>
                <div class="flex flex-col sm:flex-row gap-3">
                    <a href="{{ route('services.index') }}" class="inline-block bg-indigo-600 text-white px-6 py-3 rounded-md">Mulai Sekarang</a>
                    <a href="{{ url('/body-region') }}" class="inline-block bg-white border border-gray-200 px-6 py-3 rounded-md">Lihat Program Latihan</a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="inline-block bg-green-600 text-white px-6 py-3 rounded-md">Daftar Gratis</a>
                    @else
                        <a href="#register" class="inline-block bg-green-600 text-white px-6 py-3 rounded-md">Daftar Gratis</a>
                    @endif
                </div>
            </div>

            <div class="hidden lg:block lg:w-1/2">
                <img src="https://via.placeholder.com/600x420.png?text=Therapist+Illustration" alt="Therapist illustration" class="rounded shadow-xl ml-8">
            </div>
        </div>
    </section>

    <!-- ABOUT sections removed per request: kept existing Home features below -->


    <!-- FEATURES / KEUNGGULAN -->
    <section class="py-12">
        <div class="container mx-auto px-4">
            <h2 class="text-2xl font-bold text-center mb-8">Keunggulan Aplikasi</h2>
            <div class="grid grid-cols-2 md:grid-cols-5 gap-6">
                <div class="text-center p-4">
                    <div class="text-3xl">🧍‍♂️</div>
                    <div class="mt-2 font-semibold">Latihan per Bagian Tubuh</div>
                </div>
                <div class="text-center p-4">
                    <div class="text-3xl">🩺</div>
                    <div class="mt-2 font-semibold">Panduan Terapis</div>
                </div>
                <div class="text-center p-4">
                    <div class="text-3xl">📅</div>
                    <div class="mt-2 font-semibold">Pemantauan Jadwal</div>
                </div>
                <div class="text-center p-4">
                    <div class="text-3xl">🎁</div>
                    <div class="mt-2 font-semibold">Reward & Diskon</div>
                </div>
                <div class="text-center p-4">
                    <div class="text-3xl">🧠</div>
                    <div class="mt-2 font-semibold">Edukasi & Tips</div>
                </div>
            </div>
        </div>
    </section>

    <!-- BODY REGION PREVIEW -->
    <section class="py-12">
        <div class="container mx-auto px-4">
            <h2 class="text-2xl font-bold mb-6">Program Latihan Berdasarkan Tubuh</h2>
            <div class="md:flex md:items-center gap-6">
                <div class="md:w-1/2">
                    <img src="https://via.placeholder.com/420x560.png?text=Anatomy+Front+Back" alt="Anatomy" class="w-full rounded shadow">
                </div>
                <div class="md:w-1/2">
                    <div class="grid gap-4">
                        <div class="bg-white p-4 rounded shadow">
                            <h3 class="font-semibold">Nyeri Leher</h3>
                            <p class="text-sm text-gray-600">Serangkaian latihan untuk mengurangi nyeri leher dan meningkatkan fleksibilitas.</p>
                        </div>
                        <div class="bg-white p-4 rounded shadow">
                            <h3 class="font-semibold">Cedera Bahu</h3>
                            <p class="text-sm text-gray-600">Program rehabilitasi bahu dengan progresi aman dan terukur.</p>
                        </div>
                        <div class="bg-white p-4 rounded shadow">
                            <h3 class="font-semibold">Nyeri Punggung Bawah</h3>
                            <p class="text-sm text-gray-600">Latihan untuk memperkuat otot punggung bawah dan mengurangi rasa sakit.</p>
                        </div>
                        <a href="{{ url('/body-region') }}" class="inline-block mt-3 text-indigo-600">Lihat Semua Program →</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- PROGRESS / JADWAL PREVIEW -->
    <section class="bg-white py-12">
        <div class="container mx-auto px-4">
            <h2 class="text-2xl font-bold mb-4">Pantau Progress & Jadwal</h2>
            <div class="md:flex gap-6 items-center">
                <div class="md:w-2/3 bg-gray-50 p-6 rounded shadow">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="font-semibold">Pantau latihan harianmu</h3>
                            <p class="text-sm text-gray-600">Kamu sudah latihan <strong>4 hari berturut-turut</strong> 💪</p>
                        </div>
                        <div class="w-1/3">
                            <div class="bg-gray-200 rounded-full h-4 overflow-hidden">
                                <div class="bg-indigo-600 h-4 rounded-full" style="width:66%"></div>
                            </div>
                        </div>
                    </div>
                    <a href="{{ url('/dashboard/schedule') }}" class="inline-block mt-4 text-indigo-600">Lihat Jadwal Saya</a>
                </div>

                <!-- REWARD / CHECK-IN PREVIEW -->
                <div class="md:w-1/3">
                    <div class="bg-white p-6 rounded shadow text-center">
                        <div class="text-3xl">🎁</div>
                        <h4 class="font-semibold mt-2">Check-in Harian</h4>
                        <p class="text-sm text-gray-600">Check-in tiap hari & dapatkan poin untuk diskon.</p>

                        @auth
                            @if($todayAppointment)
                                @if($alreadyCheckedIn)
                                    <button disabled class="inline-block mt-3 bg-gray-300 text-white px-4 py-2 rounded">Sudah Check-in</button>
                                @else
                                    <form action="{{ route('appointments.checkin', $todayAppointment->id) }}" method="POST" class="inline-block mt-3">
                                        @csrf
                                        <input type="hidden" name="method" value="web">
                                        <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded">Check-in Sekarang</button>
                                    </form>
                                @endif
                            @else
                                {{-- If user has no appointment, direct them to booking form so they can register first --}}
                                <a href="{{ route('appointments.create') }}" class="inline-block mt-3 bg-green-600 text-white px-4 py-2 rounded">Daftar / Buat Janji</a>
                            @endif
                        @else
                            <a href="{{ route('reception.checkin') }}" class="inline-block mt-3 bg-green-600 text-white px-4 py-2 rounded">Check-in Sekarang</a>
                        @endauth

                    </div>
                </div>
                
                <!-- Removed checked-in dates widget (moved to Riwayat Booking) -->
            </div>
        </div>
    </section>

    <!-- EDUKASI / TIPS -->
    <section class="bg-gray-50 py-12">
        <div class="container mx-auto px-4">
            <h2 class="text-2xl font-bold mb-6">Edukasi & Tips</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @forelse($posts->take(3) as $p)
                    <div class="bg-white p-6 rounded-lg shadow">
                        <h3 class="text-lg font-semibold">{{ $p->judul }}</h3>
                        <p class="text-sm text-gray-600 mt-2">{{ Str::limit(strip_tags($p->content), 120) }}</p>
                        <a href="{{ route('posts.show', $p->id) }}" class="text-indigo-600 mt-3 inline-block">Baca selengkapnya →</a>
                    </div>
                @empty
                    <div class="col-span-3">Tidak ada artikel.</div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- TESTIMONIALS -->
    <section class="py-12">
        <div class="container mx-auto px-4">
            <h2 class="text-2xl font-bold mb-6">Apa kata pasien kami</h2>

            <div class="grid grid-cols-1 md:grid-cols-5 gap-6 mb-6">
                @forelse($testimonials as $t)
                    <div class="bg-white p-4 rounded shadow">
                        <p class="text-sm">{{ Str::limit($t->comment, 200) }}</p>
                        <div class="mt-3 font-semibold">— {{ $t->name }}</div>
                    </div>
                @empty
                    <div class="col-span-5">Belum ada testimoni.</div>
                @endforelse
            </div>

            <div class="bg-white p-6 rounded shadow">
                <h3 class="text-lg font-semibold mb-4">Tinggalkan Komentar</h3>

                @if(session('success'))
                    <div class="mb-4 text-green-600">{{ session('success') }}</div>
                @endif

                <form action="{{ route('testimonials.store') }}" method="POST">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <input type="text" name="name" placeholder="Nama" class="border p-2 rounded" required>
                        <input type="email" name="email" placeholder="Email (opsional)" class="border p-2 rounded">
                        <textarea name="comment" placeholder="Tulis komentar Anda..." class="border p-2 rounded md:col-span-3" rows="4" required></textarea>
                    </div>
                    <div class="mt-4">
                        <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded">Kirim Komentar</button>
                    </div>
                </form>
            </div>
        </div>
    </section>

    <!-- CONTACT CTA -->
    <section class="bg-indigo-600 text-white py-12">
        <div class="container mx-auto px-4 text-center">
            <h3 class="text-2xl font-bold">Butuh bantuan? Konsultasi Sekarang</h3>
            <p class="mt-2">Hubungi kami untuk jadwal konsultasi atau pertanyaan</p>
            <div class="mt-4">
                <a href="{{ route('contact') }}" class="inline-block bg-white text-indigo-600 px-6 py-3 rounded-md">Hubungi Kami</a>
                <a href="https://wa.me/6281234567890" class="inline-block ml-3 border border-white px-6 py-3 rounded-md">WhatsApp</a>
            </div>
        </div>
    </section>

    <section class="bg-gray-50 py-12">
        <div class="container mx-auto px-4">
            <h2 class="text-2xl font-bold mb-6">Edukasi & Tips</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @forelse($posts->take(3) as $p)
                    <div class="bg-white p-6 rounded-lg shadow">
                        <h3 class="text-lg font-semibold">{{ $p->judul }}</h3>
                        <p class="text-sm text-gray-600 mt-2">{{ Str::limit(strip_tags($p->content), 120) }}</p>
                        <a href="{{ route('posts.show', $p->id) }}" class="text-indigo-600 mt-3 inline-block">Baca selengkapnya →</a>
                    </div>
                @empty
                    <div class="col-span-3">Tidak ada artikel.</div>
                @endforelse
            </div>
        </div>
    </section>

    <section class="py-12">
        <div class="container mx-auto px-4 text-center">
            <h2 class="text-2xl font-bold">Siap memulai terapi?</h2>
            <p class="text-gray-600 mb-4">Hubungi kami untuk konsultasi dan jadwalkan sesi pertama Anda.</p>
            <a href="{{ route('contact') }}" class="inline-block bg-green-600 text-white px-6 py-3 rounded-md">Hubungi Kami</a>
        </div>
    </section>
@endsection
