@extends('layouts.admin')
@section('title', 'Kelola Provinsi')
@section('content')
    <div class="space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h2 class="text-2xl font-bold text-gray-900">Daftar Provinsi</h2>
                <p class="text-gray-500 text-sm mt-1">Kelola data provinsi wisata Indonesia.</p>
            </div>
            <a href="{{ route('admin.provinces.create') }}"
                class="inline-flex items-center gap-1.5 bg-teal-700 hover:bg-teal-600 text-white text-sm font-bold px-5 py-3 rounded-xl transition-all shadow-md shadow-teal-700/10">
                <x-icons.plus class="w-4 h-4" /> Tambah Provinsi
            </a>
        </div>
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-gray-50 text-gray-500 uppercase text-xs tracking-wider">
                        <tr>
                            <th class="px-6 py-4 font-semibold w-16">#</th>
                            <th class="px-6 py-4 font-semibold">Nama Provinsi</th>
                            <th class="px-6 py-4 font-semibold">Slug</th>
                            <th class="px-6 py-4 font-semibold text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($provinces as $index => $province)
                            <tr class="hover:bg-gray-50/60 transition-colors">
                                <td class="px-6 py-4 text-gray-400 font-medium">{{ $provinces->firstItem() + $index }}</td>
                                <td class="px-6 py-4 font-semibold text-gray-900">{{ $province->name }}</td>
                                <td class="px-6 py-4 text-gray-500"><code
                                        class="bg-gray-100 px-2 py-0.5 rounded text-xs">{{ $province->slug }}</code></td>
                                <td class="px-6 py-4 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('admin.provinces.edit', $province) }}"
                                            class="p-2 text-gray-500 hover:text-teal-700 hover:bg-teal-50 rounded-lg transition-colors"
                                            title="Edit">
                                            <x-icons.edit class="w-4 h-4" />
                                        </a>
                                        <form action="{{ route('admin.provinces.destroy', $province) }}" method="POST"
                                            onsubmit="return confirm('Apakah Anda yakin ingin menghapus provinsi ini?')">
                                            @csrf @method('DELETE')
                                            <button type="submit"
                                                class="p-2 text-gray-500 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition-colors"
                                                title="Hapus">
                                                <x-icons.trash class="w-4 h-4" />
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-8 text-center text-gray-400">Belum ada data provinsi.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div>{{ $provinces->links() }}</div>
    </div>
@endsection