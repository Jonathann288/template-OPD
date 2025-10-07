@extends('layouts.admin')

@section('title', 'Galeri Video')
@section('page-title', 'Manajemen Galeri Video')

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

        /* Modal */
        .modal {
            position: fixed;
            inset: 0;
            background-color: rgba(0, 0, 0, 0.5);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 10000;
        }

        .modal-content {
            background-color: white;
            border-radius: 0.5rem;
            padding: 1.5rem;
            max-width: 400px;
            width: 100%;
        }
    </style>

    <div class="container mx-auto px-4">

        {{-- Form Tambah Video --}}
        <div class="bg-white shadow rounded p-4 mb-6">
            <h2 class="text-lg font-bold mb-3">Tambah Video Baru</h2>
            <form action="{{ route('admin.galeri-VideoAdmin.store') }}" method="POST" id="addVideoForm">
                @csrf
                <div class="mb-3">
                    <label class="block font-semibold">Link Video (YouTube/Embed)<span class="text-red-500">*</span></label>
                    <input type="text" name="link" class="w-full border rounded p-2"
                        placeholder="https://www.youtube.com/embed/xxxx" required>
                </div>
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Simpan</button>
            </form>
        </div>

        {{-- Daftar Video --}}
        <div class="bg-white shadow rounded p-4">
            <h2 class="text-lg font-bold mb-3">Daftar Video</h2>
            @forelse($videos as $video)
                <div class="border-b py-3 flex justify-between items-center">
                    <iframe width="300" height="200" src="{{ $video->link }}" frameborder="0" allowfullscreen></iframe>
                    <button class="bg-red-600 text-white px-3 py-1 rounded btn-delete" data-id="{{ $video->id }}">Hapus</button>

                    <form action="{{ route('admin.galeri-VideoAdmin.destroy', $video->id) }}" method="POST"
                        class="delete-form hidden" data-id="{{ $video->id }}">
                        @csrf
                        @method('DELETE')
                    </form>
                </div>
            @empty
                <p>Tidak ada video.</p>
            @endforelse
        </div>
    </div>

    {{-- Modal Konfirmasi Hapus --}}
    <div id="deleteModal" class="modal">
        <div class="modal-content">
            <h3 class="text-lg font-semibold mb-2">Yakin ingin menghapus video ini?</h3>
            <p class="mb-4 text-gray-600">Data yang sudah dihapus tidak bisa dikembalikan!</p>
            <div class="flex justify-end space-x-3">
                <button id="confirmDeleteBtn" class="bg-red-600 text-white px-4 py-2 rounded">Ya, Hapus</button>
                <button onclick="closeDeleteModal()" class="bg-gray-300 text-gray-800 px-4 py-2 rounded">Batal</button>
            </div>
        </div>
    </div>

    {{-- Snackbar --}}
    <div id="snackbar"></div>

    <script>
        let deleteForm;

        // Tombol hapus
        document.querySelectorAll('.btn-delete').forEach(btn => {
            btn.addEventListener('click', function () {
                const id = this.dataset.id;
                deleteForm = document.querySelector(`.delete-form[data-id="${id}"]`);
                openDeleteModal();
            });
        });

        function openDeleteModal() {
            document.getElementById('deleteModal').style.display = 'flex';
        }

        function closeDeleteModal() {
            document.getElementById('deleteModal').style.display = 'none';
            deleteForm = null;
        }

        // Konfirmasi hapus
        document.getElementById('confirmDeleteBtn').addEventListener('click', function () {
            if (deleteForm) {
                deleteForm.submit();
            }
        });

        // Snackbar function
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