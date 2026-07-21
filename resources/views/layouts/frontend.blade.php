<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Favicon -->
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <title>@yield('title', 'ExploreID – Sistem Informasi Destinasi Wisata Indonesia')</title>
    <meta name="description"
        content="@yield('meta_description', 'Temukan berbagai destinasi wisata menarik dari seluruh Indonesia.')">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Poppins:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    <!-- Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #FAFAF9;
            color: #1F2937;
        }

        h1,
        h2,
        h3,
        h4,
        h5,
        h6 {
            font-family: 'Poppins', sans-serif;
        }
    </style>
</head>

<body class="min-h-screen flex flex-col antialiased">
    <!-- Navbar -->
    <nav x-data="{ open: false }"
        class="sticky top-0 z-50 bg-white/80 backdrop-blur-md border-b border-gray-100 transition-all duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20">
                <!-- Logo & Brand -->
                <div class="flex items-center">
                    <a href="{{ route('home') }}" class="flex items-center gap-2.5 group">
                        <div
                            class="bg-teal-700 text-white p-2 rounded-xl transition-all duration-300 group-hover:bg-teal-600 shadow-md shadow-teal-700/20">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.5"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M9 6.75V15m6-6v8.25m.503 3.498 4.875-2.437c.381-.19.622-.58.622-1.006V4.82c0-.836-.88-1.38-1.628-1.006l-3.869 1.934c-.317.159-.69.159-1.006 0L9.503 3.252a1.125 1.125 0 0 0-1.006 0L3.622 5.689C3.24 5.88 3 6.27 3 6.695V19.18c0 .836.88 1.38 1.628 1.006l3.869-1.934c.317-.159.69-.159 1.006 0l4.994 2.497c.317.158.69.158 1.006 0Z" />
                            </svg>
                        </div>
                        <span
                            class="font-extrabold text-2xl tracking-tight text-gray-900 group-hover:text-teal-700 transition-colors">
                            Explore<span class="text-teal-600 font-medium">ID</span>
                        </span>
                    </a>
                </div>

                <!-- Desktop Navigation Menu -->
                <div class="hidden md:flex items-center space-x-1">
                    <a href="{{ route('home') }}"
                        class="px-4 py-2 rounded-xl text-sm font-semibold transition-all duration-200 {{ request()->routeIs('home') ? 'bg-teal-50 text-teal-700' : 'text-gray-600 hover:text-teal-700 hover:bg-gray-50' }}">
                        Home
                    </a>
                    <a href="{{ route('destinations.index') }}"
                        class="px-4 py-2 rounded-xl text-sm font-semibold transition-all duration-200 {{ request()->routeIs('destinations.*') ? 'bg-teal-50 text-teal-700' : 'text-gray-600 hover:text-teal-700 hover:bg-gray-50' }}">
                        Destinasi
                    </a>
                    <a href="{{ route('home') }}#kategori"
                        class="px-4 py-2 rounded-xl text-sm font-semibold text-gray-600 hover:text-teal-700 hover:bg-gray-50 transition-all duration-200">
                        Kategori
                    </a>
                    <a href="{{ route('pages.tentang') }}"
                        class="px-4 py-2 rounded-xl text-sm font-semibold transition-all duration-200 {{ request()->routeIs('pages.tentang') ? 'bg-teal-50 text-teal-700' : 'text-gray-600 hover:text-teal-700 hover:bg-gray-50' }}">
                        Tentang
                    </a>
                    <a href="{{ route('pages.kontak') }}"
                        class="px-4 py-2 rounded-xl text-sm font-semibold transition-all duration-200 {{ request()->routeIs('pages.kontak') ? 'bg-teal-50 text-teal-700' : 'text-gray-600 hover:text-teal-700 hover:bg-gray-50' }}">
                        Kontak
                    </a>
                </div>

                <!-- CTA Button (Dashboard for authenticated users only) -->
                <div class="hidden md:flex items-center">
                    @auth
                        <a href="{{ route('dashboard') }}"
                            class="inline-flex items-center gap-2 bg-teal-700 hover:bg-teal-800 text-white text-sm font-semibold px-5 py-2.5 rounded-xl shadow-md shadow-teal-700/10 transition-all duration-300 hover:shadow-lg hover:shadow-teal-700/20">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M17.982 18.725A7.488 7.488 0 0 0 12 15.75a7.488 7.488 0 0 0-5.982 2.975m11.963 0a9 9 0 1 0-11.963 0m11.963 0A8.966 8.966 0 0 1 12 21a8.966 8.966 0 0 1-5.982-2.275M15 9.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                            </svg>
                            Dashboard
                        </a>
                    @endauth
                </div>

                <!-- Hamburger menu button -->
                <div class="-mr-2 flex items-center md:hidden">
                    <button @click="open = ! open"
                        class="inline-flex items-center justify-center p-2 rounded-xl text-gray-500 hover:text-teal-700 hover:bg-gray-50 focus:outline-none transition duration-150">
                        <svg class="h-6 h-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                            <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex"
                                stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 6h16M4 12h16M4 18h16" />
                            <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden"
                                stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Responsive Mobile Navigation Menu -->
        <div :class="{'block': open, 'hidden': ! open}" class="hidden md:hidden bg-white border-b border-gray-100">
            <div class="px-2 pt-2 pb-3 space-y-1 sm:px-3">
                <a href="{{ route('home') }}"
                    class="block px-4 py-2.5 rounded-xl text-base font-semibold {{ request()->routeIs('home') ? 'bg-teal-50 text-teal-700' : 'text-gray-600 hover:text-teal-700' }}">Home</a>
                <a href="{{ route('destinations.index') }}"
                    class="block px-4 py-2.5 rounded-xl text-base font-semibold {{ request()->routeIs('destinations.*') ? 'bg-teal-50 text-teal-700' : 'text-gray-600 hover:text-teal-700' }}">Destinasi</a>
                <a href="{{ route('home') }}#kategori" @click="open = false"
                    class="block px-4 py-2.5 rounded-xl text-base font-semibold text-gray-600 hover:text-teal-700">Kategori</a>
                <a href="{{ route('pages.tentang') }}"
                    class="block px-4 py-2.5 rounded-xl text-base font-semibold {{ request()->routeIs('pages.tentang') ? 'bg-teal-50 text-teal-700' : 'text-gray-600 hover:text-teal-700' }}">Tentang</a>
                <a href="{{ route('pages.kontak') }}"
                    class="block px-4 py-2.5 rounded-xl text-base font-semibold {{ request()->routeIs('pages.kontak') ? 'bg-teal-50 text-teal-700' : 'text-gray-600 hover:text-teal-700' }}">Kontak</a>
                @auth
                    <div class="border-t border-gray-100 my-2 pt-2">
                        <a href="{{ route('dashboard') }}"
                            class="flex items-center justify-center gap-2 bg-teal-700 text-white px-4 py-2.5 rounded-xl text-base font-semibold">Dashboard</a>
                    </div>
                @endauth
            </div>
        </div>
    </nav>

    <!-- Main Content Area -->
    <main class="flex-grow">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-gray-900 text-gray-400 py-12 mt-auto border-t border-gray-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <!-- Info Section -->
                <div class="md:col-span-2 space-y-4">
                    <a href="{{ route('home') }}" class="flex items-center gap-2.5">
                        <div class="bg-teal-700 text-white p-2 rounded-xl">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.5"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M9 6.75V15m6-6v8.25m.503 3.498 4.875-2.437c.381-.19.622-.58.622-1.006V4.82c0-.836-.88-1.38-1.628-1.006l-3.869 1.934c-.317.159-.69.159-1.006 0L9.503 3.252a1.125 1.125 0 0 0-1.006 0L3.622 5.689C3.24 5.88 3 6.27 3 6.695V19.18c0 .836.88 1.38 1.628 1.006l3.869-1.934c.317-.159.69-.159 1.006 0l4.994 2.497c.317.158.69.158 1.006 0Z" />
                            </svg>
                        </div>
                        <span class="font-extrabold text-2xl tracking-tight text-white">
                            Explore<span class="text-teal-400 font-medium">ID</span>
                        </span>
                    </a>
                    <p class="text-sm leading-relaxed text-gray-400 max-w-sm">
                        ExploreID adalah platform sistem informasi pariwisata yang menyajikan informasi destinasi wisata
                        terbaik di seluruh penjuru Indonesia secara lengkap dan terpercaya.
                    </p>
                </div>

                <!-- Navigation Links -->
                <div class="space-y-4">
                    <h3 class="text-white font-semibold text-lg">Tautan Cepat</h3>
                    <ul class="space-y-2 text-sm">
                        <li><a href="{{ route('home') }}" class="hover:text-teal-400 transition-colors">Home</a></li>
                        <li><a href="{{ route('destinations.index') }}"
                                class="hover:text-teal-400 transition-colors">Cari Destinasi</a></li>
                        <li><a href="{{ route('pages.tentang') }}" class="hover:text-teal-400 transition-colors">Tentang
                                Kami</a></li>
                        <li><a href="{{ route('pages.kontak') }}"
                                class="hover:text-teal-400 transition-colors">Kontak</a></li>
                    </ul>
                </div>

                <!-- Socials & Contacts -->
                <div class="space-y-4">
                    <h3 class="text-white font-semibold text-lg">Kontak Resmi</h3>
                    <ul class="space-y-2.5 text-sm">
                        <li class="flex items-center gap-2.5">
                            <svg class="w-4 h-4 text-teal-400" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75" />
                            </svg>
                            <a href="mailto:info@exploreid.id"
                                class="hover:text-teal-400 transition-colors">info@exploreid.id</a>
                        </li>
                        <li class="flex items-center gap-2.5">
                            <svg class="w-4 h-4 text-teal-400" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24">
                                <rect width="20" height="20" x="2" y="2" rx="5" ry="5" />
                                <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z" />
                                <line x1="17.5" x2="17.51" y1="6.5" y2="6.5" />
                            </svg>
                            <a href="https://instagram.com/exploreid" target="_blank"
                                class="hover:text-teal-400 transition-colors">@exploreid</a>
                        </li>
                        <!-- <li class="flex items-center gap-2.5">
                            <svg class="w-4 h-4 text-teal-400" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24">
                                <path
                                    d="M15 22v-4a4.8 4.8 0 0 0-1-3.5c3 0 6-2 6-5.5.08-1.25-.27-2.48-1-3.5.28-1.15.28-2.35 0-3.5 0 0-1 0-3 1.5-2.64-.5-5.36-.5-8 0C6 2 5 2 5 2c-.3 1.15-.3 2.35 0 3.5A5.403 5.403 0 0 0 4 9c0 3.5 3 5.5 6 5.5-.39.49-.68 1.05-.85 1.65-.17.6-.22 1.23-.15 1.85v4" />
                                <path d="M9 18c-4.51 2-5-2-7-2" />
                            </svg>
                            <a href="https://github.com/exploreid" target="_blank"
                                class="hover:text-teal-400 transition-colors">github.com/exploreid</a>
                        </li> -->
                    </ul>
                </div>
            </div>

            <div class="border-t border-gray-800 mt-10 pt-6 text-center text-xs text-gray-500">
                <p>&copy; {{ date('Y') }} ExploreID.</p>
            </div>
        </div>
    </footer>

    <!-- SweetAlert2 Scripts -->
    @if(session('success'))
        <script>
            window.addEventListener('DOMContentLoaded', () => {
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: "{{ session('success') }}",
                    confirmButtonColor: '#0f766e',
                });
            });
        </script>
    @endif

    @if(session('error'))
        <script>
            window.addEventListener('DOMContentLoaded', () => {
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal!',
                    text: "{{ session('error') }}",
                    confirmButtonColor: '#e11d48',
                });
            });
        </script>
    @endif

    @if($errors->any())
        <script>
            window.addEventListener('DOMContentLoaded', () => {
                Swal.fire({
                    icon: 'error',
                    title: 'Validasi Gagal!',
                    html: '<ul class="text-left text-xs list-disc pl-4 space-y-1">@foreach($errors->all() as $error)<li>{!! addslashes($error) !!}</li>@endforeach</ul>',
                    confirmButtonColor: '#e11d48',
                });
            });
        </script>
    @endif

</body>

</html>