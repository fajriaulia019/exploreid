@extends('layouts.admin')
@section('title', 'Tambah Destinasi')
@section('content')
    <div class="max-w-3xl space-y-6">
        <div>
            <h2 class="text-2xl font-bold text-gray-900">Tambah Destinasi Baru</h2>
            <p class="text-gray-500 text-sm mt-1">Lengkapi form berikut untuk menambahkan destinasi wisata.</p>
        </div>
        <form action="{{ route('admin.destinations.store') }}" method="POST" enctype="multipart/form-data"
            class="bg-white rounded-2xl p-6 md:p-8 shadow-sm border border-gray-100 space-y-6">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="md:col-span-2">
                    <label for="title" class="block text-sm font-semibold text-gray-700 mb-2">Nama Destinasi <span
                            class="text-rose-500">*</span></label>
                    <input type="text" name="title" id="title" value="{{ old('title') }}" required
                        class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-teal-500 focus:border-teal-500 outline-none transition @error('title') border-rose-400 @enderror"
                        placeholder="Contoh: Pantai Kuta">
                    @error('title')<p class="text-rose-500 text-xs mt-1.5">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="category_id" class="block text-sm font-semibold text-gray-700 mb-2">Kategori <span
                            class="text-rose-500">*</span></label>
                    <select name="category_id" id="category_id" required
                        class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-teal-500 focus:border-teal-500 outline-none transition appearance-none bg-white @error('category_id') border-rose-400 @enderror">
                        <option value="">Pilih Kategori</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id')<p class="text-rose-500 text-xs mt-1.5">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="province_id" class="block text-sm font-semibold text-gray-700 mb-2">Provinsi <span
                            class="text-rose-500">*</span></label>
                    <select name="province_id" id="province_id" required
                        class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-teal-500 focus:border-teal-500 outline-none transition appearance-none bg-white @error('province_id') border-rose-400 @enderror">
                        <option value="">Pilih Provinsi</option>
                        @foreach($provinces as $prov)
                            <option value="{{ $prov->id }}" {{ old('province_id') == $prov->id ? 'selected' : '' }}>
                                {{ $prov->name }}</option>
                        @endforeach
                    </select>
                    @error('province_id')<p class="text-rose-500 text-xs mt-1.5">{{ $message }}</p>@enderror
                </div>

                <div class="md:col-span-2">
                    <label for="location" class="block text-sm font-semibold text-gray-700 mb-2">Lokasi Detail <span
                            class="text-rose-500">*</span></label>
                    <input type="text" name="location" id="location" value="{{ old('location') }}" required
                        class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-teal-500 focus:border-teal-500 outline-none transition @error('location') border-rose-400 @enderror"
                        placeholder="Contoh: Kuta, Badung, Bali">
                    @error('location')<p class="text-rose-500 text-xs mt-1.5">{{ $message }}</p>@enderror
                </div>

                <div class="md:col-span-2">
                    <label for="excerpt" class="block text-sm font-semibold text-gray-700 mb-2">Ringkasan Singkat <span
                            class="text-rose-500">*</span></label>
                    <textarea name="excerpt" id="excerpt" rows="2" required
                        class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-teal-500 focus:border-teal-500 outline-none transition @error('excerpt') border-rose-400 @enderror"
                        placeholder="Ringkasan 1–2 kalimat...">{{ old('excerpt') }}</textarea>
                    @error('excerpt')<p class="text-rose-500 text-xs mt-1.5">{{ $message }}</p>@enderror
                </div>

                <div class="md:col-span-2">
                    <label for="description" class="block text-sm font-semibold text-gray-700 mb-2">Deskripsi Lengkap <span
                            class="text-rose-500">*</span></label>
                    <textarea name="description" id="description" rows="6" required
                        class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-teal-500 focus:border-teal-500 outline-none transition @error('description') border-rose-400 @enderror"
                        placeholder="Deskripsi lengkap tentang destinasi wisata...">{{ old('description') }}</textarea>
                    @error('description')<p class="text-rose-500 text-xs mt-1.5">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="ticket_price" class="block text-sm font-semibold text-gray-700 mb-2">Harga Tiket
                        (Rp)</label>
                    <input type="number" name="ticket_price" id="ticket_price" value="{{ old('ticket_price', 0) }}" min="0"
                        class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-teal-500 focus:border-teal-500 outline-none transition @error('ticket_price') border-rose-400 @enderror"
                        placeholder="0">
                    @error('ticket_price')<p class="text-rose-500 text-xs mt-1.5">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="opening_hours" class="block text-sm font-semibold text-gray-700 mb-2">Jam
                        Operasional</label>
                    <input type="text" name="opening_hours" id="opening_hours" value="{{ old('opening_hours') }}"
                        class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-teal-500 focus:border-teal-500 outline-none transition @error('opening_hours') border-rose-400 @enderror"
                        placeholder="Contoh: 08:00 - 17:00 WIB">
                    @error('opening_hours')<p class="text-rose-500 text-xs mt-1.5">{{ $message }}</p>@enderror
                </div>

                <div class="md:col-span-2">
                    <label for="maps_url" class="block text-sm font-semibold text-gray-700 mb-2">Google Maps URL</label>
                    <input type="url" name="maps_url" id="maps_url" value="{{ old('maps_url') }}"
                        class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-teal-500 focus:border-teal-500 outline-none transition @error('maps_url') border-rose-400 @enderror"
                        placeholder="https://maps.google.com/...">
                    @error('maps_url')<p class="text-rose-500 text-xs mt-1.5">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="image" class="block text-sm font-semibold text-gray-700 mb-2">Gambar Destinasi</label>
                    <input type="file" name="image" id="image" accept="image/*"
                        class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-teal-500 focus:border-teal-500 outline-none transition file:mr-3 file:py-1 file:px-3 file:rounded-lg file:border-0 file:bg-teal-50 file:text-teal-700 file:font-semibold file:text-xs @error('image') border-rose-400 @enderror">
                    @error('image')<p class="text-rose-500 text-xs mt-1.5">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="status" class="block text-sm font-semibold text-gray-700 mb-2">Status <span
                            class="text-rose-500">*</span></label>
                    <select name="status" id="status" required
                        class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-teal-500 focus:border-teal-500 outline-none transition appearance-none bg-white @error('status') border-rose-400 @enderror">
                        <option value="draft" {{ old('status') === 'draft' ? 'selected' : '' }}>Draft</option>
                        <option value="published" {{ old('status') === 'published' ? 'selected' : '' }}>Published</option>
                    </select>
                    @error('status')<p class="text-rose-500 text-xs mt-1.5">{{ $message }}</p>@enderror
                </div>
            </div>

            <div class="flex items-center gap-3 pt-4 border-t border-gray-100">
                <button type="submit"
                    class="bg-teal-700 hover:bg-teal-600 text-white font-bold px-6 py-3 rounded-xl transition-all shadow-md shadow-teal-700/10">Simpan
                    Destinasi</button>
                <a href="{{ route('admin.destinations.index') }}"
                    class="bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold px-6 py-3 rounded-xl transition-all">Batal</a>
            </div>
        </form>
    </div>
@endsection