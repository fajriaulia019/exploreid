@extends('layouts.frontend')

@section('title', 'Tentang Kami - ExploreID')

@section('content')
    <section class="bg-teal-900 py-16 relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-br from-teal-950 to-teal-800 opacity-90"></div>
        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-3xl md:text-4xl font-extrabold text-white tracking-tight">Tentang ExploreID</h1>
            <p class="mt-3 text-teal-200 max-w-lg mx-auto">Mengenal misi dan komitmen kami dalam menduniakan pariwisata
                nusantara.</p>
        </div>
    </section>

    <section class="py-16 md:py-24">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
            <div class="bg-white rounded-3xl p-8 md:p-12 shadow-sm border border-gray-100 space-y-6">
                <h2 class="text-2xl font-bold text-gray-900">Apa itu ExploreID?</h2>
                <p class="text-gray-600 leading-relaxed">
                    <strong class="text-gray-800">ExploreID</strong> adalah platform direktori pariwisata digital independen
                    yang dirancang untuk memudahkan para pelancong, keluarga, maupun wisatawan mancanegara dalam menjelajahi
                    keindahan Indonesia. Kami mengkurasi destinasi wisata unggulan di berbagai provinsi, memberikan
                    informasi terperinci mengenai lokasi, panduan harga tiket masuk, jam operasional, hingga peta perjalanan
                    demi kenyamanan petualangan Anda.
                </p>
                <p class="text-gray-600 leading-relaxed">
                    Kami percaya bahwa setiap sudut Indonesia memiliki cerita dan pesona unik tersendiri. Melalui layanan
                    navigasi informasi yang tertata rapi, ExploreID berkomitmen untuk menghubungkan wisatawan dengan
                    keajaiban alam dan peninggalan sejarah bangsa, sekaligus ikut memajukan ekonomi pariwisata daerah.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="bg-white rounded-3xl p-8 shadow-sm border border-gray-100 space-y-4">
                    <div class="w-12 h-12 bg-teal-50 text-teal-700 rounded-2xl flex items-center justify-center">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900">Visi</h3>
                    <p class="text-gray-600 text-sm leading-relaxed">Menjadi pintu gerbang informasi pariwisata nusantara
                        digital terpercaya yang menginspirasi petualangan dan kepedulian lingkungan.</p>
                </div>
                <div class="bg-white rounded-3xl p-8 shadow-sm border border-gray-100 space-y-4">
                    <div class="w-12 h-12 bg-amber-50 text-amber-600 rounded-2xl flex items-center justify-center">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M15.59 14.37a6 6 0 0 1-5.84 7.38v-4.8m5.84-2.58a14.98 14.98 0 0 0 6.16-12.12A14.98 14.98 0 0 0 9.631 8.41m5.96 5.96a14.926 14.926 0 0 1-5.841 2.58m-.119-8.54a6 6 0 0 0-7.381 5.84h4.8m2.58-5.84a14.927 14.927 0 0 0-2.58 5.84m2.699 2.7c-.103.021-.207.041-.311.06a15.09 15.09 0 0 1-2.448-2.448 14.9 14.9 0 0 1 .06-.312m-2.24 2.39a4.493 4.493 0 0 0-1.757 4.306 4.493 4.493 0 0 0 4.306-1.758M16.5 9a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0Z" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900">Misi</h3>
                    <p class="text-gray-600 text-sm leading-relaxed">Menyajikan akurasi data pariwisata, mengenalkan warisan
                        alam dan sejarah tersembunyi, serta menghadirkan pengalaman navigasi digital yang memukau.</p>
                </div>
            </div>

            <div class="bg-teal-50 rounded-3xl p-8 md:p-12 border border-teal-100 space-y-4">
                <h2 class="text-2xl font-bold text-gray-900">Layanan & Fitur Unggulan</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4 mt-6">
                    @foreach([
                            'Kurasi Terpercaya' => 'Kurasi destinasi pilihan berbasis kategori.',
                            'Peta Navigator' => 'Panduan terintegrasi dengan Google Maps.',
                            'Informasi Akurat' => 'Transparansi harga tiket & jam buka terbaru.',
                            'Akses Fleksibel' => 'Akses lancar dari handphone maupun komputer.'
                        ] as $serviceName => $serviceDesc)
                            <div class="bg-white rounded-xl p-4 border border-gray-100 shadow-sm flex flex-col items-center text-center">
                                <div class="font-bold text-teal-800 text-sm mb-1">{{ $serviceName }}</div>
                                <div class="text-gray-500 text-xs">{{ $serviceDesc }}</div>
                            </div>
                    @endforeach
                    </div>
                </div>
            </div>
        </section>
@endsection