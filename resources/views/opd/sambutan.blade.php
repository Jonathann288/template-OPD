@extends('layouts.app')

@section('title', 'Sambutan Kepala Badan')
@section('page-title', 'Sambutan')

@section('content')
    <div>
        <section class="relative py-20 bg-white-50">

            <!-- Background -->
            <div class="absolute inset-0">
                <img src="{{ asset('images/bg-sambutan.jpg') }}" alt="Background Kata Sambutan"
                    class="w-full h-full object-cover opacity-40">
            </div>

            <div class="container mx-auto px-6 md:px-12 lg:px-20">
                <div class="grid grid-cols-1 md:grid-cols-2 items-center gap-12">

                    @if($katasambutan)
                        <div class="flex flex-col items-center animate-zoomIn">
                            <div>
                                <img src="{{ $katasambutan->image ? asset('storage/' . $katasambutan->image) : asset('assets/img/default.jpg') }}"
                                    alt="Foto {{ $katasambutan->nama_kepala_badan ?? 'Kepala Badan' }}"
                                    class="w-full h-auto">
                                <div class="mt-4 text-center">
                                    <p class="text-md font-bold text-gray-900">
                                        Kepala Dinas Lingkungan Hidup, Kehutanan, dan Pertanahan
                                    </p>
                                    <p class="text-gray-800 italic text-base">
                                        - {{ $katasambutan->nama_kepala_badan ?? 'Belum Tersedia' }} -
                                    </p>
                                </div>
                            </div>
                        </div>


                        <div class="text-gray-800 animate-fadeInUp">
                            <h2
                                class="text-3xl md:text-4xl font-extrabold mb-6 text-gray-900 relative inline-block text-center md:text-left">
                                Kata Sambutan
                                <span class="block w-20 h-1 bg-green-500 mx-auto md:mx-0 mt-2 rounded"></span>
                            </h2>

                            <p class="text-lg leading-relaxed text-gray-600">
                                {!! $katasambutan->deskripsi ?? 'Deskripsi sambutan belum tersedia.' !!}
                            </p>
                        </div>
                    @else
                        <p class="text-center text-gray-500">Belum ada sambutan tersedia.</p>
                    @endif

                </div>
            </div>
        </section>
    </div>
@endsection

@section('scripts')
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const fadeTargets = document.querySelectorAll(".animate-fadeInUp");
            const zoomTargets = document.querySelectorAll(".animate-zoomIn");

            fadeTargets.forEach((el) => {
                el.classList.add("opacity-0", "translate-y-6", "transition-all", "duration-1000");
            });

            zoomTargets.forEach((el) => {
                el.classList.add("opacity-0", "scale-90", "transition-all", "duration-1000");
            });

            const observer = new IntersectionObserver(
                (entries) => {
                    entries.forEach((entry) => {
                        if (entry.isIntersecting) {
                            if (entry.target.classList.contains("animate-fadeInUp")) {
                                entry.target.classList.remove("opacity-0", "translate-y-6");
                                entry.target.classList.add("opacity-100", "translate-y-0");
                            }

                            if (entry.target.classList.contains("animate-zoomIn")) {
                                entry.target.classList.remove("opacity-0", "scale-90");
                                entry.target.classList.add("opacity-100", "scale-100");
                            }

                            observer.unobserve(entry.target);
                        }
                    });
                },
                { threshold: 0.1 }
            );

            fadeTargets.forEach((el) => observer.observe(el));
            zoomTargets.forEach((el) => observer.observe(el));
        });
    </script>
@endsection