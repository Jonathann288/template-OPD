@extends('layouts.admin')

@section('title', 'Berita Admin')
@section('page-title', 'Berita Admin')

@section('content')
    <div class="container mx-auto px-4">

        <!-- Tombol Tambah -->
        <button onclick="openModal('createModal')"
            class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded mb-4 transition duration-200">
            + Tambah Berita
        </button>

        <!-- Tabel Berita -->
        <div class="overflow-x-auto bg-white rounded-lg shadow">
            <table class="min-w-full border border-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 border-b font-semibold text-left">No</th>
                        <th class="px-4 py-3 border-b font-semibold text-left">Judul</th>
                        <th class="px-4 py-3 border-b font-semibold text-left">Deskripsi</th>
                        <th class="px-4 py-3 border-b font-semibold text-center">Kategori</th>
                        <th class="px-4 py-3 border-b font-semibold text-center">Tanggal</th>
                        <th class="px-4 py-3 border-b font-semibold text-align-center">Gambar</th>
                        <th class="px-4 py-3 border-b font-semibold text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($berita as $item)
                        <tr class="hover:bg-gray-50 transition duration-150">
                            <td class="px-4 py-3 border-b">{{ $loop->iteration }}</td>
                            <td class="px-4 py-3 border-b">{{ $item->title }}</td>
                            <td class="px-4 py-3 border-b">{!! $item->description !!}</td>
                            <td class="px-4 py-3 border-b text-center">{{ $item->category }}</td>
                            <td class="px-4 py-3 border-b text-center">{{ $item->date }}</td>
                            <td class="px-4 py-3 border-b text-center">
                                @if ($item->image)
                                    <img src="{{ asset('storage/' . $item->image) }}" class="w-30 h-20 object-cover rounded border">
                                @else
                                    <span class="text-gray-500 text-sm">Tidak ada gambar</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 border-b text-center">
                                <div class="flex justify-center space-x-2">
                                    <button onclick="openModal('editModal{{ $item->id }}')"
                                        class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded text-sm transition duration-200">
                                        Edit
                                    </button>
                                    <form action="{{ route('beritaAdmin.destroy', $item->id) }}" method="POST"
                                        class="inline delete-form">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" data-id="{{ $item->id }}"
                                            class="btn-delete bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded text-sm transition duration-200">
                                            Hapus
                                        </button>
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
                <h5 class="font-semibold text-lg">Tambah Berita</h5>
                <button onclick="closeModal('createModal')" class="text-white hover:text-gray-200 text-xl">&times;</button>
            </div>
            <form action="{{ route('beritaAdmin.store') }}" method="POST" enctype="multipart/form-data" class="p-6">
                @csrf
                <!-- Judul -->
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Judul<span
                            class="text-red-500">*</span></label>
                    <input type="text" name="title"
                        class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition duration-200"
                        required>
                </div>
                <!-- Deskripsi -->
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi<span
                            class="text-red-500">*</span></label>
                    <textarea id="description_create" name="description"
                        class="w-full border border-gray-300 rounded-lg px-4 py-2" rows="5" required></textarea>
                </div>
                <!-- Kategori -->
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Kategori Berita<span
                            class="text-red-500">*</span></label>
                    <select name="category"
                        class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition duration-200"
                        required>
                        <option value="">-- Pilih Kategori --</option>
                        <option value="Agenda">Agenda</option>
                        <option value="Artikel">Artikel</option>
                        <option value="Berita">Berita</option>
                        <option value="Berita Lain">Berita Lain</option>
                        <option value="Budaya">Budaya</option>
                        <option value="Info Umum">Info Umum</option>
                        <option value="Informasi Masyarakat">Informasi Masyarakat</option>
                        <option value="Kemasyarakatan">Kemasyarakatan</option>
                        <option value="Kesehatan">Kesehatan</option>
                        <option value="Olahraga">Olahraga</option>
                        <option value="Pemerintahan">Pemerintahan</option>
                        <option value="Potensi">Potensi</option>
                        <option value="Produk Hukum">Produk Hukum</option>
                        <option value="SKPD">SKPD</option>
                        <option value="Wisata">Wisata</option>
                    </select>
                </div>
                <!-- Tanggal -->
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Berita<span
                            class="text-red-500">*</span></label>
                    <input type="text" name="date"
                        class="datepicker w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition duration-200"
                        required>
                </div>
                <!-- Gambar -->
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Upload Gambar<span
                            class="text-red-500">*</span></label>
                    <input type="file" name="image" accept="image/*"
                        class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition duration-200">
                </div>
                <!-- Tombol -->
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
    @foreach ($berita as $item)
        <div id="editModal{{ $item->id }}"
            class="hidden fixed inset-0 z-[9999] flex items-center justify-center bg-black bg-opacity-50 p-4">
            <div class="bg-white rounded-lg shadow-xl w-full max-w-2xl max-h-[90vh] overflow-y-auto">
                <div class="flex justify-between items-center px-6 py-4 border-b bg-blue-600 text-white rounded-t-lg">
                    <h5 class="font-semibold text-lg">Edit Berita</h5>
                    <button onclick="closeModal('editModal{{ $item->id }}')"
                        class="text-white hover:text-gray-200 text-xl">&times;</button>
                </div>
                <form action="{{ route('beritaAdmin.update', $item->id) }}" method="POST" enctype="multipart/form-data"
                    class="p-6">
                    @csrf
                    @method('PUT')
                    <!-- Judul -->
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Judul</label>
                        <input type="text" name="title" value="{{ $item->title }}"
                            class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition duration-200"
                            required>
                    </div>
                    <!-- Deskripsi -->
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                        <textarea id="description_edit_{{ $item->id }}" name="description"
                            class="w-full border border-gray-300 rounded-lg px-4 py-2"
                            rows="5">{{ $item->description }}</textarea>
                    </div>
                    <!-- Kategori -->
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Kategori Berita</label>
                        <select name="category"
                            class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition duration-200"
                            required>
                            <option value="">-- Pilih Kategori --</option>
                            <option value="Agenda" {{ $item->category == 'Agenda' ? 'selected' : '' }}>Agenda</option>
                            <option value="Artikel" {{ $item->category == 'Artikel' ? 'selected' : '' }}>Artikel</option>
                            <option value="Berita" {{ $item->category == 'Berita' ? 'selected' : '' }}>Berita</option>
                            <option value="Berita Lain" {{ $item->category == 'Berita Lain' ? 'selected' : '' }}>Berita Lain
                            </option>
                            <option value="Budaya" {{ $item->category == 'Budaya' ? 'selected' : '' }}>Budaya</option>
                            <option value="Info Umum" {{ $item->category == 'Info Umum' ? 'selected' : '' }}>Info Umum</option>
                            <option value="Informasi Masyarakat" {{ $item->category == 'Informasi Masyarakat' ? 'selected' : '' }}>Informasi Masyarakat</option>
                            <option value="Kemasyarakatan" {{ $item->category == 'Kemasyarakatan' ? 'selected' : '' }}>
                                Kemasyarakatan</option>
                            <option value="Kesehatan" {{ $item->category == 'Kesehatan' ? 'selected' : '' }}>Kesehatan</option>
                            <option value="Olahraga" {{ $item->category == 'Olahraga' ? 'selected' : '' }}>Olahraga</option>
                            <option value="Pemerintahan" {{ $item->category == 'Pemerintahan' ? 'selected' : '' }}>Pemerintahan
                            </option>
                            <option value="Potensi" {{ $item->category == 'Potensi' ? 'selected' : '' }}>Potensi</option>
                            <option value="Produk Hukum" {{ $item->category == 'Produk Hukum' ? 'selected' : '' }}>Produk Hukum
                            </option>
                            <option value="SKPD" {{ $item->category == 'SKPD' ? 'selected' : '' }}>SKPD</option>
                            <option value="Wisata" {{ $item->category == 'Wisata' ? 'selected' : '' }}>Wisata</option>
                        </select>
                    </div>
                    <!-- Tanggal -->
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Berita</label>
                        <input type="text" name="date" value="{{ $item->date }}"
                            class="datepicker w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition duration-200"
                            required>
                    </div>
                    <!-- Gambar -->
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Upload Gambar</label>
                        <input type="file" name="image" accept="image/*"
                            class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition duration-200">
                        @if ($item->image)
                            <p class="mt-2 text-sm text-gray-600">Gambar saat ini:</p>
                            <img src="{{ asset('storage/' . $item->image) }}" alt="Gambar Berita"
                                class="mt-1 w-32 h-32 object-cover rounded">
                        @endif
                    </div>
                    <!-- Tombol -->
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
    <div id="snackbar"
        class="fixed top-4 right-4 z-[99999] bg-green-500 text-white px-4 py-2 rounded shadow-lg opacity-0 transition-opacity duration-300">
    </div>

    <script>
        // Modal functions
        function openModal(id) { document.getElementById(id).classList.remove('hidden'); }
        function closeModal(id) { document.getElementById(id).classList.add('hidden'); }

        // Close with ESC
        document.addEventListener('keydown', e => {
            if (e.key === 'Escape') {
                document.querySelectorAll('[id^="editModal"], #createModal').forEach(m => m.classList.add('hidden'));
            }
        });

        // Delete confirmation
        window.Swal = {
            fire: function (opts) {
                let confirmBtn = `<button id="swal-confirm" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded">${opts.confirmButtonText || 'OK'}</button>`;
                let cancelBtn = opts.showCancelButton ? `<button id="swal-cancel" class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-4 py-2 rounded ml-2">${opts.cancelButtonText || 'Batal'}</button>` : '';
                let modal = document.createElement('div');
                modal.className = "fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 z-[99999]";
                modal.innerHTML = `
                    <div class="bg-white rounded-lg shadow-lg max-w-md w-full p-6 text-center">
                        <h2 class="text-xl font-bold mb-2">${opts.title || ''}</h2>
                        <p class="mb-4">${opts.text || ''}</p>
                        <div class="flex justify-center">${confirmBtn}${cancelBtn}</div>
                    </div>`;
                document.body.appendChild(modal);
                return new Promise(resolve => {
                    document.getElementById("swal-confirm").onclick = () => { modal.remove(); resolve({ isConfirmed: true }); };
                    if (opts.showCancelButton) document.getElementById("swal-cancel").onclick = () => { modal.remove(); resolve({ isConfirmed: false }); };
                });
            }
        };
        document.querySelectorAll('.btn-delete').forEach(btn => {
            btn.addEventListener('click', function () {
                let form = this.closest('form');
                Swal.fire({
                    title: 'Yakin ingin menghapus?',
                    text: "Data yang sudah dihapus tidak bisa dikembalikan!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, Hapus!',
                    cancelButtonText: 'Batal'
                }).then(res => {
                    if (res.isConfirmed) form.submit();
                });
            });
        });

        // Snackbar function
        function showSnackbar(message, type = 'success') {
            const snackbar = document.getElementById('snackbar');
            snackbar.textContent = message;
            snackbar.className = snackbar.className.replace(/bg-(green|red)-500/, '');
            snackbar.classList.add(type === 'success' ? 'bg-green-500' : 'bg-red-500');
            snackbar.classList.add('opacity-100');
            setTimeout(() => { snackbar.classList.remove('opacity-100'); }, 3000);
        }

        // Laravel session flash
        @if(session('success'))
            showSnackbar("{{ session('success') }}", 'success');
        @endif
        @if(session('error'))
            showSnackbar("{{ session('error') }}", 'error');
        @endif
    </script>

    <!-- CKEditor -->
    <script src="{{ asset('ckeditor/ckeditor.js') }}"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            if (document.getElementById("description_create")) CKEDITOR.replace("description_create", { height: 200 });
            @foreach ($berita as $item)
                if (document.getElementById("description_edit_{{ $item->id }}")) CKEDITOR.replace("description_edit_{{ $item->id }}", { height: 200 });
            @endforeach
        });
    </script>

@endsection