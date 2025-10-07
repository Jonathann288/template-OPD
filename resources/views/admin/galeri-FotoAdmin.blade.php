@extends('layouts.admin')

@section('title', 'Manajemen Galeri Foto')
@section('page-title', 'Manajemen Galeri Foto')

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
            + Tambah Foto
        </button>

        <!-- Tabel Galeri Foto -->
        <div class="overflow-x-auto bg-white rounded-lg shadow">
            <table class="min-w-full border border-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 border-b font-semibold text-left">No</th>
                        <th class="px-4 py-3 border-b font-semibold text-left">Deskripsi</th>
                        <th class="px-4 py-3 border-b font-semibold text-center">Foto</th>
                        <th class="px-4 py-3 border-b font-semibold text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($galeri as $item)
                        <tr class="hover:bg-gray-50 transition duration-150">
                            <td class="px-4 py-3 border-b">{{ $loop->iteration }}</td>
                            <td class="px-4 py-3 border-b">
                                @if($item->deskripsi)
                                    <div class="ck-content prose max-w-full">{!! $item->deskripsi !!}</div>
                                @else
                                    <span class="text-gray-400">-</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 border-b text-center">
                                @if($item->image)
                                    <img src="{{ asset('storage/' . $item->image) }}" width="80" class="rounded mx-auto">
                                @else
                                    <span class="text-gray-400">Tidak ada foto</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 border-b text-center">
                                <div class="flex justify-center space-x-2">
                                    <button onclick="openModal('editModal{{ $item->id }}')"
                                        class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded text-sm transition duration-200">
                                        Edit
                                    </button>

                                    <!-- Hapus Button -->
                                    <button type="button" data-id="{{ $item->id }}"
                                        class="btn-delete bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded text-sm transition duration-200">
                                        Hapus
                                    </button>

                                    <!-- Form Delete Tersimpan tapi tersembunyi -->
                                    <form action="{{ route('admin.galeri-FotoAdmin.destroy', $item->id) }}" method="POST"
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

    <!-- Modal Tambah Foto -->
    <div id="createModal" class="hidden fixed inset-0 z-[9999] flex items-center justify-center bg-black bg-opacity-50 p-4">
        <div class="bg-white rounded-lg shadow-xl w-full max-w-2xl max-h-[90vh] overflow-y-auto">
            <div class="flex justify-between items-center px-6 py-4 border-b bg-blue-600 text-white rounded-t-lg">
                <h5 class="font-semibold text-lg">Tambah Foto</h5>
                <button onclick="closeModal('createModal')" class="text-white hover:text-gray-200 text-xl">&times;</button>
            </div>
            <form action="{{ route('admin.galeri-FotoAdmin.store') }}" method="POST" enctype="multipart/form-data"
                class="p-6">
                @csrf
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                    <textarea id="createDeskripsi" name="deskripsi" rows="4"
                        class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition duration-200"
                        placeholder="Opsional"></textarea>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Foto <span
                            class="text-red-500">*</span></label>
                    <input type="file" name="image" required
                        class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition duration-200">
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

    <!-- Modal Edit Foto -->
    @foreach ($galeri as $item)
        <div id="editModal{{ $item->id }}"
            class="hidden fixed inset-0 z-[9999] flex items-center justify-center bg-black bg-opacity-50 p-4">
            <div class="bg-white rounded-lg shadow-xl w-full max-w-2xl max-h-[90vh] overflow-y-auto">
                <div class="flex justify-between items-center px-6 py-4 border-b bg-blue-600 text-white rounded-t-lg">
                    <h5 class="font-semibold text-lg">Edit Foto</h5>
                    <button onclick="closeModal('editModal{{ $item->id }}')"
                        class="text-white hover:text-gray-200 text-xl">&times;</button>
                </div>
                <form action="{{ route('admin.galeri-FotoAdmin.update', $item->id) }}" method="POST"
                    enctype="multipart/form-data" class="p-6">
                    @csrf
                    @method('PUT')
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                        <textarea id="editDeskripsi{{ $item->id }}" name="deskripsi" rows="4"
                            class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition duration-200">{!! $item->deskripsi !!}</textarea>
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Foto</label>
                        <input type="file" name="image"
                            class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition duration-200">
                        @if($item->image)
                            <div class="mt-3">
                                <p class="text-sm text-gray-600">Foto saat ini:</p>
                                <img src="{{ asset('storage/' . $item->image) }}"
                                    class="h-20 w-20 object-cover rounded-lg border mt-1">
                            </div>
                        @endif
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

    <!-- Modal Konfirmasi Hapus -->
    <div id="deleteModal" class="hidden fixed inset-0 z-[10000] flex items-center justify-center bg-black bg-opacity-50">
        <div class="bg-white rounded-lg shadow-xl w-full max-w-md p-6">
            <h2 class="text-xl font-bold mb-2 text-center">Yakin ingin menghapus?</h2>
            <p class="text-center text-gray-700 mb-6">Data yang sudah dihapus tidak bisa dikembalikan!</p>
            <div class="flex justify-center space-x-3">
                <button id="confirmDeleteBtn"
                    class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded transition duration-200">Ya,
                    Hapus!</button>
                <button onclick="closeDeleteModal()"
                    class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-4 py-2 rounded transition duration-200">Batal</button>
            </div>
        </div>
    </div>

    <!-- Snackbar -->
    <div id="snackbar"></div>

    <script>
        function openModal(id) { document.getElementById(id).classList.remove('hidden'); }
        function closeModal(id) { document.getElementById(id).classList.add('hidden'); }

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
            document.getElementById('deleteModal').classList.remove('hidden');
        }
        function closeDeleteModal() {
            document.getElementById('deleteModal').classList.add('hidden');
            deleteForm = null;
        }

        // Konfirmasi delete
        document.getElementById('confirmDeleteBtn').addEventListener('click', function () {
            if (deleteForm) {
                deleteForm.submit(); // submit ke server
            }
        });

        // Session flash snackbar
        document.addEventListener('DOMContentLoaded', function () {
            @if(session('success'))
                showSnackbar("{{ session('success') }}", "#10b981");
            @endif
        });

        // Fungsi snackbar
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
    </script>

    <!-- CKEditor -->
    <script src="{{ asset('ckeditor/ckeditor.js') }}"></script>
    <script>
        CKEDITOR.replace('createDeskripsi', { height: 200 });
        @foreach ($galeri as $item)
            CKEDITOR.replace('editDeskripsi{{ $item->id }}', { height: 200 });
        @endforeach
    </script>

@endsection