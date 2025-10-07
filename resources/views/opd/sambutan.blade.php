@extends('layouts.app')

@section('title', 'Sambutan Kepala Badan')
@section('page-title', 'sambutan')

@section('content')
    <div>
        <section class="relative py-20 bg-white-50">
            <div class="container mx-auto px-6 md:px-12 lg:px-20">
                <div class="grid grid-cols-1 md:grid-cols-2 items-center gap-12">

                    @foreach ($katasambutan as $sambutan)
                        <div class="flex justify-center animate-zoomIn">
                            <img src="{{ $sambutan->image ? asset('storage/' . $sambutan->image) : asset('assets/img/default.jpg') }}"
                                alt="Foto {{ $sambutan->name }}">
                        </div>
                    @endforeach


                    <!-- Sambutan -->
                    <div class="text-gray-800 animate-fadeInUp">
                        @foreach ($katasambutan as $sambutan)
                            <h2 class="text-3xl md:text-4xl font-extrabold mb-6 text-gray-900 relative inline-block">
                                {{ $sambutan->judul }}
                                <span class="block w-20 h-1 bg-green-500 mx-auto mt-2 rounded"></span>
                            </h2>
                        @endforeach


                        <div>
                            @foreach ($katasambutan as $sambutan)
                                <p class="text-lg leading-relaxed text-gray-600 mb-6">
                                    {!! $sambutan->deskripsi !!}
                                </p>
                            @endforeach


                            <div class="mt-6">
                                <p class="text-lg font-bold text-gray-900">
                                    Kepala Badan OPD
                                </p>
                                @foreach ($katasambutan as $sambutan)
                                    <p class="text-gray-600 italic text-base">
                                        {{ $sambutan->nama_kepala_badan }}
                                    </p>
                                @endforeach
                            </div>
                        </div>
                    </div>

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

            // Tambahkan state awal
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
                { threshold: 0.1 } // turunkan threshold agar lebih mudah terlihat
            );

            fadeTargets.forEach((el) => observer.observe(el));
            zoomTargets.forEach((el) => observer.observe(el));
        });
    </script>
@endsection