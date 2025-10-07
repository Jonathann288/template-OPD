@extends('layouts.app')

@section('title', 'Profil Badan OPD')
@section('page-title', 'Profil Badan OPD')

@section('content')
    <div class="container mx-auto px-6 md:px-12 lg:px-20 py-12">
        <div class="flex flex-col md:flex-row gap-8">
            <section id="blog-posts" class="flex-1">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach ($berita as $item)
                        <div class="shadow-lg rounded-2xl overflow-hidden bg-white hover:shadow-2xl transition duration-300 cursor-pointer berita-card"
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
                                <a href="" class="hover:underline">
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
    <div id="beritaModal" class="hidden fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 z-50">
        <div class="bg-white rounded-2xl shadow-lg max-w-3xl w-full p-6 relative">
            <!-- Tombol Close -->
            <button onclick="closeModal()"
                class="absolute top-3 right-3 text-gray-600 hover:text-gray-900 text-2xl font-bold">&times;</button>

            <!-- Isi Modal -->
            <img id="modalImage" src="" alt="Foto Berita" class="w-full h-64 object-cover rounded-lg mb-4">
            <h2 id="modalTitle" class="text-2xl font-bold mb-2"></h2>
            <p class="text-gray-500 text-sm mb-4">
                <span id="modalDate"></span> | <span id="modalCategory" class="font-medium"></span>
            </p>
            <div id="modalDescription" class="prose max-w-none"></div>
        </div>
    </div>

    <script>
        // Ambil semua card berita
        const cards = document.querySelectorAll('.berita-card');
        const modal = document.getElementById('beritaModal');
        const modalTitle = document.getElementById('modalTitle');
        const modalImage = document.getElementById('modalImage');
        const modalDescription = document.getElementById('modalDescription');
        const modalDate = document.getElementById('modalDate');
        const modalCategory = document.getElementById('modalCategory');

        cards.forEach(card => {
            card.addEventListener('click', () => {
                modalTitle.textContent = card.dataset.title;
                modalImage.src = card.dataset.image;
                modalDescription.innerHTML = card.dataset.description;
                modalDate.textContent = card.dataset.date;
                modalCategory.textContent = card.dataset.category;

                modal.classList.remove('hidden');
            });
        });

        function closeModal() {
            modal.classList.add('hidden');
        }

        // Tutup modal kalau klik area luar konten
        modal.addEventListener('click', (e) => {
            if (e.target === modal) {
                closeModal();
            }
        });
    </script>
@endsection