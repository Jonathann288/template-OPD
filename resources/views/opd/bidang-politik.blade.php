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

        /* Optional: styling hover table row */
        table tbody tr:hover {
            background-color: #f9fafb;
        }
    </style>
    <div class="container mx-auto px-6 md:px-12 lg:px-20 py-12">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-10">

            <div class="bg-white rounded-2xl shadow-lg p-6 hover:shadow-2xl transition md:col-span-2">
                <h3 class="text-2xl font-bold text-gray-900 mb-4 border-b pb-2">
                    Tugas Pokok & Fungsi Bidang Politik
                </h3>
                <ul class="list-disc list-inside text-gray-600 leading-relaxed space-y-2 ck-content">
                    @foreach ($bidangpolitik as $item)
                        {!! $item->description !!}
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
@endsection