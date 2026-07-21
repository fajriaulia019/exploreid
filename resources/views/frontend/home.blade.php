@extends('layouts.frontend')

@section('content')
    <!-- Hero Section -->
    <section class="relative bg-teal-950 text-white py-32 md:py-48 overflow-hidden">
        <!-- Background Image with Overlay -->
        <div class="absolute inset-0 z-0">
            <img src="https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=1600&q=80"
                alt="Wisata Indonesia"
                class="w-full h-full object-cover object-center opacity-40 scale-105 transform transition duration-10000">
            <div class="absolute inset-0 bg-gradient-to-t from-gray-900 via-gray-900/50 to-transparent"></div>
        </div>

        <!-- Content -->
        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center md:text-left">
            <div class="max-w-2xl space-y-6">
                <span
                    class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-teal-500/20 text-teal-300 border border-teal-500/30 backdrop-blur-sm">
                    <span class="w-1.5 h-1.5 rounded-full bg-teal-400 animate-pulse"></span>
                    Wonderful Indonesia
                </span>
                <h1 class="text-4xl sm:text-5xl md:text-6xl font-extrabold tracking-tight leading-tight">
                    Jelajahi Destinasi Wisata Terbaik di <span
                        class="bg-gradient-to-r from-teal-400 to-emerald-400 bg-clip-text text-transparent">Indonesia</span>
                </h1>
                <p class="text-lg md:text-xl text-gray-300 font-medium">
                    Temukan berbagai destinasi wisata menarik, ikonik, dan eksotis dari seluruh penjuru nusantara.
                </p>
                <div class="flex flex-col sm:flex-row gap-4 pt-2 justify-center md:justify-start">
                    <a href="{{ route('destinations.index') }}"
                        class="inline-flex items-center justify-center bg-teal-600 hover:bg-teal-500 text-white font-bold px-8 py-4 rounded-xl shadow-lg shadow-teal-500/20 hover:shadow-xl hover:shadow-teal-500/30 transition-all duration-300 hover:-translate-y-0.5">
                        Jelajahi Destinasi
                        <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                        </svg>
                    </a>
                    <a href="#kategori"
                        class="inline-flex items-center justify-center bg-white/10 hover:bg-white/20 text-white font-semibold px-8 py-4 rounded-xl border border-white/20 backdrop-blur-sm transition-all duration-300">
                        Pilih Kategori
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Destinasi Unggulan Section -->
    <section class="py-20 md:py-28">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row md:items-end justify-between mb-12 gap-4">
                <div class="space-y-3">
                    <span class="text-teal-700 font-bold tracking-wider text-sm uppercase">Destinasi Unggulan</span>
                    <h2 class="text-3xl md:text-4xl font-extrabold text-gray-900 tracking-tight">Wisata Terbaru & Populer
                    </h2>
                </div>
                <a href="{{ route('destinations.index') }}"
                    class="group inline-flex items-center text-teal-700 font-bold hover:text-teal-600 transition-colors">
                    Lihat Semua Destinasi
                    <svg class="w-5 h-5 ml-1 transition-transform group-hover:translate-x-1" fill="none"
                        stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                    </svg>
                </a>
            </div>

            <!-- Grid Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse($featuredDestinations as $dest)
                    <div
                        class="group bg-white rounded-3xl overflow-hidden shadow-md hover:shadow-xl transition-all duration-300 border border-gray-100 flex flex-col h-full hover:-translate-y-1">
                        <!-- Image Wrapper -->
                        <div class="relative overflow-hidden aspect-[4/3] bg-gray-100">
                            @if($dest->image)
                                @if(str_contains($dest->image, 'http'))
                                    <img src="{{ $dest->image }}" alt="{{ $dest->title }}"
                                        class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                                @else
                                    <img src="{{ asset('storage/' . $dest->image) }}" alt="{{ $dest->title }}"
                                        class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                                @endif
                            @else
                                <div class="w-full h-full flex items-center justify-center text-gray-400 bg-gray-100">
                                    <svg class="w-12 h-12" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
                                    </svg>
                                </div>
                            @endif

                            <!-- Floating Category badge -->
                            <span
                                class="absolute top-4 left-4 bg-white/95 text-teal-700 font-bold text-xs px-3 py-1.5 rounded-full shadow-sm">
                                {{ $dest->category->name }}
                            </span>
                        </div>

                        <!-- Card Body -->
                        <div class="p-6 flex flex-col flex-grow space-y-4">
                            <!-- Location & Details -->
                            <div class="flex items-center gap-1.5 text-xs text-gray-500 font-medium">
                                <x-icons.map-pin class="w-4 h-4 text-teal-600 shrink-0" />
                                <span>{{ $dest->province->name }}</span>
                            </div>

                            <!-- Title -->
                            <h3
                                class="text-xl font-bold text-gray-900 group-hover:text-teal-700 transition-colors line-clamp-1">
                                {{ $dest->title }}
                            </h3>

                            <!-- Excerpt -->
                            <p class="text-sm text-gray-500 leading-relaxed flex-grow line-clamp-3">
                                {{ $dest->excerpt }}
                            </p>

                            <!-- Action Button -->
                            <div class="pt-2">
                                <a href="{{ route('destinations.show', $dest->slug) }}"
                                    class="inline-flex items-center justify-center w-full bg-teal-50 hover:bg-teal-700 text-teal-700 hover:text-white font-bold py-3 px-4 rounded-xl transition-all duration-300">
                                    Lihat Detail Wisata
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full text-center py-12">
                        <p class="text-gray-500">Belum ada destinasi wisata yang tersedia.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Kategori Wisata Section -->
    <section id="kategori" class="bg-teal-50/50 py-20 md:py-28 border-y border-teal-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-xl mx-auto mb-16 space-y-3">
                <span class="text-teal-700 font-bold tracking-wider text-sm uppercase">Kategori Wisata</span>
                <h2 class="text-3xl md:text-4xl font-extrabold text-gray-900">Temukan Wisata Sesuai Minat Anda</h2>
                <p class="text-gray-500">Pilih dari berbagai jenis destinasi wisata terpopuler mulai dari alam hingga
                    kuliner.</p>
            </div>

            <!-- Categories Row -->
            <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-7 gap-4">
                @foreach($categories as $cat)
                    <a href="{{ route('destinations.index', ['category' => $cat->slug]) }}"
                        class="group bg-white p-6 rounded-3xl text-center shadow-sm border border-gray-100 hover:shadow-md hover:border-teal-200 transition-all duration-300 hover:-translate-y-0.5 flex flex-col justify-between h-full">
                        <div class="space-y-3">
                            <!-- Icon Placeholder Container -->
                            <div
                                class="mx-auto w-12 h-12 bg-teal-50 text-teal-700 rounded-2xl flex items-center justify-center transition-all duration-300 group-hover:bg-teal-700 group-hover:text-white">
                                @if($cat->name === 'Pantai')
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364-6.364l-.707.707M6.343 17.657l-.707.707m0-12.728l.707.707m11.314 11.314l.707.707M12 8a4 4 0 100 8 4 4 0 000-8z" />
                                    </svg>
                                @elseif($cat->name === 'Gunung')
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M20.59 13.41l-7.17 7.17a2 2 0 01-2.83 0L2 12V2h10l8.59 8.59a2 2 0 010 2.82z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m7 7 .01-.01" />
                                    </svg>
                                @elseif($cat->name === 'Air Terjun')
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v18M12 21l-3-3m3 3l3-3" />
                                    </svg>
                                @elseif($cat->name === 'Sejarah')
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25" />
                                    </svg>
                                @elseif($cat->name === 'Kuliner')
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                    </svg>
                                @else
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M3.75 13.5l10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75z" />
                                    </svg>
                                @endif
                            </div>
                            <h3 class="font-bold text-gray-900 group-hover:text-teal-700 transition-colors text-sm">
                                {{ $cat->name }}
                            </h3>
                        </div>
                        <span
                            class="inline-block mt-3 text-xs bg-gray-50 text-gray-600 px-2 py-1 rounded-md transition-colors group-hover:bg-teal-50 group-hover:text-teal-800">
                            {{ $cat->destinations_count }} Wisata
                        </span>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Call to action "Tentang" Section -->
    <section class="py-20 md:py-28">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div
                class="bg-teal-900 text-white rounded-3xl p-8 md:p-16 relative overflow-hidden shadow-lg shadow-teal-900/10">
                <div class="absolute inset-0 z-0">
                    <img src="https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=800&q=80"
                        alt="Landscape" class="w-full h-full object-cover opacity-20">
                    <div class="absolute inset-0 bg-gradient-to-r from-teal-950 via-teal-950/70 to-transparent"></div>
                </div>

                <div class="relative z-10 max-w-xl space-y-6">
                    <h2 class="text-3xl md:text-4xl font-extrabold tracking-tight">Ketahui Lebih Banyak Tentang Kami</h2>
                    <p class="text-teal-100 leading-relaxed font-light">
                        ExploreID berkomitmen untuk menyajikan profil pariwisata Indonesia agar mempermudah pelancong
                        domestik maupun mancanegara mencari destinasi liburan impian mereka.
                    </p>
                    <div class="pt-2">
                        <a href="{{ route('pages.tentang') }}"
                            class="inline-flex items-center justify-center bg-amber-500 hover:bg-amber-400 text-gray-950 font-bold px-6 py-3.5 rounded-xl shadow-md transition-all duration-300">
                            Tentang Kami
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection