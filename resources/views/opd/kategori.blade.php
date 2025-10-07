@extends('layouts.app')

@section('title', 'Profil Badan OPD')
@section('page-title', 'Profil Badan OPD')

@section('content')
    <style>
        /* Hover warna hijau untuk ikon Font Awesome dan teks */
        .hover-group:hover i::before,
        .hover-group:hover h2 {
            color: #16a34a;
            /* green-600 Tailwind */
        }
    </style>

    <div class="flex justify-center">
        <div class="w-full max-w-6xl px-4 md:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div
                    class="flex items-center gap-6 bg-white rounded-xl p-6 shadow transform transition hover:scale-110 hover-group">
                    <i class="fa-solid fa-briefcase text-3xl"></i>
                    <div>
                        <a href="#">
                            <h2 class="font-semibold text-lg mb-2">Agenda</h2>
                        </a>
                        <p class="text-gray-500 text-base">Agenda Kegiatan</p>
                    </div>
                </div>
                <div
                    class="flex items-center gap-6 bg-white rounded-xl p-6 shadow transform transition hover:scale-110 hover-group">
                    <i class="fa-solid fa-newspaper text-3xl"></i>
                    <div>
                        <a href="#">
                            <h2 class="font-semibold text-lg mb-2">Artikel</h2>
                        </a>
                        <p class="text-gray-500 text-base">Berisi artikel-artikel umum</p>
                    </div>
                </div>
                <div
                    class="flex items-center gap-6 bg-white rounded-xl p-6 shadow transform transition hover:scale-110 hover-group">
                    <i class="fa-solid fa-wifi text-3xl"></i>
                    <div>
                        <a href="#">
                            <h2 class="font-semibold text-lg mb-2">Berita</h2>
                        </a>
                        <p class="text-gray-500 text-base">Berita seputar kesbang & papsel</p>
                    </div>
                </div>
                <div
                    class="flex items-center gap-6 bg-white rounded-xl p-6 shadow transform transition hover:scale-110 hover-group">
                    <i class="fa-solid fa-binoculars text-3xl"></i>
                    <div>
                        <a href="#">
                            <h2 class="font-semibold text-lg mb-2">Berita Lain</h2>
                        </a>
                        <p class="text-gray-500 text-base">Berita selain berita utama</p>
                    </div>
                </div>
                <div
                    class="flex items-center gap-6 bg-white rounded-xl p-6 shadow transform transition hover:scale-110 hover-group">
                    <i class="fa-solid fa-dove text-3xl"></i>
                    <div>
                        <a href="#">
                            <h2 class="font-semibold text-lg mb-2">Budaya</h2>
                        </a>
                        <p class="text-gray-500 text-base">Kategori kebudayaan masyarakat</p>
                    </div>
                </div>
                <div
                    class="flex items-center gap-6 bg-white rounded-xl p-6 shadow transform transition hover:scale-110 hover-group">
                    <i class="fa-solid fa-bell text-3xl"></i>
                    <div>
                        <a href="#">
                            <h2 class="font-semibold text-lg mb-2">Info Umum</h2>
                        </a>
                        <p class="text-gray-500 text-base">Berisi informasi berita secara umum/campur-campur</p>
                    </div>
                </div>
                <div
                    class="flex items-center gap-6 bg-white rounded-xl p-6 shadow transform transition hover:scale-110 hover-group">
                    <i class="fa-solid fa-bullhorn text-3xl"></i>
                    <div>
                        <a href="#">
                            <h2 class="font-semibold text-lg mb-2">Informasi Masyarakat</h2>
                        </a>
                        <p class="text-gray-500 text-base">Informasi untuk masyarakat</p>
                    </div>
                </div>
                <div
                    class="flex items-center gap-6 bg-white rounded-xl p-6 shadow transform transition hover:scale-110 hover-group">
                    <i class="fa-solid fa-heart-pulse text-3xl"></i>
                    <div>
                        <a href="#">
                            <h2 class="font-semibold text-lg mb-2">Kesehatan</h2>
                        </a>
                        <p class="text-gray-500 text-base">Kategori kesehatan</p>
                    </div>
                </div>
                <div
                    class="flex items-center gap-6 bg-white rounded-xl p-6 shadow transform transition hover:scale-110 hover-group">
                    <i class="fa-solid fa-volleyball text-3xl"></i>
                    <div>
                        <a href="#">
                            <h2 class="font-semibold text-lg mb-2">Olahraga</h2>
                        </a>
                        <p class="text-gray-500 text-base">Kategori olahraga</p>
                    </div>
                </div>
                <div
                    class="flex items-center gap-6 bg-white rounded-xl p-6 shadow transform transition hover:scale-110 hover-group">
                    <i class="fa-solid fa-building text-3xl"></i>
                    <div>
                        <a href="#">
                            <h2 class="font-semibold text-lg mb-2">Pemerintahan</h2>
                        </a>
                        <p class="text-gray-500 text-base">Seputar pemerintahan</p>
                    </div>
                </div>
                <div
                    class="flex items-center gap-6 bg-white rounded-xl p-6 shadow transform transition hover:scale-110 hover-group">
                    <i class="fa-solid fa-medal text-3xl"></i>
                    <div>
                        <a href="#">
                            <h2 class="font-semibold text-lg mb-2">Potensi</h2>
                        </a>
                        <p class="text-gray-500 text-base">Potensi daerah</p>
                    </div>
                </div>
                <div
                    class="flex items-center gap-6 bg-white rounded-xl p-6 shadow transform transition hover:scale-110 hover-group">
                    <i class="fa-solid fa-scale-balanced text-3xl"></i>
                    <div>
                        <a href="#">
                            <h2 class="font-semibold text-lg mb-2">Produk Hukum</h2>
                        </a>
                        <p class="text-gray-500 text-base">Produk hukum</p>
                    </div>
                </div>
                <div
                    class="flex items-center gap-6 bg-white rounded-xl p-6 shadow transform transition hover:scale-110 hover-group">
                    <i class="fa-solid fa-building-wheat text-3xl"></i>
                    <div>
                        <a href="#">
                            <h2 class="font-semibold text-lg mb-2">SKPD</h2>
                        </a>
                        <p class="text-gray-500 text-base">Satuan Kerja Perangkat Daerah</p>
                    </div>
                </div>
                <div
                    class="flex items-center gap-6 bg-white rounded-xl p-6 shadow transform transition hover:scale-110 hover-group">
                    <i class="fa-solid fa-umbrella-beach text-3xl"></i>
                    <div>
                        <a href="#">
                            <h2 class="font-semibold text-lg mb-2">Wisata</h2>
                        </a>
                        <p class="text-gray-500 text-base">Kategori tempat wisata dan travel mancanegara maupun nasional</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection