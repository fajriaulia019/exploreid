@extends('layouts.frontend')

@section('title', 'Destinasi Wisata - ExploreID')
@section('meta_description', 'Jelajahi seluruh destinasi wisata terbaik di Indonesia.')

@section('content')
    <section class="bg-teal-900 py-16 relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-br from-teal-950 to-teal-800 opacity-90"></div>
        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-3xl md:text-4xl font-extrabold text-white tracking-tight">Destinasi Wisata Indonesia</h1>
            <p class="mt-3 text-teal-200 max-w-lg mx-auto">Cari dan temukan wisata impian Anda dari berbagai kategori dan
                provinsi.</p>
        </div>
    </section>

    <section class="py-12 md:py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Search & Filter Bar -->
            <form method="GET" action="{{ route('destinations.index') }}"
                class="mb-10 bg-white rounded-2xl p-4 md:p-6 shadow-sm border border-gray-100">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div class="md:col-span-2 relative">
                        <x-icons.search class="w-5 h-5 absolute left-4 top-1/2 -translate-y-1/2 text-gray-400" />
                        <input type="text" name="search" value="{{ request('search') }}"
                            placeholder="Cari nama destinasi atau lokasi..."
                            class="w-full pl-12 pr-4 py-3 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-teal-500 focus:border-teal-500 outline-none transition">
                    </div>
                    <select name="category"
                        class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm text-gray-700 focus:ring-2 focus:ring-teal-500 focus:border-teal-500 outline-none transition appearance-none bg-white">
                        <option value="">Semua Kategori</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->slug }}" {{ request('category') == $cat->slug ? 'selected' : '' }}>
                                {{ $cat->name }}</option>
                        @endforeach
                    </select>
                    <button type="submit"
                        class="inline-flex items-center justify-center bg-teal-700 hover:bg-teal-600 text-white font-bold py-3 px-6 rounded-xl transition-all duration-200 shadow-md shadow-teal-700/10">
                        <x-icons.search class="w-4 h-4 mr-2" />
                        Cari
                    </button>
                </div>
            </form>

            <!-- Destinations Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse($destinations as $dest)
                    <div
                        class="group bg-white rounded-3xl overflow-hidden shadow-md hover:shadow-xl transition-all duration-300 border border-gray-100 flex flex-col h-full hover:-translate-y-1">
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
                            <span
                                class="absolute top-4 left-4 bg-white/95 text-teal-700 font-bold text-xs px-3 py-1.5 rounded-full shadow-sm">{{ $dest->category->name }}</span>
                        </div>
                        <div class="p-6 flex flex-col flex-grow space-y-3">
                            <div class="flex items-center gap-1.5 text-xs text-gray-500 font-medium">
                                <x-icons.map-pin class="w-4 h-4 text-teal-600 shrink-0" />
                                <span>{{ $dest->province->name }}</span>
                            </div>
                            <h3
                                class="text-xl font-bold text-gray-900 group-hover:text-teal-700 transition-colors line-clamp-1">
                                {{ $dest->title }}</h3>
                            <p class="text-sm text-gray-500 leading-relaxed flex-grow line-clamp-3">{{ $dest->excerpt }}</p>
                            <a href="{{ route('destinations.show', $dest->slug) }}"
                                class="inline-flex items-center justify-center w-full bg-teal-50 hover:bg-teal-700 text-teal-700 hover:text-white font-bold py-3 px-4 rounded-xl transition-all duration-300 mt-auto">
                                Lihat Detail
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full text-center py-16">
                        <div class="max-w-sm mx-auto space-y-4">
                            <svg class="w-16 h-16 mx-auto text-gray-300" fill="none" stroke="currentColor" stroke-width="1.5"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                            </svg>
                            <h3 class="text-lg font-bold text-gray-700">Destinasi Tidak Ditemukan</h3>
                            <p class="text-gray-500 text-sm">Coba ubah kata kunci pencarian atau filter kategori Anda.</p>
                        </div>
                    </div>
                @endforelse
            </div>

            <!-- Pagination -->
            <div class="mt-12">
                {{ $destinations->links() }}
            </div>
        </div>
    </section>
@endsection