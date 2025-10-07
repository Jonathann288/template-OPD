@extends('layouts.app')

@section('title', 'Dashboard')

@section('hero')
    <section id="hero" class="relative overflow-hidden min-h-screen bg-center bg-no-repeat bg-fixed pt-28"
        style="background-image: url('{{ asset('images/sampul2.jpg') }}'); background-size: cover;">

        <div class="container mx-auto text-center px-6 relative z-10 text-white opacity-0 -translate-x-10 transition duration-700 ease-out"
            style="margin-top: 200px;" data-animate>

            <h1 class="text-4xl md:text-5xl font-extrabold mb-6">
                {{ $sampul ? $sampul->title : 'Judul Sampul Belum Ada' }}
            </h1>

            <p class="text-lg text-white max-w-2xl mx-auto mb-8">
                {{ $sampul ? $sampul->description : 'deskripsi Sampul Belum Ada' }}
            </p>
        </div>

        <!-- Overlay abu-abu -->
        <div class="absolute top-0 left-0 w-full h-full bg-gray-800/60"></div>

        <!-- Lingkaran blur abu-abu -->
        <div class="absolute -top-20 -right-20 w-96 h-96 bg-gray-600 rounded-full blur-3xl opacity-30"></div>
        <div class="absolute bottom-0 -left-20 w-96 h-96 bg-gray-600 rounded-full blur-3xl opacity-30"></div>

        <!-- Arrow Down -->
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
    <section class="relative py-20 bg-white-50">
        <div class="container mx-auto px-6 md:px-12 lg:px-20">
            <div class="grid grid-cols-1 md:grid-cols-2 items-center gap-12">

                <!-- Sambutan di kiri -->
                <div class="text-gray-800 opacity-0 translate-x-10 transition duration-700 ease-out" data-animate>
                    <h2 class="text-3xl md:text-4xl font-extrabold mb-6 text-gray-900 relative inline-block">
                        {{ $katasambutan->judul }}
                        <span class="block w-20 h-1 bg-green-500 mx-auto mt-2 rounded"></span>
                    </h2>

                    <div>
                        <p class="text-lg leading-relaxed text-gray-600 mb-6">
                            {!! $katasambutan->deskripsi !!}
                        </p>

                        <div class="mt-6">
                            <p class="text-lg font-bold text-gray-900">
                                Kepala Badan OPD
                            </p>
                            <p class="text-gray-600 italic text-base">
                                {{$katasambutan->nama_kepala_badan}}
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Foto Kepala Badan di kanan -->
                <div class="flex justify-center opacity-0 -translate-x-10 transition duration-700 ease-out" data-animate>
                    <img src="{{ asset('storage/' . $katasambutan->image) }}" alt="Kepala Badan"
                        class="rounded-md shadow-2xl w-100 h-[28rem] object-cover">
                </div>

            </div>
        </div>
    </section>


    <!-- Berita Terbaru -->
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
                <!-- Gambar -->
                <div class="relative w-full h-48 overflow-hidden">
                    <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->judul }}"
                        class="w-full h-full object-cover transform group-hover:scale-110 transition duration-500">
                </div>

                <!-- Konten -->
                <div class="p-5">
                    <h3 class="text-lg font-bold mb-2">{{ $item->title }}</h3>
                    <p class="text-sm text-gray-500 mb-3">{{ $item->created_at->format('d M Y') }} | {{ $item->category }}</p>
                    <a href="{{ route('berita-terbaru') }}" style="color: #16a34a !important;"
                        class="hover:underline mt-3 inline-block font-medium">
                        Baca Selengkapnya →
                    </a>

                </div>
            </div>
        @endforeach
    </div>


    <!-- Gallery -->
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
@endsection

@section('scripts')
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            // Animasi fade-in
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

            // Scroll arrow
            const scrollBtn = document.getElementById('scrollDownBtn');
            scrollBtn.addEventListener('click', function () {
                // Scroll ke section content berikutnya
                const nextSection = document.querySelector('section.relative.py-20'); // sesuaikan selector section berikutnya
                if (nextSection) {
                    nextSection.scrollIntoView({ behavior: 'smooth' });
                }
            });
        });
    </script>
@endsection