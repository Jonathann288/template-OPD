@extends('layouts.app')

@section('title', 'Kontak OPD')
@section('page-title', 'Kontak OPD')

@section('content')
    @foreach ($kontak as $item)
        <div class="space-y-1">
            <!-- Google Maps Embed -->
            <div class="flex justify-center mt-8">

                <div class="w-full max-w-4xl h-0 relative" style="padding-bottom: 30%;">
                    {!! str_replace(
                '<iframe',
                '<iframe class="absolute top-0 left-0 w-full h-full"',
                $item->embed_maps
            ) !!}
                </div>

            </div>

            <div class="flex justify-center">
                <div class="w-[1200px]">
                    <div class="flex items-center gap-6 bg-white rounded-xl p-6">
                        <i class="fa-solid fa-location-dot text-3xl"></i>
                        <div>
                            <a>
                                <h2 class="font-semibold text-lg mb-2">Alamat</h2>
                            </a>
                            <p class="text-gray-500 text-base">{{ $item->alamat }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex justify-center">
                <div class="w-[1200px]">
                    <div class="flex items-center gap-6 bg-white rounded-xl p-6">
                        <i class="fa-solid fa-phone text-3xl"></i>
                        <div>
                            <a>
                                <h2 class="font-semibold text-lg mb-2">Telepon</h2>
                            </a>
                            <p class="text-gray-500 text-base">{{ $item->notlp }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex justify-center">
                <div class="w-[1200px]">
                    <div class="flex items-center gap-6 bg-white rounded-xl p-6">
                        <i class="fa-solid fa-envelope text-3xl"></i>
                        <div>
                            <a>
                                <h2 class="font-semibold text-lg mb-2">Email</h2>
                            </a>
                            <p class="text-gray-500 text-base">{{ $item->email }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
@endsection