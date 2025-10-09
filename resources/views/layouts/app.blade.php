<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="{{ asset('images/logodlhkp.png') }}" type="image/png">
    <title>@yield('title', 'Dinas Lingkungan Hidup, Kehutanan, dan Pertanahan')</title>

    <!-- Meta SEO -->
    <meta name="description" content="Dinas Lingkungan Hidup, Kehutanan, dan Pertanahan Provinsi Papua Selatan.">
    <meta name="keywords"
        content="DLHKP Papua Selatan, lingkungan hidup, kehutanan, pertanahan, Merauke, pemerintah">
    <meta name="author" content="Dinas Lingkungan Hidup, Kehutanan, dan Pertanahan Provinsi Papua Selatan">
    <meta name="robots" content="index, follow">
    <meta property="og:image" content="{{ asset('images/logodlhkp.png') }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta name="twitter:card" content="summary_large_image">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        /* === LOADING OPENING (hanya di beranda) === */
        #loading-opening {
            position: fixed;
            inset: 0;
            background: white;
            z-index: 9999;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            transition: opacity 0.8s ease;
        }

        #loading-opening img {
            width: 320px;
            height: auto;
            margin-bottom: 20px;
            animation: zoomIn 1s ease-in-out;
        }

        /* === LOADING NAVIGASI (antar halaman) === */
        #loading-page {
            position: fixed;
            inset: 0;
            background: white;
            z-index: 9998;
            display: none;
            justify-content: center;
            align-items: center;
        }

        #loading-page .spinner {
            border: 5px solid #e5e7eb;
            border-top: 5px solid #16a34a;
            border-radius: 50%;
            width: 50px;
            height: 50px;
            animation: spin 0.8s linear infinite;
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }

        @keyframes zoomIn {
            from {
                transform: scale(0.7);
                opacity: 0;
            }

            to {
                transform: scale(1);
                opacity: 1;
            }
        }

        /* Navbar sticky */
        .navbar-fixed {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 50;
            background-color: white;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        main {
            padding-top: 5rem;
        }

        html,
        body {
            overflow-x: hidden;
        }
    </style>
</head>

<body class="bg-white text-gray-900 font-sans">

    <!-- LOADING OPENING -->
    <div id="loading-opening">
        <img src="{{ asset('images/logodlhkp.png') }}" alt="Logo">
    </div>

    <!-- LOADING PAGE (navigasi antar halaman) -->
    <div id="loading-page">
        <div class="spinner"></div>
    </div>

    <!-- CONTENT -->
    <div id="content" style="display:none;">
        <div class="navbar-fixed">
            @include('partials.navbar')
        </div>

        @yield('hero')

        <main class="pt-20 min-h-screen flex flex-col">
            @yield('content')

            {{-- Footer --}}
            <footer class="bg-gray-800 text-white mt-auto">
                <div class="container mx-auto px-6 py-12 grid grid-cols-1 md:grid-cols-4 gap-8">
                    <div>
                        <div class="flex items-center gap-3 mb-4">
                            <img src="{{ asset('images/logodlhkp.png') }}" alt="Logo" class="w-16 h-15">
                            <div>
                                <h3 class="font-bold text-lg">Dinas Lingkungan Hidup</h3>
                                <p class="text-sm">PROVINSI PAPUA SELATAN</p>
                            </div>
                        </div>
                        <p class="text-sm mb-2 font-semibold">Alamat :</p>
                        <p class="text-sm mb-4">
                            Jl. Yobar 1 No.3, Rimba Jaya, Kec. Merauke, Kabupaten Merauke, Papua 99615
                        </p>
                        <p class="text-sm font-semibold">Kontak: <span class="font-normal">0812-7832-3511</span></p>
                        <p class="hover:underline cursor-pointer"
                            onclick="window.open('mailto:dlh@dlhprovinsipapuaselatan.id')">
                            Email: dlh@dlhprovinsipapuaselatan.id
                        </p>
                    </div>

                    <div>
                        <h3 class="font-semibold text-lg mb-4">Aplikasi</h3>
                        <ul class="space-y-2 text-sm">
                            <li><p class="hover:underline cursor-pointer"
                                onclick="window.open('https://srikandi.arsip.go.id/auth/login')">Srikandi</p></li>
                            <li><a href="#" class="hover:underline">Sistem Informasi Layanan</a></li>
                            <li><a href="#" class="hover:underline">E-Gov</a></li>
                        </ul>
                    </div>

                    <div>
                        <h3 class="font-semibold text-lg mb-4">Jam Pelayanan</h3>
                        <p class="text-sm mb-2">Jam Pelayanan DLH Papua Selatan:</p>
                        <ul class="space-y-2 text-sm">
                            <li><span class="font-bold">Senin - Kamis:</span> 07.30 - 16.00 WIT</li>
                            <li><span class="font-bold">Jumat:</span> 07.30 - 16.30 WIT</li>
                            <li><span class="font-bold">Sabtu - Minggu:</span> LIBUR</li>
                        </ul>
                    </div>
                </div>

                <div class="border-t border-gray-700"></div>

                <div class="text-center py-4 text-sm">
                    © 2025 <span class="font-bold">KOMINFO Papua Selatan, All Rights Reserved.</span>
                </div>
            </footer>
        </main>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const opening = document.getElementById("loading-opening");
            const pageLoader = document.getElementById("loading-page");
            const content = document.getElementById("content");

            const isHome = window.location.pathname === "/" || window.location.pathname === "/home";

            // Reset splash jika akses ulang ke beranda
            if (isHome) localStorage.removeItem("sudahOpening");

            const sudahOpening = localStorage.getItem("sudahOpening");

            if (!sudahOpening && isHome) {
                // Tampilkan splash screen di beranda
                window.addEventListener("load", function () {
                    setTimeout(() => {
                        opening.style.opacity = "0";
                        setTimeout(() => {
                            opening.style.display = "none";
                            content.style.display = "block";
                        }, 800);
                    }, 2500);
                });
                localStorage.setItem("sudahOpening", "true");
            } else {
                // Langsung tampilkan konten
                opening.style.display = "none";
                content.style.display = "block";
            }

            // === LOADING antar halaman ===
            document.querySelectorAll("a").forEach(link => {
                link.addEventListener("click", function (e) {
                    const href = this.getAttribute("href");
                    const isDownload = this.hasAttribute("download") || href.match(/\.(pdf|jpg|png|zip|docx|xlsx)$/i);
                    if (href && href.charAt(0) !== "#" && !href.startsWith("javascript") && !isDownload) {
                        e.preventDefault();
                        pageLoader.style.display = "flex";
                        setTimeout(() => {
                            window.location.href = href;
                        }, 300);
                    }
                });
            });
        });

        // === FIX: Agar saat tekan tombol BACK tidak stuck di loading ===
        window.addEventListener("pageshow", function (event) {
            const pageLoader = document.getElementById("loading-page");
            const opening = document.getElementById("loading-opening");
            const content = document.getElementById("content");

            // Jika halaman berasal dari cache (navigasi back/forward)
            if (event.persisted) {
                pageLoader.style.display = "none";
                opening.style.display = "none";
                content.style.display = "block";
            }
        });
    </script>

    @yield('scripts')
</body>
</html>
