@extends('layouts.admin')
@section('title', 'Tambah Kategori')
@section('content')
    <div class="max-w-2xl space-y-6">
        <div>
            <h2 class="text-2xl font-bold text-gray-900">Tambah Kategori Baru</h2>
            <p class="text-gray-500 text-sm mt-1">Isi form di bawah untuk menambahkan kategori wisata.</p>
        </div>
        <form action="{{ route('admin.categories.store') }}" method="POST"
            class="bg-white rounded-2xl p-6 md:p-8 shadow-sm border border-gray-100 space-y-6">
            @csrf
            <div>
                <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">Nama Kategori <span
                        class="text-rose-500">*</span></label>
                <input type="text" name="name" id="name" value="{{ old('name') }}" required
                    class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-teal-500 focus:border-teal-500 outline-none transition @error('name') border-rose-400 @enderror"
                    placeholder="Contoh: Pantai">
                @error('name')<p class="text-rose-500 text-xs mt-1.5">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="description" class="block text-sm font-semibold text-gray-700 mb-2">Deskripsi</label>
                <textarea name="description" id="description" rows="3"
                    class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-teal-500 focus:border-teal-500 outline-none transition @error('description') border-rose-400 @enderror"
                    placeholder="Deskripsi singkat kategori...">{{ old('description') }}</textarea>
                @error('description')<p class="text-rose-500 text-xs mt-1.5">{{ $message }}</p>@enderror
            </div>
            <div class="flex items-center gap-3 pt-2">
                <button type="submit"
                    class="bg-teal-700 hover:bg-teal-600 text-white font-bold px-6 py-3 rounded-xl transition-all shadow-md shadow-teal-700/10">Simpan</button>
                <a href="{{ route('admin.categories.index') }}"
                    class="bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold px-6 py-3 rounded-xl transition-all">Batal</a>
            </div>
        </form>
    </div>
@endsection