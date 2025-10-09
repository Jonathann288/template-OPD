@extends('layouts.app')

@section('title', 'Dashboard')

@section('hero')
    <section id="hero" class="relative overflow-hidden min-h-screen bg-center bg-no-repeat bg-fixed"
        style="padding-top: 0; background-image: url('{{ asset('images/sampul2.jpg') }}'); background-size: cover; background-position: top;">

        <div class="container mx-auto text-center px-6 relative z-10 text-white opacity-0 -translate-x-10 transition duration-700 ease-out"
            style="margin-top: 200px;" data-animate>

            <h1 class="text-4xl md:text-5xl font-extrabold mb-6">
                {{ $sampul ? $sampul->title : 'Judul Sampul Belum Ada' }}
            </h1>

            <p class="text-lg text-white max-w-2xl mx-auto mb-8">
                {{ $sampul ? $sampul->description : 'Deskripsi Sampul Belum Ada' }}
            </p>
        </div>

        <div class="absolute top-0 left-0 w-full h-full bg-gray-800/60"></div>
        <div class="absolute -top-20 -right-20 w-96 h-96 bg-gray-600 rounded-full blur-3xl opacity-30"></div>
        <div class="absolute bottom-0 -left-20 w-96 h-96 bg-gray-600 rounded-full blur-3xl opacity-30"></div>

        <div class="absolute bottom-6 left-1/2 transform -translate-x-1/2 z-20">
            <button id="scrollDownBtn" class="animate-bounce">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10 text-white hover:text-green-400" fill="none"
                    viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                </svg>
            </button>
        </div>
    </section>
@endsection

@section('content')
    <section class="relative py-20 overflow-hidden">
        <div class="absolute inset-0">
            <img src="{{ asset('images/bg-sambutan.jpg') }}" alt="Background Kata Sambutan"
                class="w-full h-full object-cover opacity-40">
        </div>

        <div class="relative container mx-auto px-6 md:px-12 lg:px-20">
            <div class="grid grid-cols-1 md:grid-cols-2 items-center gap-12 md:gap-16">
                <div class="flex justify-center order-1 md:order-1 opacity-0 -translate-x-10 transition duration-700 ease-out"
                    data-animate>
                    <div class="border-white w-[100%] md:w-[80%] lg:w-[60%] h-auto object-cover">
                        <img src="{{ $katasambutan->image ? asset('storage/' . $katasambutan->image) : asset('assets/img/default.jpg') }}"
                            alt="Foto {{ $katasambutan->name }}">
                        <div class="mt-4">
                            <p class="text-md font-bold text-gray-900 text-left">
                                Kepala Dinas Lingkungan Hidup, Kehutanan, dan Pertanahan
                            </p>
                            <p class="text-gray-800 italic text-left">
                                {{ $katasambutan->nama_kepala_badan }}
                            </p>
                        </div>
                    </div>
                </div>

                <div class="text-gray-800 opacity-0 md:translate-x-10 translate-x-0 transition duration-700 ease-out order-2 md:order-2"
                    data-animate>
                    <h2
                        class="text-3xl md:text-4xl font-extrabold mb-6 text-gray-900 relative inline-block text-center md:text-left">
                        Kata Sambutan
                        <span class="block w-20 h-1 bg-green-500 mx-auto md:mx-0 mt-2 rounded"></span>
                    </h2>
                    @php
                        // Ambil teks bersih tanpa tag HTML
                        $cleanText = strip_tags($katasambutan->deskripsi);

                        // Batasi jumlah karakter untuk preview
                        $katasambutan = \Illuminate\Support\Str::limit($cleanText, 1000, '...');
                    @endphp

                    <p class="text-lg leading-relaxed text-gray-600 mb-4 max-w-full md:max-w-xl">
                        {!! $katasambutan !!}
                    </p>

                    <a href="{{ route('sambutan') }}" class="text-green-600 hover:underline font-medium inline-block">
                        Lihat Selengkapnya →
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section class="mt-16">
        <h2 class="text-2xl md:text-3xl font-extrabold mb-8 text-gray-900 relative text-center mx-auto opacity-0 -translate-x-10 transition duration-700 ease-out"
            data-animate>
            Berita Terbaru
            <span class="block w-16 h-1 bg-green-500 mt-2 rounded mx-auto"></span>
        </h2>
    </section>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 justify-center px-6 md:px-12 lg:px-20 mb-20">
        @foreach ($berita as $item)
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-2xl transition group opacity-0 -translate-x-10 transition duration-700 ease-out"
                data-animate>
                <div class="relative w-full h-48 overflow-hidden">
                    <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->judul }}"
                        class="w-full h-full object-cover transform group-hover:scale-110 transition duration-500">
                </div>

                <div class="p-5">
                    <h3 class="text-lg font-bold mb-2">{{ $item->title }}</h3>
                    <p class="text-sm text-gray-500 mb-3">{{ $item->created_at->format('d M Y') }} | {{ $item->category }}</p>
                    <a href="{{ route('berita-terbaru') }}"
                        class="text-green-600 hover:underline mt-3 inline-block font-medium">
                        Baca Selengkapnya →
                    </a>
                </div>
            </div>
        @endforeach
    </div>

    <section class="py-20 bg-white">
        <div class="container mx-auto px-6 md:px-12 lg:px-20">
            <h2 class="text-3xl md:text-4xl font-extrabold text-center mb-12 text-gray-900 relative opacity-0 -translate-x-10 transition duration-700 ease-out"
                data-animate>
                Galeri Kegiatan
                <span class="block w-20 h-1 bg-green-500 mx-auto mt-2 rounded"></span>
            </h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
                @foreach($fotos as $foto)
                    <div class="relative overflow-hidden rounded-2xl shadow-lg group opacity-0 -translate-x-10 transition duration-700 ease-out"
                        data-animate>
                        <img src="{{ asset('storage/' . $foto->image) }}" alt="{{ $foto->judul }}"
                            class="w-full h-64 object-cover transform group-hover:scale-110 transition duration-500">
                        <div
                            class="absolute inset-0 bg-black bg-opacity-40 opacity-0 group-hover:opacity-100 transition duration-500 flex items-center justify-center">
                            <span class="text-white text-lg font-semibold">{!! $foto->deskripsi !!}</span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Tambahkan CSS Reset untuk CKEditor --}}
    <style>
        .ckeditor-content * {
            margin: 0 !important;
            padding: 0 !important;
            text-align: justify !important;
            max-width: 100% !important;
            word-wrap: break-word;
            box-sizing: border-box;
        }

        .ckeditor-content p,
        .ckeditor-content div {
            margin-bottom: 1rem !important;
        }

        .ckeditor-content img {
            max-width: 100% !important;
            height: auto !important;
        }
    </style>
@endsection

@section('scripts')
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const elements = document.querySelectorAll('[data-animate]');
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.remove('opacity-0', '-translate-x-10');
                        observer.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.1 });
            elements.forEach(el => observer.observe(el));

            const scrollBtn = document.getElementById('scrollDownBtn');
            scrollBtn.addEventListener('click', function () {
                const nextSection = document.querySelector('section.relative.py-20');
                if (nextSection) {
                    nextSection.scrollIntoView({ behavior: 'smooth' });
                }
            });
        });
    </script>
@endsection