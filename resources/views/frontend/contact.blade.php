@extends('layouts.frontend')

@section('title', 'Kontak - ExploreID')

@section('content')
    <section class="bg-teal-900 py-16 relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-br from-teal-950 to-teal-800 opacity-90"></div>
        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-3xl md:text-4xl font-extrabold text-white tracking-tight">Hubungi Kami</h1>
            <p class="mt-3 text-teal-200 max-w-lg mx-auto">Punya pertanyaan atau saran? Jangan ragu untuk menghubungi tim
                kami.</p>
        </div>
    </section>

    <section class="py-16 md:py-24">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <!-- Contact Info -->
                <div class="bg-white rounded-3xl p-8 shadow-sm border border-gray-100 space-y-6">
                    <h2 class="text-2xl font-bold text-gray-900">Informasi Kontak</h2>
                    <div class="space-y-5">
                        <div class="flex items-start gap-4">
                            <div class="p-3 bg-teal-50 rounded-xl text-teal-600 shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75" />
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm font-bold text-gray-900">Email</p>
                                <p class="text-sm text-gray-600 mt-0.5">info@exploreid.id</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-4">
                            <div class="p-3 bg-teal-50 rounded-xl text-teal-600 shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 0 0 2.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 0 1-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 0 0-1.091-.852H4.5A2.25 2.25 0 0 0 2.25 4.5v2.25Z" />
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm font-bold text-gray-900">Telepon</p>
                                <p class="text-sm text-gray-600 mt-0.5">+62 812 3456 7890</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-4">
                            <div class="p-3 bg-teal-50 rounded-xl text-teal-600 shrink-0">
                                <x-icons.map-pin class="w-5 h-5" />
                            </div>
                            <div>
                                <p class="text-sm font-bold text-gray-900">Alamat</p>
                                <p class="text-sm text-gray-600 mt-0.5">Jl. Merdeka No. 123, Jakarta, Indonesia</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Static Info Card -->
                <div class="bg-teal-50 rounded-3xl p-8 border border-teal-100 flex flex-col justify-center space-y-5">
                    <h2 class="text-2xl font-bold text-gray-900">Jam Layanan</h2>
                    <div class="space-y-3 text-sm">
                        <div class="flex justify-between items-center bg-white rounded-xl px-4 py-3 border border-gray-100">
                            <span class="font-semibold text-gray-700">Senin – Jumat</span>
                            <span class="text-teal-700 font-bold">08:00 – 17:00 WIB</span>
                        </div>
                        <div class="flex justify-between items-center bg-white rounded-xl px-4 py-3 border border-gray-100">
                            <span class="font-semibold text-gray-700">Sabtu</span>
                            <span class="text-teal-700 font-bold">09:00 – 14:00 WIB</span>
                        </div>
                        <div class="flex justify-between items-center bg-white rounded-xl px-4 py-3 border border-gray-100">
                            <span class="font-semibold text-gray-700">Minggu</span>
                            <span class="text-rose-500 font-bold">Tutup</span>
                        </div>
                    </div>
                    <p class="text-xs text-gray-500 pt-2">* Kontak kami melalui email untuk respons tercepat.</p>
                </div>
            </div>
        </div>
    </section>
@endsection