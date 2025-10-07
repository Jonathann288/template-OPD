@extends('layouts.admin')
@section('title', 'Manajemen Kontak')
@section('page-title', 'Manajemen Kontak')

@section('content')
    <style>
        /* Snackbar di pojok kanan atas */
        #snackbar {
            position: fixed;
            top: 1rem;
            right: 1rem;
            z-index: 99999;
            background-color: #333;
            color: white;
            padding: 0.75rem 1.5rem;
            border-radius: 0.5rem;
            display: none;
            font-weight: 500;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.2);
        }
    </style>

    <div class="container mx-auto px-4">

        <!-- Tombol Tambah -->
        <button onclick="openModal('createModal')"
            class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded mb-4 transition duration-200">
            + Tambah Kontak
        </button>

        <!-- Tabel data -->
        <div class="overflow-x-auto bg-white rounded-lg shadow">
            <table class="min-w-full border border-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 border-b font-semibold text-left">No</th>
                        <th class="px-4 py-3 border-b font-semibold text-left w-96">Embed Maps</th>
                        <th class="px-4 py-3 border-b font-semibold text-left">Alamat</th>
                        <th class="px-4 py-3 border-b font-semibold text-left">Kontak</th>
                        <th class="px-4 py-3 border-b font-semibold text-left">Email</th>
                        <th class="px-4 py-3 border-b font-semibold text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($kontak as $item)
                        <tr class="hover:bg-gray-50 transition duration-150">
                            <td class="px-4 py-3 border-b">{{ $loop->iteration }}</td>
                            <td class="px-4 py-3 border-b">
                                <div class="w-96 h-48 overflow-hidden">
                                    {!! $item->embed_maps !!}
                                </div>
                            </td>
                            <td class="px-4 py-3 border-b">{!! $item->alamat !!}</td>
                            <td class="px-4 py-3 border-b">{{ $item->notlp }}</td>
                            <td class="px-4 py-3 border-b">{{ $item->email }}</td>
                            <td class="px-4 py-3 border-b text-center">
                                <div class="flex justify-center space-x-2">
                                    <button onclick="openModal('editModal{{ $item->id }}')"
                                        class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded text-sm transition duration-200">
                                        Edit
                                    </button>
                                    <button data-id="{{ $item->id }}"
                                        class="btn-delete bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded text-sm transition duration-200">
                                        Hapus
                                    </button>
                                    <form action="{{ route('kontakOPD-Admin.destroy', $item->id) }}" method="POST"
                                        class="delete-form hidden" data-id="{{ $item->id }}">
                                        @csrf
                                        @method('DELETE')
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal Tambah -->
    <div id="createModal" class="hidden fixed inset-0 z-[9999] flex items-center justify-center bg-black bg-opacity-50 p-4">
        <div class="bg-white rounded-lg shadow-xl w-full max-w-2xl max-h-[90vh] overflow-y-auto">
            <div class="flex justify-between items-center px-6 py-4 border-b bg-blue-600 text-white rounded-t-lg">
                <h5 class="font-semibold text-lg">Tambah Kontak</h5>
                <button onclick="closeModal('createModal')" class="text-white hover:text-gray-200 text-xl">&times;</button>
            </div>
            <form action="{{ route('kontakOPD-Admin.store') }}" method="POST" class="p-6">
                @csrf
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Embed Maps<span
                            class="text-red-500">*</span></label>
                    <textarea id="embed_maps" name="embed_maps" rows="5"
                        class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition duration-200"
                        required></textarea>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Alamat<span
                            class="text-red-500">*</span></label>
                    <textarea id="alamat" name="alamat" rows="5"
                        class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition duration-200"
                        required></textarea>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Kontak<span
                            class="text-red-500">*</span></label>
                    <input type="text" name="notlp" class="w-full border border-gray-300 rounded-lg px-4 py-2" required>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Email<span
                            class="text-red-500">*</span></label>
                    <input type="email" name="email" class="w-full border border-gray-300 rounded-lg px-4 py-2" required>
                </div>
                <div class="flex justify-end space-x-3 pt-4">
                    <button type="button" onclick="closeModal('createModal')"
                        class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-100 transition duration-200">Batal</button>
                    <button type="submit"
                        class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition duration-200">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Edit -->
    @foreach ($kontak as $item)
        <div id="editModal{{ $item->id }}"
            class="hidden fixed inset-0 z-[9999] flex items-center justify-center bg-black bg-opacity-50 p-4">
            <div class="bg-white rounded-lg shadow-xl w-full max-w-2xl max-h-[90vh] overflow-y-auto">
                <div class="flex justify-between items-center px-6 py-4 border-b bg-blue-600 text-white rounded-t-lg">
                    <h5 class="font-semibold text-lg">Edit Kontak</h5>
                    <button onclick="closeModal('editModal{{ $item->id }}')"
                        class="text-white hover:text-gray-200 text-xl">&times;</button>
                </div>
                <form action="{{ route('kontakOPD-Admin.update', $item->id) }}" method="POST" class="p-6">
                    @csrf
                    @method('PUT')
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Embed Maps</label>
                        <textarea id="editEmbed{{ $item->id }}" name="embed_maps" rows="5"
                            class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition duration-200"
                            required>{{ $item->embed_maps }}</textarea>
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Alamat</label>
                        <textarea id="editAlamat{{ $item->id }}" name="alamat" rows="5"
                            class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition duration-200"
                            required>{{ $item->alamat }}</textarea>
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Kontak</label>
                        <input type="text" name="notlp" class="w-full border border-gray-300 rounded-lg px-4 py-2"
                            value="{{ $item->notlp }}" required>
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                        <input type="email" name="email" class="w-full border border-gray-300 rounded-lg px-4 py-2"
                            value="{{ $item->email }}" required>
                    </div>
                    <div class="flex justify-end space-x-3 pt-4">
                        <button type="button" onclick="closeModal('editModal{{ $item->id }}')"
                            class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-100 transition duration-200">Batal</button>
                        <button type="submit"
                            class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg transition duration-200">Update</button>
                    </div>
                </form>
            </div>
        </div>
    @endforeach

    <!-- Snackbar -->
    <div id="snackbar"></div>

    <script>
        function openModal(id) { document.getElementById(id).classList.remove('hidden'); }
        function closeModal(id) { document.getElementById(id).classList.add('hidden'); }

        // Delete button
        document.querySelectorAll('.btn-delete').forEach(btn => {
            btn.addEventListener('click', function () {
                let form = this.closest('div').querySelector('.delete-form');
                if (!form) return;

                if (confirm('Yakin ingin menghapus data ini? Data yang sudah dihapus tidak bisa dikembalikan!')) {
                    form.submit();
                }
            });
        });

        // Snackbar
        function showSnackbar(message, bgColor = '#333') {
            const snackbar = document.getElementById('snackbar');
            snackbar.innerText = message;
            snackbar.style.backgroundColor = bgColor;
            snackbar.style.display = 'block';
            snackbar.style.opacity = '1';
            setTimeout(() => {
                snackbar.style.opacity = '0';
                setTimeout(() => snackbar.style.display = 'none', 300);
            }, 3000);
        }

        document.addEventListener('DOMContentLoaded', function () {
            @if(session('success'))
                showSnackbar("{{ session('success') }}", "#16a34a"); // hijau
            @elseif(session('error'))
                showSnackbar("{{ session('error') }}", "#e53e3e"); // merah
            @endif
        });
    </script>
@endsection