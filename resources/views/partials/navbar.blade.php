<style>
    /* ======== GLOBAL FIX SCROLL & LAYOUT ======== */
    html,
    body {
        overflow-x: hidden;
        margin: 0;
        padding: 0;
    }

    * {
        box-sizing: border-box;
    }

    /* ======== NAVBAR FIXED ======== */
    header#navbar {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        z-index: 9999;
        background-color: #ffffff;
        transition: all 0.3s ease;
    }

    header#navbar.scrolled {
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.15);
        padding-top: 6px !important;
        padding-bottom: 6px !important;
    }

    /* ======== DESKTOP DROPDOWN ======== */
    .dropdown-content {
        position: absolute;
        min-width: 220px;
        background-color: #ffffff;
        border: 1px solid #ddd;
        border-radius: 6px;
        box-shadow: 0px 8px 16px rgba(0, 0, 0, 0.15);
        z-index: 50;
        opacity: 0;
        transform: translateY(10px);
        visibility: hidden;
        transition: opacity 0.3s ease, transform 0.3s ease;
    }

    .dropdown-content a {
        padding: 10px 16px;
        display: block;
        text-decoration: none;
        transition: background 0.2s;
        color: #333;
    }

    .dropdown-content a:hover {
        background-color: #f2f2f2;
        color: #16a34a;
    }

    .dropdown:hover .dropdown-content {
        opacity: 1;
        transform: translateY(0);
        visibility: visible;
    }

    .dropdown:hover .dropdown-button {
        color: #16a34a;
    }

    /* ======== MOBILE MENU ANIMATION ======== */
    #mobileMenu {
        max-height: 0;
        overflow: hidden;
        opacity: 0;
        transition: max-height 0.4s ease, opacity 0.3s ease;
    }

    #mobileMenu.show {
        max-height: 1000px;
        opacity: 1;
    }

    /* ======== MOBILE MENU STYLE ======== */
    .mobile-menu-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 12px 0;
        cursor: pointer;
        font-weight: 500;
    }

    .mobile-menu-item:hover {
        color: #16a34a;
    }

    .submenu {
        display: none;
        flex-direction: column;
        padding-left: 16px;
        border-top: 1px solid #eee;
    }

    .submenu a {
        padding: 8px 0;
        font-size: 14px;
        color: #333;
        text-decoration: none;
    }

    .submenu a:hover {
        background-color: #f9f9f9;
        color: #16a34a;
    }

    .arrow {
        transition: transform 0.3s;
    }

    .arrow.open {
        transform: rotate(180deg);
    }

    .menu-divider {
        border-bottom: 1px solid #e2e2e2;
    }

    .menu-active {
        color: #16a34a !important;
        font-weight: bold !important;
    }
</style>

