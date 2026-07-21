@extends('layouts.admin')
@section('title', 'Edit Destinasi')
@section('content')
    <div class="max-w-3xl space-y-6">
        <div>
            <h2 class="text-2xl font-bold text-gray-900">Edit Destinasi</h2>
            <p class="text-gray-500 text-sm mt-1">Ubah data destinasi "{{ $destination->title }}".</p>
        </div>
        <form action="{{ route('admin.destinations.update', $destination) }}" method="POST" enctype="multipart/form-data"
            class="bg-white rounded-2xl p-6 md:p-8 shadow-sm border border-gray-100 space-y-6">
            @csrf @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="md:col-span-2">
                    <label for="title" class="block text-sm font-semibold text-gray-700 mb-2">Nama Destinasi <span
                            class="text-rose-500">*</span></label>
                    <input type="text" name="title" id="title" value="{{ old('title', $destination->title) }}" required
                        class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-teal-500 focus:border-teal-500 outline-none transition @error('title') border-rose-400 @enderror">
                    @error('title')<p class="text-rose-500 text-xs mt-1.5">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="category_id" class="block text-sm font-semibold text-gray-700 mb-2">Kategori <span
                            class="text-rose-500">*</span></label>
                    <select name="category_id" id="category_id" required
                        class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-teal-500 focus:border-teal-500 outline-none transition appearance-none bg-white @error('category_id') border-rose-400 @enderror">
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('category_id', $destination->category_id) == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                    @error('category_id')<p class="text-rose-500 text-xs mt-1.5">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="province_id" class="block text-sm font-semibold text-gray-700 mb-2">Provinsi <span
                            class="text-rose-500">*</span></label>
                    <select name="province_id" id="province_id" required
                        class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-teal-500 focus:border-teal-500 outline-none transition appearance-none bg-white @error('province_id') border-rose-400 @enderror">
                        @foreach($provinces as $prov)
                            <option value="{{ $prov->id }}" {{ old('province_id', $destination->province_id) == $prov->id ? 'selected' : '' }}>{{ $prov->name }}</option>
                        @endforeach
                    </select>
                    @error('province_id')<p class="text-rose-500 text-xs mt-1.5">{{ $message }}</p>@enderror
                </div>

                <div class="md:col-span-2">
                    <label for="location" class="block text-sm font-semibold text-gray-700 mb-2">Lokasi Detail <span
                            class="text-rose-500">*</span></label>
                    <input type="text" name="location" id="location" value="{{ old('location', $destination->location) }}"
                        required
                        class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-teal-500 focus:border-teal-500 outline-none transition @error('location') border-rose-400 @enderror">
                    @error('location')<p class="text-rose-500 text-xs mt-1.5">{{ $message }}</p>@enderror
                </div>

                <div class="md:col-span-2">
                    <label for="excerpt" class="block text-sm font-semibold text-gray-700 mb-2">Ringkasan Singkat <span
                            class="text-rose-500">*</span></label>
                    <textarea name="excerpt" id="excerpt" rows="2" required
                        class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-teal-500 focus:border-teal-500 outline-none transition @error('excerpt') border-rose-400 @enderror">{{ old('excerpt', $destination->excerpt) }}</textarea>
                    @error('excerpt')<p class="text-rose-500 text-xs mt-1.5">{{ $message }}</p>@enderror
                </div>

                <div class="md:col-span-2">
                    <label for="description" class="block text-sm font-semibold text-gray-700 mb-2">Deskripsi Lengkap <span
                            class="text-rose-500">*</span></label>
                    <textarea name="description" id="description" rows="6" required
                        class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-teal-500 focus:border-teal-500 outline-none transition @error('description') border-rose-400 @enderror">{{ old('description', $destination->description) }}</textarea>
                    @error('description')<p class="text-rose-500 text-xs mt-1.5">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="ticket_price" class="block text-sm font-semibold text-gray-700 mb-2">Harga Tiket
                        (Rp)</label>
                    <input type="number" name="ticket_price" id="ticket_price"
                        value="{{ old('ticket_price', $destination->ticket_price) }}" min="0"
                        class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-teal-500 focus:border-teal-500 outline-none transition @error('ticket_price') border-rose-400 @enderror">
                    @error('ticket_price')<p class="text-rose-500 text-xs mt-1.5">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="opening_hours" class="block text-sm font-semibold text-gray-700 mb-2">Jam
                        Operasional</label>
                    <input type="text" name="opening_hours" id="opening_hours"
                        value="{{ old('opening_hours', $destination->opening_hours) }}"
                        class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-teal-500 focus:border-teal-500 outline-none transition @error('opening_hours') border-rose-400 @enderror">
                    @error('opening_hours')<p class="text-rose-500 text-xs mt-1.5">{{ $message }}</p>@enderror
                </div>

                <div class="md:col-span-2">
                    <label for="maps_url" class="block text-sm font-semibold text-gray-700 mb-2">Google Maps URL</label>
                    <input type="url" name="maps_url" id="maps_url" value="{{ old('maps_url', $destination->maps_url) }}"
                        class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-teal-500 focus:border-teal-500 outline-none transition @error('maps_url') border-rose-400 @enderror">
                    @error('maps_url')<p class="text-rose-500 text-xs mt-1.5">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="image" class="block text-sm font-semibold text-gray-700 mb-2">Ganti Gambar</label>
                    @if($destination->image)
                        <div class="mb-3">
                            @if(str_contains($destination->image, 'http'))
                                <img src="{{ $destination->image }}" alt="{{ $destination->title }}"
                                    class="w-32 h-24 object-cover rounded-xl border border-gray-200">
                            @else
                                <img src="{{ asset('storage/' . $destination->image) }}" alt="{{ $destination->title }}"
                                    class="w-32 h-24 object-cover rounded-xl border border-gray-200">
                            @endif
                        </div>
                    @endif
                    <input type="file" name="image" id="image" accept="image/*"
                        class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-teal-500 focus:border-teal-500 outline-none transition file:mr-3 file:py-1 file:px-3 file:rounded-lg file:border-0 file:bg-teal-50 file:text-teal-700 file:font-semibold file:text-xs @error('image') border-rose-400 @enderror">
                    @error('image')<p class="text-rose-500 text-xs mt-1.5">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="status" class="block text-sm font-semibold text-gray-700 mb-2">Status</label>
                    <select name="status" id="status"
                        class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-teal-500 focus:border-teal-500 outline-none transition appearance-none bg-white @error('status') border-rose-400 @enderror">
                        <option value="draft" {{ old('status', $destination->status) === 'draft' ? 'selected' : '' }}>Draft
                        </option>
                        <option value="published" {{ old('status', $destination->status) === 'published' ? 'selected' : '' }}>
                            Published</option>
                    </select>
                    @error('status')<p class="text-rose-500 text-xs mt-1.5">{{ $message }}</p>@enderror
                </div>
            </div>

            <div class="flex items-center gap-3 pt-4 border-t border-gray-100">
                <button type="submit"
                    class="bg-teal-700 hover:bg-teal-600 text-white font-bold px-6 py-3 rounded-xl transition-all shadow-md shadow-teal-700/10">Update
                    Destinasi</button>
                <a href="{{ route('admin.destinations.index') }}"
                    class="bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold px-6 py-3 rounded-xl transition-all">Batal</a>
            </div>
        </form>
    </div>
@endsection