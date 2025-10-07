@extends('layouts.app')

@section('title', 'Profil Badan OPD')
@section('page-title', 'Profil Badan OPD')

@section('content')
    <style>
        .ck-content ul,
        .ck-content ul li {
            list-style-type: disc;
            margin-left: 1.25rem; 
        }

        .ck-content ol,
        .ck-content ol li {
            list-style-type: decimal;
            margin-left: 1.25rem;
        }
    </style>

    <div class="container mx-auto px-6 md:px-12 lg:px-20 py-12">
        <div class="grid grid-cols-1 gap-10">

            <div class="bg-white rounded-2xl shadow-lg p-6 hover:shadow-2xl transition">
                <h3 class="text-2xl font-bold text-gray-900 mb-4 border-b pb-2">
                    Tugas Pokok & Fungsi
                </h3>

                <div class="prose text-gray-700 leading-relaxed ck-content">
                    @foreach ($tupoksi as $item)
                        {!! $item->description !!}
                    @endforeach
                </div>
            </div>

        </div>
    </div>
@endsection