<!-- ======== HEADER NAVBAR ======== -->
<header id="navbar">
    <div class="w-full max-w-screen-xl mx-auto flex items-center justify-between py-4 px-6">
        <!-- Logo -->
        <div class="flex items-center gap-3">
            <a href="{{ url('/') }}" class="flex items-center gap-3 hover:opacity-80 transition-opacity duration-200">
                <img src="{{ asset('images/logopertanian.png') }}" alt="logo" class="h-14 w-auto object-contain">
                <div class="flex flex-col">
                    <span class="text-xl font-bold text-gray-900">Dinas Lingkungan Hidup, Kehutanan dan Pertanahan</span>
                    <span class="text-sm font-semibold text-gray-700">Provinsi Papua Selatan</span>
                </div>
            </a>
        </div>

        <!-- Desktop Menu -->
        <nav class="hidden md:flex gap-6">
            <a href="{{ route('home') }}"
                class="{{ request()->routeIs('home') ? 'menu-active' : 'hover:text-green-600' }}">Beranda</a>

            <div class="dropdown relative">
                <button
                    class="dropdown-button {{ request()->routeIs('sambutan', 'profil-badanOPD', 'tupoksiOPD', 'struktur-organisasiOPD') ? 'menu-active' : '' }}">
                    Profil &#129171;
                </button>
                <div class="dropdown-content">
                    <a href="{{ route('sambutan') }}"
                        class="{{ request()->routeIs('sambutan') ? 'menu-active' : '' }}">Sambutan Kepala Badan</a>
                    <a href="{{ route('profil-badanOPD') }}"
                        class="{{ request()->routeIs('profil-badanOPD') ? 'menu-active' : '' }}">Profil Badan</a>
                    <a href="{{ route('tupoksiOPD') }}"
                        class="{{ request()->routeIs('tupoksiOPD') ? 'menu-active' : '' }}">Tugas Pokok & Fungsi</a>
                    <a href="{{ route('struktur-organisasiOPD') }}"
                        class="{{ request()->routeIs('struktur-organisasiOPD') ? 'menu-active' : '' }}">Struktur
                        Organisasi</a>
                </div>
            </div>

            <div class="dropdown relative">
                <button
                    class="dropdown-button {{ request()->routeIs('sekretariat', 'bidang-politik', 'bidang-kesatuan-bangsa') ? 'menu-active' : '' }}">
                    Unit Kerja &#129171;
                </button>
                <div class="dropdown-content">
                    <a href="{{ route('sekretariat') }}"
                        class="{{ request()->routeIs('sekretariat') ? 'menu-active' : '' }}">Sekretariat</a>
                    <a href="{{ route('bidang-politik') }}"
                        class="{{ request()->routeIs('bidang-politik') ? 'menu-active' : '' }}">Bidang Politik</a>
                    <a href="{{ route('bidang-kesatuan-bangsa') }}"
                        class="{{ request()->routeIs('bidang-kesatuan-bangsa') ? 'menu-active' : '' }}">Bidang Kesatuan
                        Bangsa</a>
                </div>
            </div>

            <div class="dropdown relative">
                <button
                    class="dropdown-button {{ request()->routeIs('programKegiatanOPD', 'produkHukumOPD') ? 'menu-active' : '' }}">
                    Dokumen &#129171;
                </button>
                <div class="dropdown-content">
                    <a href="{{ route('programKegiatanOPD') }}"
                        class="{{ request()->routeIs('programKegiatanOPD') ? 'menu-active' : '' }}">Program Kegiatan</a>
                    <a href="{{ route('produkHukumOPD') }}"
                        class="{{ request()->routeIs('produkHukumOPD') ? 'menu-active' : '' }}">Produk Hukum</a>
                </div>
            </div>

            <div class="dropdown relative">
                <button
                    class="dropdown-button {{ request()->routeIs('berita-terbaru', 'kategori') ? 'menu-active' : '' }}">
                    Berita &#129171;
                </button>
                <div class="dropdown-content">
                    <a href="{{ route('berita-terbaru') }}"
                        class="{{ request()->routeIs('berita-terbaru') ? 'menu-active' : '' }}">Berita Terbaru</a>
                    <a href="{{ route('kategori') }}"
                        class="{{ request()->routeIs('kategori') ? 'menu-active' : '' }}">Kategori</a>
                </div>
            </div>

            <a href="{{ route('galeriOPD') }}"
                class="{{ request()->routeIs('galeriOPD') ? 'menu-active' : 'hover:text-green-600' }}">Galeri</a>
            <a href="{{ route('kontakOP') }}"
                class="{{ request()->routeIs('kontakOP') ? 'menu-active' : 'hover:text-green-600' }}">Kontak</a>
        </nav>

        <!-- Hamburger -->
        <button id="hamburger" class="md:hidden flex items-center focus:outline-none">
            <svg id="icon-hamburger" xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-gray-800" fill="none"
                viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
            <svg id="icon-close" xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-gray-800 hidden" fill="none"
                viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </div>

    <!-- Mobile Menu -->
    <div id="mobileMenu" class="md:hidden bg-white shadow-lg border-t">
        <nav class="flex flex-col p-4">
            <a href="{{ route('home') }}"
                class="py-2 menu-divider {{ request()->routeIs('home') ? 'menu-active' : '' }}">Beranda</a>

            <!-- Submenu Mobile -->
            <div class="menu-divider">
                <div
                    class="mobile-menu-item {{ request()->routeIs('sambutan', 'profil-badanOPD', 'tupoksiOPD', 'struktur-organisasiOPD') ? 'menu-active' : '' }}">
                    <span>Profil</span>
                    <svg class="h-4 w-4 arrow" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </div>
                <div class="submenu">
                    <a href="{{ route('sambutan') }}"
                        class="{{ request()->routeIs('sambutan') ? 'menu-active' : '' }}">Sambutan Kepala Badan</a>
                    <a href="{{ route('profil-badanOPD') }}"
                        class="{{ request()->routeIs('profil-badanOPD') ? 'menu-active' : '' }}">Profil Badan</a>
                    <a href="{{ route('tupoksiOPD') }}"
                        class="{{ request()->routeIs('tupoksiOPD') ? 'menu-active' : '' }}">Tugas Pokok & Fungsi</a>
                    <a href="{{ route('struktur-organisasiOPD') }}"
                        class="{{ request()->routeIs('struktur-organisasiOPD') ? 'menu-active' : '' }}">Struktur
                        Organisasi</a>
                </div>
            </div>

            <div class="menu-divider">
                <div
                    class="mobile-menu-item {{ request()->routeIs('sekretariat', 'bidang-politik', 'bidang-kesatuan-bangsa') ? 'menu-active' : '' }}">
                    <span>Unit Kerja</span>
                    <svg class="h-4 w-4 arrow" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </div>
                <div class="submenu">
                    <a href="{{ route('sekretariat') }}"
                        class="{{ request()->routeIs('sekretariat') ? 'menu-active' : '' }}">Sekretariat</a>
                    <a href="{{ route('bidang-politik') }}"
                        class="{{ request()->routeIs('bidang-politik') ? 'menu-active' : '' }}">Bidang Politik</a>
                    <a href="{{ route('bidang-kesatuan-bangsa') }}"
                        class="{{ request()->routeIs('bidang-kesatuan-bangsa') ? 'menu-active' : '' }}">Bidang Kesatuan
                        Bangsa</a>
                </div>
            </div>

            <div class="menu-divider">
                <div
                    class="mobile-menu-item {{ request()->routeIs('programKegiatanOPD', 'produkHukumOPD') ? 'menu-active' : '' }}">
                    <span>Dokumen</span>
                    <svg class="h-4 w-4 arrow" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </div>
                <div class="submenu">
                    <a href="{{ route('programKegiatanOPD') }}"
                        class="{{ request()->routeIs('programKegiatanOPD') ? 'menu-active' : '' }}">Program Kegiatan</a>
                    <a href="{{ route('produkHukumOPD') }}"
                        class="{{ request()->routeIs('produkHukumOPD') ? 'menu-active' : '' }}">Produk Hukum</a>
                </div>
            </div>

            <div class="menu-divider">
                <div
                    class="mobile-menu-item {{ request()->routeIs('berita-terbaru', 'kategori') ? 'menu-active' : '' }}">
                    <span>Berita</span>
                    <svg class="h-4 w-4 arrow" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </div>
                <div class="submenu">
                    <a href="{{ route('berita-terbaru') }}"
                        class="{{ request()->routeIs('berita-terbaru') ? 'menu-active' : '' }}">Berita Terbaru
                        <a href="{{ route('kategori') }}"
                            class="{{ request()->routeIs('kategori') ? 'menu-active' : '' }}">Kategori</a>
                </div>
            </div>

            <a href="{{ route('galeriOPD') }}"
                class="py-2 menu-divider {{ request()->routeIs('galeriOPD') ? 'menu-active' : '' }}">Galeri</a>
            <a href="{{ route('kontakOP') }}"
                class="py-2 {{ request()->routeIs('kontakOP') ? 'menu-active' : '' }}">Kontak</a>
        </nav>
    </div>
