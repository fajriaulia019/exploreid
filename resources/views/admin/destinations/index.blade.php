@extends('layouts.admin')
@section('title', 'Kelola Destinasi')
@section('content')
    <div class="space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h2 class="text-2xl font-bold text-gray-900">Daftar Destinasi</h2>
                <p class="text-gray-500 text-sm mt-1">Kelola seluruh data destinasi wisata Indonesia.</p>
            </div>
            <a href="{{ route('admin.destinations.create') }}"
                class="inline-flex items-center gap-1.5 bg-teal-700 hover:bg-teal-600 text-white text-sm font-bold px-5 py-3 rounded-xl transition-all shadow-md shadow-teal-700/10">
                <x-icons.plus class="w-4 h-4" /> Tambah Destinasi
            </a>
        </div>
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-gray-50 text-gray-500 uppercase text-xs tracking-wider">
                        <tr>
                            <th class="px-6 py-4 font-semibold w-16">No</th>
                            <th class="px-6 py-4 font-semibold">Gambar</th>
                            <th class="px-6 py-4 font-semibold">Nama Destinasi</th>
                            <th class="px-6 py-4 font-semibold">Kategori</th>
                            <th class="px-6 py-4 font-semibold">Provinsi</th>
                            <th class="px-6 py-4 font-semibold">Status</th>
                            <th class="px-6 py-4 font-semibold text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($destinations as $index => $dest)
                            <tr class="hover:bg-gray-50/60 transition-colors">
                                <td class="px-6 py-4 text-gray-400 font-medium">{{ $destinations->firstItem() + $index }}</td>
                                <td class="px-6 py-4">
                                    <div class="w-16 h-12 rounded-xl overflow-hidden bg-gray-100 shrink-0">
                                        @if($dest->image)
                                            @if(str_contains($dest->image, 'http'))
                                                <img src="{{ $dest->image }}" alt="{{ $dest->title }}"
                                                    class="w-full h-full object-cover">
                                            @else
                                                <img src="{{ asset('storage/' . $dest->image) }}" alt="{{ $dest->title }}"
                                                    class="w-full h-full object-cover">
                                            @endif
                                        @else
                                            <div class="w-full h-full flex items-center justify-center text-gray-300">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.5"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909M3.75 21h16.5A1.5 1.5 0 0 0 21.75 19.5V4.5A1.5 1.5 0 0 0 20.25 3H3.75A1.5 1.5 0 0 0 2.25 4.5v15A1.5 1.5 0 0 0 3.75 21Z" />
                                                </svg>
                                            </div>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-6 py-4 font-semibold text-gray-900 max-w-[200px] truncate">{{ $dest->title }}</td>
                                <td class="px-6 py-4 text-gray-600">{{ $dest->category->name }}</td>
                                <td class="px-6 py-4 text-gray-600">{{ $dest->province->name }}</td>
                                <td class="px-6 py-4">
                                    <span
                                        class="px-2.5 py-1 rounded-lg text-xs font-bold {{ $dest->status === 'published' ? 'bg-teal-50 text-teal-700' : 'bg-amber-50 text-amber-700' }}">
                                        {{ $dest->status === 'published' ? 'Published' : 'Draft' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('admin.destinations.edit', $dest) }}"
                                            class="p-2 text-gray-500 hover:text-teal-700 hover:bg-teal-50 rounded-lg transition-colors"
                                            title="Edit">
                                            <x-icons.edit class="w-4 h-4" />
                                        </a>
                                        <form action="{{ route('admin.destinations.destroy', $dest) }}" method="POST"
                                            onsubmit="return confirm('Apakah Anda yakin ingin menghapus destinasi ini?')">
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
                                <td colspan="7" class="px-6 py-8 text-center text-gray-400">Belum ada data destinasi.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div>{{ $destinations->links() }}</div>
    </div>
@endsection
