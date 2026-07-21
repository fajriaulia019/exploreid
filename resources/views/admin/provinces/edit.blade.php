@extends('layouts.admin')
@section('title', 'Edit Provinsi')
@section('content')
    <div class="max-w-2xl space-y-6">
        <div>
            <h2 class="text-2xl font-bold text-gray-900">Edit Provinsi</h2>
            <p class="text-gray-500 text-sm mt-1">Ubah data provinsi "{{ $province->name }}".</p>
        </div>
        <form action="{{ route('admin.provinces.update', $province) }}" method="POST"
            class="bg-white rounded-2xl p-6 md:p-8 shadow-sm border border-gray-100 space-y-6">
            @csrf @method('PUT')
            <div>
                <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">Nama Provinsi <span
                        class="text-rose-500">*</span></label>
                <input type="text" name="name" id="name" value="{{ old('name', $province->name) }}" required
                    class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-teal-500 focus:border-teal-500 outline-none transition @error('name') border-rose-400 @enderror"
                    placeholder="Contoh: Jawa Barat">
                @error('name')<p class="text-rose-500 text-xs mt-1.5">{{ $message }}</p>@enderror
            </div>
            <div class="flex items-center gap-3 pt-2">
                <button type="submit"
                    class="bg-teal-700 hover:bg-teal-600 text-white font-bold px-6 py-3 rounded-xl transition-all shadow-md shadow-teal-700/10">Update</button>
                <a href="{{ route('admin.provinces.index') }}"
                    class="bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold px-6 py-3 rounded-xl transition-all">Batal</a>
            </div>
        </form>
    </div>
@endsection