</header>

<!-- ======== SCRIPT INTERAKTIF ======== -->
<script>
    const navbar = document.getElementById('navbar');
    const hamburger = document.getElementById('hamburger');
    const mobileMenu = document.getElementById('mobileMenu');
    const iconHamburger = document.getElementById('icon-hamburger');
    const iconClose = document.getElementById('icon-close');

    hamburger.addEventListener('click', () => {
        mobileMenu.classList.toggle('show');
        iconHamburger.classList.toggle('hidden');
        iconClose.classList.toggle('hidden');
    });

    const menuItems = document.querySelectorAll('.mobile-menu-item');
    menuItems.forEach(item => {
        item.addEventListener('click', () => {
            const submenu = item.nextElementSibling;
            const arrow = item.querySelector('.arrow');

            document.querySelectorAll('.submenu').forEach(sm => {
                if (sm !== submenu) sm.style.display = 'none';
            });
            document.querySelectorAll('.arrow').forEach(a => {
                if (a !== arrow) a.classList.remove('open');
            });

            if (submenu.style.display === 'flex') {
                submenu.style.display = 'none';
                arrow.classList.remove('open');
            } else {
                submenu.style.display = 'flex';
                arrow.classList.add('open');
            }
        });
    });

    window.addEventListener('scroll', () => {
        if (window.scrollY > 10) {
            navbar.classList.add('scrolled');
        } else {
            navbar.classList.remove('scrolled');
        }
    });
</script>