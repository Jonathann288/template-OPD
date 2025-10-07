@extends('layouts.app')

@section('title', 'Galeri')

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

        /* Responsive grid for mobile */
        .galeri-video-item,
        .galeri-foto-item {
            width: 100%;
            height: auto;
        }

        /* Modal image responsive */
        #modalImage {
            max-height: 80vh;
            object-fit: contain;
        }

        /* Pagination buttons responsive */
        #pagination button {
            min-width: 2rem;
            text-align: center;
        }

        /* Hover warna hijau */
        #btnVideo:hover,
        #btnFoto:hover,
        #pagination button:hover {
            background-color: #16a34a;
            /* green-600 Tailwind */
            color: white;
        }

        @media (max-width: 768px) {

            #galeriVideo,
            #galeriFoto {
                grid-template-columns: repeat(1, 1fr);
            }

            .inline-flex {
                flex-wrap: wrap;
            }

            .inline-flex button {
                flex: 1 1 48%;
                margin-bottom: 0.5rem;
            }
        }

        @media (min-width: 769px) and (max-width: 1024px) {

            #galeriVideo,
            #galeriFoto {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (min-width: 1025px) {
            #galeriVideo {
                grid-template-columns: repeat(3, 1fr);
            }

            #galeriFoto {
                grid-template-columns: repeat(3, 1fr);
            }
        }
    </style>

    <div class="max-w-5xl mx-auto py-8 px-4">
        <!-- Menu Video/Foto -->
        <div class="flex justify-end mb-6">
            <div role="group">
                <button id="btnVideo"
                    class="px-4 py-2 text-sm font-medium border border-gray-300 rounded-l-lg bg-green-600 text-white focus:outline-none">
                    Video
                </button>
                <button id="btnFoto"
                    class="px-4 py-2 text-sm font-medium border border-gray-300 rounded-r-lg bg-white text-gray-700 focus:outline-none">
                    Foto
                </button>
            </div>
        </div>

        <!-- Pagination -->
        <div class="flex justify-center mb-4 overflow-x-auto">
            <nav id="pagination" class="inline-flex -space-x-px items-center">
                <button class="px-3 py-1 border border-gray-300 bg-white text-gray-700 rounded-l"
                    id="prevPage">&laquo;</button>
                <div id="pageNumbers" class="flex"></div>
                <button class="px-3 py-1 border border-gray-300 bg-white text-gray-700 rounded-r"
                    id="nextPage">&raquo;</button>
            </nav>
        </div>

        <!-- Konten Galeri Video -->
        <div id="galeriVideo" class="grid gap-6">
            @forelse($videos as $video)
                <div class="aspect-w-16 aspect-h-9 galeri-video-item">
                    <iframe src="{{ $video->link }}" class="w-full h-48 rounded-lg" allowfullscreen></iframe>
                </div>
            @empty
                <p class="text-center text-gray-500">Belum ada video.</p>
            @endforelse
        </div>

        <!-- Konten Galeri Foto -->
        <div id="galeriFoto" class="grid gap-6 hidden">
            @forelse($fotos as $foto)
                <img src="{{ asset('storage/' . $foto->image) }}"
                    class="rounded-lg w-full h-48 object-cover galeri-foto-item cursor-pointer"
                    alt="Foto Galeri {{ $loop->iteration }}" data-deskripsi="{{ $foto->deskripsi }}">
            @empty
                <p class="text-center text-gray-500">Belum ada foto.</p>
            @endforelse
        </div>
    </div>

    <!-- Modal Foto -->
    <div id="fotoModal" class="hidden fixed inset-0 bg-black bg-opacity-70 flex items-center justify-center z-50 px-4">
        <div class="bg-white rounded-lg max-w-3xl w-full p-4 relative">
            <button id="closeModal"
                class="absolute top-2 right-2 text-gray-500 hover:text-gray-700 text-xl">&times;</button>
            <img id="modalImage" src="" alt="Preview Foto" class="w-full h-auto rounded-lg mb-4">
            <div id="modalDeskripsi" class="ck-content text-gray-700"></div>
        </div>
    </div>

    <script>
        // Script pagination & toggle sama seperti sebelumnya
        const itemsPerRow = 3;
        const maxRows = 2;
        const itemsPerPage = itemsPerRow * maxRows;

        const galeriVideo = document.getElementById('galeriVideo');
        const videoItems = Array.from(document.querySelectorAll('.galeri-video-item'));
        const galeriFoto = document.getElementById('galeriFoto');
        const fotoItems = Array.from(document.querySelectorAll('.galeri-foto-item'));

        const prevPageBtn = document.getElementById('prevPage');
        const nextPageBtn = document.getElementById('nextPage');
        const pageNumbersDiv = document.getElementById('pageNumbers');

        const btnVideo = document.getElementById('btnVideo');
        const btnFoto = document.getElementById('btnFoto');

        let currentTab = 'video';
        let currentPage = 1;

        function showItems(items, page) {
            items.forEach((item, idx) => {
                if (idx >= (page - 1) * itemsPerPage && idx < page * itemsPerPage) {
                    item.classList.remove('hidden');
                } else {
                    item.classList.add('hidden');
                }
            });
        }

        function updatePagination(items) {
            const totalPages = Math.ceil(items.length / itemsPerPage);
            pageNumbersDiv.innerHTML = '';
            for (let i = 1; i <= totalPages; i++) {
                const btn = document.createElement('button');
                btn.textContent = i;
                btn.className =
                    'px-3 py-1 border-t border-b border-gray-300 ' +
                    (i === currentPage ? 'bg-green-600 text-white' : 'bg-white text-gray-700') +
                    ' focus:outline-none';
                btn.addEventListener('click', () => {
                    currentPage = i;
                    render();
                });
                pageNumbersDiv.appendChild(btn);
            }
            prevPageBtn.disabled = currentPage === 1;
            nextPageBtn.disabled = currentPage === totalPages || totalPages === 0;
        }

        function render() {
            if (currentTab === 'video') {
                showItems(videoItems, currentPage);
                galeriVideo.classList.remove('hidden');
                galeriFoto.classList.add('hidden');
                updatePagination(videoItems);
            } else {
                showItems(fotoItems, currentPage);
                galeriFoto.classList.remove('hidden');
                galeriVideo.classList.add('hidden');
                updatePagination(fotoItems);
            }
        }

        btnVideo.addEventListener('click', () => {
            currentTab = 'video';
            currentPage = 1;
            btnVideo.classList.add('bg-green-600', 'text-white');
            btnVideo.classList.remove('bg-white', 'text-gray-700');
            btnFoto.classList.remove('bg-green-600', 'text-white');
            btnFoto.classList.add('bg-white', 'text-gray-700');
            render();
        });

        btnFoto.addEventListener('click', () => {
            currentTab = 'foto';
            currentPage = 1;
            btnFoto.classList.add('bg-green-600', 'text-white');
            btnFoto.classList.remove('bg-white', 'text-gray-700');
            btnVideo.classList.remove('bg-green-600', 'text-white');
            btnVideo.classList.add('bg-white', 'text-gray-700');
            render();
        });

        prevPageBtn.addEventListener('click', () => {
            if (currentPage > 1) { currentPage--; render(); }
        });

        nextPageBtn.addEventListener('click', () => {
            const items = currentTab === 'video' ? videoItems : fotoItems;
            const totalPages = Math.ceil(items.length / itemsPerPage);
            if (currentPage < totalPages) { currentPage++; render(); }
        });

        // Modal Foto
        const fotoModal = document.getElementById('fotoModal');
        const modalImage = document.getElementById('modalImage');
        const modalDeskripsi = document.getElementById('modalDeskripsi');
        const closeModal = document.getElementById('closeModal');

        fotoItems.forEach(item => {
            item.addEventListener('click', () => {
                modalImage.src = item.src;
                modalDeskripsi.innerHTML = item.dataset.deskripsi || 'Tidak ada deskripsi.';
                fotoModal.classList.remove('hidden');
            });
        });

        closeModal.addEventListener('click', () => { fotoModal.classList.add('hidden'); });
        fotoModal.addEventListener('click', (e) => { if (e.target === fotoModal) fotoModal.classList.add('hidden'); });

        render();
    </script>
@endsection