@extends('layouts.app')

@section('title', 'Program Kegiatan')

@section('content')
    <main class="container opd-page max-w-5xl mx-auto pb-16 px-4" id="content">
        <h1 class="text-2xl font-bold mb-4">Program Kegiatan</h1>

        <!-- Toolbar -->
        <div class="opd-toolbar flex flex-wrap items-center gap-2 mb-4" role="region" aria-label="Filter dan pencarian">
            <input id="q" type="search" placeholder="Cari Dokumen…" autocomplete="off"
                class="border rounded px-3 py-1 flex-1 min-w-[150px]" />
            <select id="kategori" class="border rounded px-2 py-1">
                <option value="ALL">Semua Kategori</option>
                @foreach ($kategoriList as $kategori)
                    <option value="{{ $kategori }}">{{ $kategori }}</option>
                @endforeach
            </select>
            <select id="sort" class="border rounded px-2 py-1">
                <option value="az">Urutkan A → Z</option>
                <option value="za">Urutkan Z → A</option>
            </select>

            <div class="flex-1"></div>

            <div class="view-switcher flex gap-1">
                <button id="tableViewBtn"
                    class="active border px-3 py-1 rounded bg-green-600 text-white hover:bg-green-700">
                    Tabel
                </button>
                <button id="cardViewBtn"
                    class="border px-3 py-1 rounded bg-white text-green-600 hover:bg-green-100 hover:text-green-700">
                    Kartu
                </button>
            </div>

            <span id="counter" class="ml-2 text-gray-500"></span>
        </div>

        <!-- Table View -->
        <div class="table-wrap overflow-x-auto" id="tableView">
            <table class="min-w-full border text-sm" aria-describedby="counter">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="border px-4 py-2">Penulis</th>
                        <th class="border px-4 py-2">Nama File</th>
                        <th class="border px-4 py-2">Kategori</th>
                        <th class="border px-4 py-2">Tanggal</th>
                        <th class="border px-4 py-2">Unduh</th>
                    </tr>
                </thead>
                <tbody id="tbody">
                    @forelse ($programKegiatan as $item)
                        <tr data-kategori="{{ $item->kategori }}">
                            <td class="border px-4 py-2">{{ $item->penulis }}</td>
                            <td class="border px-4 py-2 font-semibold">{{ $item->nama_file }}</td>
                            <td class="border px-4 py-2">
                                <span
                                    class="inline-block bg-gray-200 text-gray-700 px-2 py-1 rounded text-xs">{{ $item->kategori }}</span>
                            </td>
                            <td class="border px-4 py-2">{{ $item->tanggal }}</td>
                            <td class="border px-4 py-2">
                                @if($item->file)
                                    <p class="text-green-600 hover:underline cursor-pointer"
                                        onclick="downloadFile('{{ route('programKegiatan.download', $item->id) }}')">
                                        Unduh
                                    </p>
                                @else
                                    <span class="text-gray-400">Tidak ada file</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-gray-400 py-6">Data belum tersedia</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Card View -->
        <div class="card-wrap grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 mt-6 hidden" id="cardView">
            @forelse ($programKegiatan as $item)
                <div class="border rounded-lg p-4 bg-white shadow" data-kategori="{{ $item->kategori }}">
                    <h3 class="font-bold mb-2 text-sm sm:text-base">{{ $item->nama_file }}</h3>
                    <div class="mb-1 text-sm"><strong>Penulis:</strong> {{ $item->penulis }}</div>
                    <div class="mb-1">
                        <span
                            class="inline-block bg-gray-200 text-gray-700 px-2 py-1 rounded text-xs">{{ $item->kategori }}</span>
                    </div>
                    <div class="mb-1 text-sm"><strong>Tanggal:</strong> {{ $item->tanggal }}</div>
                    <div class="text-sm">
                        @if($item->file)
                            <p class="text-green-600 hover:underline cursor-pointer"
                                onclick="downloadFile('{{ route('programKegiatan.download', $item->id) }}')">
                                Unduh
                            </p>
                        @else
                            <span class="text-gray-400">Tidak ada file</span>
                        @endif
                    </div>
                </div>
            @empty
                <div class="text-center text-gray-400 py-6">Data belum tersedia</div>
            @endforelse
        </div>
    </main>

    <script>
        const searchInput = document.getElementById("q");
        const kategoriSelect = document.getElementById("kategori");
        const sortSelect = document.getElementById("sort");
        const tableBody = document.getElementById("tbody");
        const cardWrap = document.getElementById("cardView");

        const tableViewBtn = document.getElementById("tableViewBtn");
        const cardViewBtn = document.getElementById("cardViewBtn");
        const tableView = document.getElementById("tableView");
        const cardView = document.getElementById("cardView");

        // Fungsi filter & sort
        function filterData() {
            const q = searchInput.value.toLowerCase();
            const kategori = kategoriSelect.value;
            const sort = sortSelect.value;

            let rows = Array.from(tableBody.querySelectorAll("tr"));
            let cards = Array.from(cardWrap.querySelectorAll("div[data-kategori]"));

            // Filter tabel
            rows.forEach(row => {
                const penulis = row.cells[0]?.textContent.toLowerCase();
                const namaFile = row.cells[1]?.textContent.toLowerCase();
                const rowKategori = row.dataset.kategori;
                const matchesSearch = !q || namaFile.includes(q) || penulis.includes(q);
                const matchesKategori = kategori === "ALL" || rowKategori === kategori;
                row.style.display = matchesSearch && matchesKategori ? "" : "none";
            });

            // Filter kartu
            cards.forEach(card => {
                const penulis = card.querySelector(".mb-1 strong").nextSibling.textContent.toLowerCase();
                const namaFile = card.querySelector("h3")?.textContent.toLowerCase();
                const cardKategori = card.dataset.kategori;
                const matchesSearch = !q || namaFile.includes(q) || penulis.includes(q);
                const matchesKategori = kategori === "ALL" || cardKategori === kategori;
                card.style.display = matchesSearch && matchesKategori ? "" : "none";
            });

            // Sort tabel
            rows.sort((a, b) => {
                const textA = a.cells[1]?.textContent.toLowerCase();
                const textB = b.cells[1]?.textContent.toLowerCase();
                return sort === "az" ? textA.localeCompare(textB) : textB.localeCompare(textA);
            }).forEach(row => tableBody.appendChild(row));

            // Sort kartu
            cards.sort((a, b) => {
                const textA = a.querySelector("h3")?.textContent.toLowerCase();
                const textB = b.querySelector("h3")?.textContent.toLowerCase();
                return sort === "az" ? textA.localeCompare(textB) : textB.localeCompare(textA);
            }).forEach(card => cardWrap.appendChild(card));
        }

        // Event filter
        searchInput.addEventListener("input", filterData);
        kategoriSelect.addEventListener("change", filterData);
        sortSelect.addEventListener("change", filterData);

        // Switch tampilan
        function showTableView() {
            tableView.classList.remove("hidden");
            cardView.classList.add("hidden");

            tableViewBtn.classList.add("bg-green-600", "text-white");
            tableViewBtn.classList.remove("bg-white", "text-green-600");

            cardViewBtn.classList.remove("bg-green-600", "text-white");
            cardViewBtn.classList.add("bg-white", "text-green-600");
        }

        function showCardView() {
            cardView.classList.remove("hidden");
            tableView.classList.add("hidden");

            cardViewBtn.classList.add("bg-green-600", "text-white");
            cardViewBtn.classList.remove("bg-white", "text-green-600");

            tableViewBtn.classList.remove("bg-green-600", "text-white");
            tableViewBtn.classList.add("bg-white", "text-green-600");
        }

        tableViewBtn.addEventListener("click", showTableView);
        cardViewBtn.addEventListener("click", showCardView);
    </script>
@endsection