@extends('layouts.app')

@section('title', 'Struktur Organisasi OPD')

@section('page-title', 'Struktur Organisasi OPD')

@section('content')
    <div class="container mx-auto px-6 md:px-12 lg:px-20 py-12">
        <!-- Tambahkan mt-10 di sini agar seluruh card turun sedikit -->
        <div class="bg-white rounded-2xl shadow-lg p-6 hover:shadow-2xl transition md:col-span-2 mt-6">
            <!-- Tambahkan mt-6 di sini juga jika ingin card turun lebih dalam -->
            <h3 class="text-2xl font-bold text-gray-900 mb-4 border-b pb-2">
                Struktur Organisasi
            </h3>
            <ul class="list-disc list-inside text-gray-600 leading-relaxed">
                @foreach ($strukturorganisasi as $item)
                    <div class="flex justify-center my-4">
                        <img src="{{ asset('storage/' . $item->image) }}" alt="Struktur Organisasi"
                            class="rounded-lg shadow-md">
                    </div>
                @endforeach
            </ul>
        </div>
    </div>
@endsection