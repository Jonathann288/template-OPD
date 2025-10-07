@extends('layouts.admin')

@section('title', 'Manajemen Sambutan')
@section('page-title', 'Manajemen Sambutan')

@section('content')
    <div class="container mx-auto px-4">

        <!-- Tombol Tambah -->
        <button onclick="openModal('createModal')"
            class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded mb-4 transition duration-200">
            + Tambah Sambutan
        </button>

        <!-- Tabel data sambutan -->
        <div class="overflow-x-auto bg-white rounded-lg shadow">
            <table class="min-w-full border border-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 border-b font-semibold text-left">No</th>
                        <th class="px-4 py-3 border-b font-semibold text-left">Judul</th>
                        <th class="px-4 py-3 border-b font-semibold text-left">Nama Kepala Badan</th>
                        <th class="px-4 py-3 border-b font-semibold text-left">Deskripsi</th>
                        <th class="px-4 py-3 border-b font-semibold text-center">Foto</th>
                        <th class="px-4 py-3 border-b font-semibold text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($katasambutan as $item)
                        <tr class="hover:bg-gray-50 transition duration-150">
                            <td class="px-4 py-3 border-b">{{ $loop->iteration }}</td>
                            <td class="px-4 py-3 border-b">{{ $item->judul }}</td>
                            <td class="px-4 py-3 border-b">{{ $item->nama_kepala_badan }}</td>
                            <td class="px-4 py-3 border-b">{!! $item->deskripsi !!}</td>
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
                                    <form action="{{ route('katasambutan.destroy', $item->id) }}" method="POST"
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
                <h5 class="font-semibold text-lg">Tambah Kata Sambutan</h5>
                <button onclick="closeModal('createModal')" class="text-white hover:text-gray-200 text-xl">&times;</button>
            </div>
            <form action="{{ route('katasambutan.store') }}" method="POST" enctype="multipart/form-data" class="p-6">
                @csrf
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Judul<span
                            class="text-red-500">*</span></label>
                    <input type="text" name="judul"
                        class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition duration-200"
                        required>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi<span
                            class="text-red-500">*</span></label>
                    <textarea id="description" name="deskripsi" rows="5"
                        class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition duration-200"
                        required></textarea>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Kepala Badan<span
                            class="text-red-500">*</span></label>
                    <input type="text" name="nama_kepala_badan"
                        class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition duration-200"
                        required>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Foto</label>
                    <input type="file" name="image"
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

    <!-- Modal Edit untuk setiap item -->
    @foreach ($katasambutan as $item)
        <div id="editModal{{ $item->id }}"
            class="hidden fixed inset-0 z-[9999] flex items-center justify-center bg-black bg-opacity-50 p-4">
            <div class="bg-white rounded-lg shadow-xl w-full max-w-2xl max-h-[90vh] overflow-y-auto">
                <div class="flex justify-between items-center px-6 py-4 border-b bg-blue-600 text-white rounded-t-lg">
                    <h5 class="font-semibold text-lg">Edit Sambutan</h5>
                    <button onclick="closeModal('editModal{{ $item->id }}')"
                        class="text-white hover:text-gray-200 text-xl">&times;</button>
                </div>
                <form action="{{ route('katasambutan.update', $item->id) }}" method="POST" enctype="multipart/form-data"
                    class="p-6">
                    @csrf
                    @method('PUT')
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Judul</label>
                        <input type="text" name="judul" value="{{ $item->judul }}"
                            class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition duration-200"
                            required>
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                        <textarea id="editDeskripsi{{ $item->id }}" name="deskripsi" rows="5" class="w-full ..."
                            required>{{ $item->deskripsi }}</textarea>
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nama Kepala Badan</label>
                        <input type="text" name="nama_kepala_badan" value="{{ $item->nama_kepala_badan }}"
                            class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition duration-200"
                            required>
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Foto</label>
                        <input type="file" name="image"
                            class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition duration-200">
                        @if($item->image)
                            <div class="mt-3">
                                <p class="text-sm text-gray-600">Foto sekarang:</p>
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

    <!-- SweetAlert + Modal Script -->
    <script>
        // fungsi modal
        function openModal(id) { document.getElementById(id).classList.remove('hidden'); }
        function closeModal(id) { document.getElementById(id).classList.add('hidden'); }

        // Tutup modal dengan ESC
        document.addEventListener('keydown', e => {
            if (e.key === 'Escape') {
                document.querySelectorAll('[id^="editModal"], #createModal').forEach(m => m.classList.add('hidden'));
            }
        });

        // ==== SWEETALERT2 TANPA CDN (inline build minimal) ====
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

        // event hapus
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
    </script>
    <!-- CKEditor Lokal -->
    <script src="{{ asset('ckeditor/ckeditor.js') }}"></script>
    <script>
        // Init CKEditor di form Tambah
        if (document.querySelector('textarea[name="deskripsi"]')) {
            CKEDITOR.replace('description', {
                height: 200
            });
        }

        // Init CKEditor di setiap form Edit
        @foreach ($katasambutan as $item)
            if (document.querySelector('#editDeskripsi{{ $item->id }}')) {
                CKEDITOR.replace('editDeskripsi{{ $item->id }}', {
                    height: 200
                });
            }
        @endforeach
    </script>

@endsection