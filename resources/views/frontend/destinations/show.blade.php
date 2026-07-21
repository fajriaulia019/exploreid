@extends('layouts.frontend')

@section('title', $destination->title . ' - ExploreID')
@section('meta_description', $destination->excerpt)

@section('content')
    <!-- Header Banner -->
    <section class="relative bg-teal-950 py-16 overflow-hidden">
        <div class="absolute inset-0">
            @if($destination->image)
                @if(str_contains($destination->image, 'http'))
                    <img src="{{ $destination->image }}" alt="{{ $destination->title }}"
                        class="w-full h-full object-cover opacity-30">
                @else
                    <img src="{{ asset('storage/' . $destination->image) }}" alt="{{ $destination->title }}"
                        class="w-full h-full object-cover opacity-30">
                @endif
            @endif
            <div class="absolute inset-0 bg-gradient-to-t from-teal-950 via-teal-900/80 to-teal-800/40"></div>
        </div>
        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center gap-2 text-sm text-teal-300 mb-4">
                <a href="{{ route('home') }}" class="hover:text-white transition-colors">Home</a>
                <span>/</span>
                <a href="{{ route('destinations.index') }}" class="hover:text-white transition-colors">Destinasi</a>
                <span>/</span>
                <span class="text-white font-semibold">{{ $destination->title }}</span>
            </div>
            <h1 class="text-3xl md:text-4xl font-extrabold text-white tracking-tight">{{ $destination->title }}</h1>
            <div class="flex flex-wrap items-center gap-4 mt-4">
                <span
                    class="inline-flex items-center gap-1.5 bg-teal-500/20 text-teal-300 text-sm font-semibold px-3 py-1.5 rounded-full border border-teal-500/30">
                    {{ $destination->category->name }}
                </span>
                <span class="inline-flex items-center gap-1.5 text-teal-200 text-sm">
                    <x-icons.map-pin class="w-4 h-4" />
                    {{ $destination->location }}
                </span>
            </div>
        </div>
    </section>

    <section class="py-12 md:py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Main Content -->
                <div class="lg:col-span-2 space-y-8">
                    <!-- Image -->
                    <div class="rounded-3xl overflow-hidden shadow-lg border border-gray-100 bg-gray-100 aspect-video">
                        @if($destination->image)
                            @if(str_contains($destination->image, 'http'))
                                <img src="{{ $destination->image }}" alt="{{ $destination->title }}"
                                    class="w-full h-full object-cover">
                            @else
                                <img src="{{ asset('storage/' . $destination->image) }}" alt="{{ $destination->title }}"
                                    class="w-full h-full object-cover">
                            @endif
                        @else
                            <div class="w-full h-full flex items-center justify-center text-gray-400">
                                <svg class="w-20 h-20" fill="none" stroke="currentColor" stroke-width="1" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
                                </svg>
                            </div>
                        @endif
                    </div>

                    <!-- Description -->
                    <div class="bg-white rounded-3xl p-6 md:p-8 shadow-sm border border-gray-100 space-y-4">
                        <h2 class="text-2xl font-bold text-gray-900">Deskripsi</h2>
                        <div class="prose prose-gray max-w-none text-gray-600 leading-relaxed">
                            {!! nl2br(e($destination->description)) !!}
                        </div>
                    </div>
                </div>

                <!-- Sidebar Info Card -->
                <div class="space-y-6">
                    <div class="bg-white rounded-3xl p-6 shadow-sm border border-gray-100 space-y-5 sticky top-28">
                        <h3 class="text-lg font-bold text-gray-900 border-b border-gray-100 pb-4">Informasi Wisata</h3>

                        <div class="flex items-start gap-3">
                            <div class="p-2.5 bg-teal-50 rounded-xl text-teal-600 shrink-0">
                                <x-icons.map-pin class="w-5 h-5" />
                            </div>
                            <div>
                                <p class="text-xs text-gray-400 font-semibold uppercase tracking-wider">Lokasi</p>
                                <p class="text-sm text-gray-800 font-medium mt-0.5">{{ $destination->location }}</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-3">
                            <div class="p-2.5 bg-teal-50 rounded-xl text-teal-600 shrink-0">
                                <x-icons.map-pin class="w-5 h-5" />
                            </div>
                            <div>
                                <p class="text-xs text-gray-400 font-semibold uppercase tracking-wider">Provinsi</p>
                                <p class="text-sm text-gray-800 font-medium mt-0.5">{{ $destination->province->name }}</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-3">
                            <div class="p-2.5 bg-amber-50 rounded-xl text-amber-600 shrink-0">
                                <x-icons.ticket class="w-5 h-5" />
                            </div>
                            <div>
                                <p class="text-xs text-gray-400 font-semibold uppercase tracking-wider">Harga Tiket</p>
                                <p class="text-sm text-gray-800 font-medium mt-0.5">
                                    {{ $destination->ticket_price > 0 ? 'Rp ' . number_format($destination->ticket_price, 0, ',', '.') : 'Gratis' }}
                                </p>
                            </div>
                        </div>

                        <div class="flex items-start gap-3">
                            <div class="p-2.5 bg-blue-50 rounded-xl text-blue-600 shrink-0">
                                <x-icons.clock class="w-5 h-5" />
                            </div>
                            <div>
                                <p class="text-xs text-gray-400 font-semibold uppercase tracking-wider">Jam Operasional</p>
                                <p class="text-sm text-gray-800 font-medium mt-0.5">{{ $destination->opening_hours }}</p>
                            </div>
                        </div>

                        @php
                            $isDummyUrl = $destination->maps_url && (str_contains($destination->maps_url, '3wD7n5wN1X') || str_contains($destination->maps_url, 'wKx6kHj1U4Yy'));
                            $mapsUrl = ($destination->maps_url && !$isDummyUrl)
                                ? $destination->maps_url
                                : 'https://www.google.com/maps/search/?api=1&query=' . urlencode($destination->title . ' ' . $destination->location);
                        @endphp
                        <a href="{{ $mapsUrl }}" target="_blank" rel="noopener noreferrer"
                            class="flex items-center justify-center gap-2 w-full bg-teal-700 hover:bg-teal-600 text-white font-bold py-3.5 px-4 rounded-xl transition-all duration-300 shadow-md shadow-teal-700/10 mt-4">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M9 6.75V15m6-6v8.25m.503 3.498 4.875-2.437c.381-.19.622-.58.622-1.006V4.82c0-.836-.88-1.38-1.628-1.006l-3.869 1.934c-.317.159-.69.159-1.006 0L9.503 3.252a1.125 1.125 0 0 0-1.006 0L3.622 5.689C3.24 5.88 3 6.27 3 6.695V19.18c0 .836.88 1.38 1.628 1.006l3.869-1.934c.317-.159.69-.159 1.006 0l4.994 2.497c.317.158.69.158 1.006 0Z" />
                            </svg>
                            Buka Google Maps
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection