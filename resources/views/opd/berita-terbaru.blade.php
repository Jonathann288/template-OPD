@extends('layouts.app')

@section('title', 'Profil Badan OPD')
@section('page-title', 'Profil Badan OPD')

@section('content')
    <div class="container mx-auto px-6 md:px-12 lg:px-20 py-12">
        <div class="flex flex-col md:flex-row gap-8">
            <section id="blog-posts" class="flex-1">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach ($berita as $item)
                        <div class="shadow-lg rounded-2xl overflow-hidden bg-white hover:shadow-2xl transform hover:-translate-y-1 transition duration-300 cursor-pointer berita-card"
                            data-title="{{ $item->title }}"
                            data-image="{{ $item->image ? asset('storage/' . $item->image) : asset('assets/img/default.jpg') }}"
                            data-description="{!! htmlspecialchars($item->description) !!}" data-date="{{ $item->date }}"
                            data-category="{{ $item->category }}">
                            <img src="{{ $item->image ? asset('storage/' . $item->image) : asset('assets/img/default.jpg') }}"
                                alt="Foto {{ $item->title }}" class="w-full h-56 object-cover">
                            <div class="p-6 flex flex-col">
                                <h2 class="font-bold text-xl mb-2 line-clamp-2">{{ $item->title }}</h2>
                                <p class="text-gray-700 text-sm mb-4 line-clamp-3">Klik untuk melihat detail berita</p>
                                <p class="text-gray-500 text-xs mt-auto">
                                    {{ $item->date }} | <span class="font-medium">{{ $item->category }}</span>
                                </p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>

            <aside class="w-full md:w-80 flex-shrink-0">
                <div class="bg-white rounded-2xl shadow-lg p-6 hover:shadow-2xl transition">
                    <h3 class="text-2xl font-bold text-gray-900 mb-4 border-b pb-2">
                        Kategori
                    </h3>
                    <ul class="space-y-2 text-sm text-gray-600">
                        @foreach ($categories as $category)
                            <li>
                                <a href="#" class="hover:underline">
                                    {{ $category }}
                                </a>
                                <span> ({{ $counts[$category] ?? 0 }}) </span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </aside>
        </div>
    </div>

    <!-- Modal -->
    <div id="beritaModal"
        class="hidden fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 z-50 transition-all duration-500 ease-in-out opacity-0 scale-95">
        <div
            class="bg-white rounded-2xl shadow-2xl max-w-3xl w-full max-h-[90vh] flex flex-col overflow-hidden relative transform transition-all duration-500 ease-in-out scale-95 opacity-0 translate-y-6">

            <!-- Tombol Close -->
            <button onclick="closeModal()"
                class="absolute top-9 right-4 text-gray-600 hover:text-gray-900 text-2xl font-bold">&times;</button>

            <!-- Bagian Atas Modal -->
            <div class="p-6 flex-shrink-0">
                <img id="modalImage" src="" alt="Foto Berita" class="w-full h-64 object-cover rounded-lg shadow mb-4">
                <h2 id="modalTitle" class="text-2xl font-bold mb-2"></h2>
                <p class="text-gray-500 text-sm mb-4">
                    <span id="modalDate"></span> | <span id="modalCategory" class="font-medium"></span>
                </p>
                <hr>
            </div>

            <!-- Deskripsi Scrollable -->
            <div id="modalDescription"
                class="prose max-w-none text-gray-800 overflow-y-auto px-6 pb-10 mb-4 flex-1 text-justify"
                style="scroll-behavior: smooth;">
            </div>
        </div>
    </div>

    <style>
        /* Animasi muncul & hilang modal */
        .modal-active {
            opacity: 1 !important;
            transform: scale(1) translateY(0) !important;
        }

        /* Scrollbar lembut */
        #modalDescription::-webkit-scrollbar {
            width: 8px;
        }

        #modalDescription::-webkit-scrollbar-thumb {
            background-color: rgba(100, 100, 100, 0.4);
            border-radius: 10px;
        }

        #modalDescription::-webkit-scrollbar-thumb:hover {
            background-color: rgba(100, 100, 100, 0.6);
        }
    </style>

    <script>
        const cards = document.querySelectorAll('.berita-card');
        const modal = document.getElementById('beritaModal');
        const modalBox = modal.querySelector('div.bg-white');
        const modalTitle = document.getElementById('modalTitle');
        const modalImage = document.getElementById('modalImage');
        const modalDescription = document.getElementById('modalDescription');
        const modalDate = document.getElementById('modalDate');
        const modalCategory = document.getElementById('modalCategory');

        // Buka Modal
        cards.forEach(card => {
            card.addEventListener('click', () => {
                modalTitle.textContent = card.dataset.title;
                modalImage.src = card.dataset.image;
                modalDescription.innerHTML = card.dataset.description;
                modalDate.textContent = card.dataset.date;
                modalCategory.textContent = card.dataset.category;

                modal.classList.remove('hidden');
                document.body.classList.add('overflow-hidden');

                // Efek animasi smooth
                setTimeout(() => {
                    modal.classList.add('modal-active');
                    modalBox.classList.add('modal-active');
                }, 10);
            });
        });

        // Tutup Modal
        function closeModal() {
            modal.classList.remove('modal-active');
            modalBox.classList.remove('modal-active');
            setTimeout(() => {
                modal.classList.add('hidden');
                document.body.classList.remove('overflow-hidden');
            }, 300);
        }

        // Tutup saat klik area luar modal
        modal.addEventListener('click', (e) => {
            if (e.target === modal) closeModal();
        });
    </script>
@endsection