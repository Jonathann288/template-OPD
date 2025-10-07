<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="{{ asset('images/logopertanian.png') }}" type="image/png">
    <title>@yield('title', 'Portal OPD')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        /* Fullscreen loader */
        #loading {
            position: fixed;
            inset: 0;
            background: white;
            z-index: 9999;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        /* Spinner */
        .spinner {
            border: 6px solid #e5e7eb;
            /* background ring */
            border-top: 6px solid #16a34a;
            /* ganti biru ke hijau */
            border-radius: 50%;
            width: 60px;
            height: 60px;
            animation: spin 1s linear infinite;
        }


        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }

        /* Scroll to top */
        #scrollTopBtn {
            position: fixed;
            bottom: 30px;
            right: 30px;
            z-index: 10000;
            display: none;
        }
    </style>
</head>

<body class="bg-white text-gray-900 font-sans">
    <!-- Loading screen -->
    <div id="loading">
        <div class="spinner"></div>
    </div>

    <div id="content" style="display:none;">
        @include('partials.navbar')

        {{-- Section hero opsional --}}
        @yield('hero')

        <!-- Content -->
        <main class="pt-20 min-h-screen flex flex-col">
            @yield('content')

            <footer class="bg-gray-800 text-white mt-auto">
                <div class="container mx-auto px-6 py-12 grid grid-cols-1 md:grid-cols-4 gap-8">

                    <!-- Logo dan Kontak -->
                    <div>
                        <div class="flex items-center gap-3 mb-4">
                            <img src="{{ asset('images/logopertanian.png') }}" alt="Logo" class="w-16 h-15">
                            <div>
                                <h3 class="font-bold text-lg">Dinas Lingkungan Hidup</h3>
                                <p class="text-sm">PROVINSI PAPUA SELATAN</p>
                            </div>
                        </div>
                        <p class="text-sm mb-2 font-semibold">Alamat :</p>
                        <p class="text-sm mb-4">
                            Jl. Yobar 1 No.3, Rimba Jaya, Kec. Merauke, Kabupaten Merauke, Papua 99615, Indonesia
                        </p>
                        <p class="text-sm font-semibold">Kontak: <span class="font-normal">0812-7832-3511</span></p>
                        <p class="text-sm font-semibold">Email:
                            <a href="mailto:dlh@dlhprovinsipapuaselatan.id" class="hover:underline">
                                dlh@dlhprovinsipapuaselatan.id
                            </a>
                        </p>
                        <div class="flex gap-4 mt-4">
                            <a href="#" class="p-2 border border-gray-400 rounded-full hover:bg-gray-700">
                                <!-- X / Twitter -->
                                <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24"
                                    class="w-5 h-5">
                                    <path
                                        d="M19.61 3H22l-5.45 6.23L23 21h-5.78l-4.54-6.65L7.54 21H2l6.29-7.23L2 3h5.79l4.07 6.02L16.85 3h2.76z" />
                                </svg>
                            </a>
                            <a href="#" class="p-2 border border-gray-400 rounded-full hover:bg-gray-700">
                                <!-- Facebook -->
                                <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24"
                                    class="w-5 h-5">
                                    <path
                                        d="M22 12a10 10 0 10-11.62 9.88V15.5H8.9V12h1.48V9.75c0-1.46.87-2.27 2.2-2.27.64 0 1.3.11 1.3.11v1.44h-.73c-.72 0-.95.45-.95.9V12h1.62l-.26 3.5h-1.36v6.38A10 10 0 0022 12z" />
                                </svg>
                            </a>
                            <a href="#" class="p-2 border border-gray-400 rounded-full hover:bg-gray-700">
                                <!-- Instagram -->
                                <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24"
                                    class="w-5 h-5">
                                    <path
                                        d="M7 2C4.243 2 2 4.243 2 7v10c0 2.757 2.243 5 5 5h10c2.757 0 5-2.243 5-5V7c0-2.757-2.243-5-5-5H7zm0 2h10c1.654 0 3 1.346 3 3v10c0 1.654-1.346 3-3 3H7c-1.654 0-3-1.346-3-3V7c0-1.654 1.346-3 3-3zm5 3a5 5 0 100 10 5 5 0 000-10zm0 2a3 3 0 110 6 3 3 0 010-6zm4.5-2a1.5 1.5 0 100 3 1.5 1.5 0 000-3z" />
                                </svg>
                            </a>
                            <a href="#" class="p-2 border border-gray-400 rounded-full hover:bg-gray-700">
                                <!-- YouTube -->
                                <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24"
                                    class="w-5 h-5">
                                    <path
                                        d="M23.498 6.186a2.995 2.995 0 00-2.11-2.12C19.505 3.5 12 3.5 12 3.5s-7.505 0-9.388.566a2.995 2.995 0 00-2.11 2.12A31.12 31.12 0 000 12a31.12 31.12 0 00.502 5.814 2.995 2.995 0 002.11 2.12C4.495 20.5 12 20.5 12 20.5s7.505 0 9.388-.566a2.995 2.995 0 002.11-2.12A31.12 31.12 0 0024 12a31.12 31.12 0 00-.502-5.814zM9.75 15.02V8.98L15.5 12l-5.75 3.02z" />
                                </svg>
                            </a>
                        </div>

                    </div>


                    <!-- Aplikasi -->
                    <div>
                        <h3 class="font-semibold text-lg mb-4">Aplikasi</h3>
                        <ul class="space-y-2 text-sm">
                            <li><a href="#" class="hover:underline">E-Office</a></li>
                            <li><a href="#" class="hover:underline">Sistem Informasi Layanan</a></li>
                            <li><a href="#" class="hover:underline">E-Gov</a></li>
                        </ul>
                    </div>

                    <!-- Jam Pelayanan -->
                    <div>
                        <h3 class="font-semibold text-lg mb-4">Jam Pelayanan</h3>
                        <p class="text-sm mb-2">Jam Pelayanan Dinas Lingkungan Hidup Papua Selatan :</p>
                        <ul class="space-y-2 text-sm">
                            <li><span class="font-bold">Senin - Kamis :</span> 07.30 - 16.00 WIT</li>
                            <li><span class="font-bold">Jumat :</span> 07.30 - 16.30 WIT</li>
                            <li><span class="font-bold">Sabtu - Minggu :</span> LIBUR</li>
                        </ul>
                    </div>
                </div>

                <!-- Garis -->
                <div class="border-t border-gray-700"></div>

                <!-- Copyright -->
                <div class="text-center py-4 text-sm">
                    © 2025
                    <span class="font-bold">KOMINFO Papua Selatan, All Rights Reserved.</span>
                </div>
            </footer>
        </main>
    </div>

    <!-- Tombol Scroll To Top -->
    <button id="scrollTopBtn" class="p-3 rounded-full bg-green-600 text-white shadow-lg hover:bg-green-700 transition">
        <!-- Heroicons: Arrow Up -->
        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"
            stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M5 15l7-7 7 7" />
        </svg>
    </button>

    <script>
        // Hilangkan loading saat halaman selesai dimuat
        window.addEventListener("load", function () {
            document.getElementById("loading").style.display = "none";
            document.getElementById("content").style.display = "block";
        });

        // Saat klik link, tampilkan loading lagi
        document.addEventListener("DOMContentLoaded", function () {
            document.querySelectorAll("a").forEach(function (link) {
                link.addEventListener("click", function (e) {
                    const href = this.getAttribute("href");
                    if (href && href.charAt(0) !== "#" && !href.startsWith("javascript")) {
                        document.getElementById("loading").style.display = "flex";
                        document.getElementById("content").style.display = "none";
                    }
                });
            });
        });

        // Scroll to top button
        const scrollBtn = document.getElementById("scrollTopBtn");

        window.addEventListener("scroll", function () {
            if (document.body.scrollTop > 200 || document.documentElement.scrollTop > 200) {
                scrollBtn.style.display = "block";
            } else {
                scrollBtn.style.display = "none";
            }
        });

        scrollBtn.addEventListener("click", function () {
            window.scrollTo({
                top: 0,
                behavior: "smooth"
            });
        });
    </script>

    @yield('scripts')
</body>

</html>