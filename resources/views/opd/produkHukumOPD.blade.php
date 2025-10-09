@extends('layouts.app')

@section('title', 'Produk Hukum')

@section('content')
    <main class="container opd-page max-w-5xl mx-auto pb-16 px-4" id="content">
        <h1 class="text-2xl font-bold mb-4">Produk Hukum</h1>

        <!-- Toolbar -->
        <div class="opd-toolbar flex flex-wrap items-center gap-2 mb-4" role="region" aria-label="Filter dan pencarian">
            <input id="q" type="search" placeholder="Cari Dokumen… (mis. Laporan, Profil)" autocomplete="off"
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
                <button id="tableViewBtn" class="active border px-3 py-1 rounded bg-green-600 text-white"
                    title="Tampilan Tabel">Tabel</button>
                <button id="cardViewBtn" class="border px-3 py-1 rounded bg-white text-green-600"
                    title="Tampilan Kartu">Kartu</button>
            </div>

            <span id="counter" class="ml-2 text-gray-500"></span>
        </div>

        <!-- Table View -->
        <div class="table-wrap overflow-x-auto" id="tableView">
            <table class="min-w-full border text-sm" aria-describedby="counter">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="border px-4 py-2">Penulis</th>
                        <th class="border px-4 py-2">Nomor</th>
                        <th class="border px-4 py-2">Tahun</th>
                        <th class="border px-4 py-2">Nama File</th>
                        <th class="border px-4 py-2">Kategori</th>
                        <th class="border px-4 py-2">Tanggal</th>
                        <th class="border px-4 py-2">Unduh</th>
                    </tr>
                </thead>
                <tbody id="tbody">
                    @forelse ($produkHukum as $item)
                        <tr data-kategori="{{ $item->kategori }}">
                            <td class="border px-4 py-2">{{ $item->penulis }}</td>
                            <td class="border px-4 py-2">{{ $item->nomor }}</td>
                            <td class="border px-4 py-2">{{ $item->tahun }}</td>
                            <td class="border px-4 py-2 font-semibold">{{ $item->nama_file }}</td>
                            <td class="border px-4 py-2">
                                <span
                                    class="inline-block bg-gray-200 text-gray-700 px-2 py-1 rounded text-xs">{{ $item->kategori }}</span>
                            </td>
                            <td class="border px-4 py-2">{{ \Carbon\Carbon::parse($item->tanggal)->format('d-m-Y') }}</td>
                            <td class="border px-4 py-2">
                                @if($item->file)
                                    <p class="text-green-600 hover:underline cursor-pointer"
                                        onclick="downloadFile('{{ route('produkHukum.download', $item->id) }}')">
                                        Unduh
                                    </p>
                                @else
                                    <span class="text-gray-400">Tidak ada file</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-gray-400 py-6">Data belum tersedia</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Card View -->
        <div class="card-wrap grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 mt-6 hidden" id="cardView">
            @forelse ($produkHukum as $item)
                <div class="border rounded-lg p-4 bg-white shadow" data-kategori="{{ $item->kategori }}">
                    <h3 class="font-bold mb-2 text-sm sm:text-base">{{ $item->nama_file }}</h3>
                    <div class="mb-1 text-sm"><strong>Penulis:</strong> {{ $item->penulis }}</div>
                    <div class="mb-1">
                        <span
                            class="inline-block bg-gray-200 text-gray-700 px-2 py-1 rounded text-xs">{{ $item->kategori }}</span>
                    </div>
                    <div class="mb-1 text-sm"><strong>Tanggal:</strong>
                        {{ \Carbon\Carbon::parse($item->tanggal)->format('d-m-Y') }}</div>
                    <div class="text-sm">
                        @if($item->file)
                            <p class="text-green-600 hover:underline cursor-pointer"
                                onclick="downloadFile('{{ route('produkHukum.download', $item->id) }}')">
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
        const qInput = document.getElementById('q');
        const kategoriSelect = document.getElementById('kategori');
        const sortSelect = document.getElementById('sort');
        const counter = document.getElementById('counter');

        const rows = Array.from(document.querySelectorAll("#tbody tr"));
        const cards = Array.from(document.querySelectorAll("#cardView > div"));

        // normalisasi text
        function normalize(s) {
            return (s || "").toString().toLowerCase().normalize("NFD").replace(/\p{Diacritic}/gu, "");
        }

        // filter & sort
        function applyFilters() {
            const q = normalize(qInput.value);
            const kategori = kategoriSelect.value;
            const sort = sortSelect.value;

            // filter rows
            let filteredRows = rows.filter(row => {
                const penulis = normalize(row.cells[0].textContent);
                const namaFile = normalize(row.cells[3].textContent);
                const kategoriRow = row.dataset.kategori;
                const matchQ = !q || namaFile.includes(q) || penulis.includes(q);
                const matchKategori = kategori === "ALL" || kategoriRow === kategori;
                return matchQ && matchKategori;
            });

            rows.forEach(r => r.style.display = "none");
            filteredRows.forEach(r => r.style.display = "");

            // filter cards
            let filteredCards = cards.filter(card => {
                const penulis = normalize(card.querySelector(".mb-1 strong").nextSibling.textContent);
                const namaFile = normalize(card.querySelector("h3").textContent);
                const kategoriRow = card.dataset.kategori;
                const matchQ = !q || namaFile.includes(q) || penulis.includes(q);
                const matchKategori = kategori === "ALL" || kategoriRow === kategori;
                return matchQ && matchKategori;
            });

            cards.forEach(c => c.style.display = "none");
            filteredCards.forEach(c => c.style.display = "");

            // update counter
            counter.textContent = `${filteredRows.length} dari ${rows.length} dokumen`;

            // sort
            filteredRows.sort((a, b) => {
                const nameA = a.cells[3].textContent;
                const nameB = b.cells[3].textContent;
                return sort === "az" ? nameA.localeCompare(nameB) : nameB.localeCompare(nameA);
            }).forEach(r => r.parentNode.appendChild(r));

            filteredCards.sort((a, b) => {
                const nameA = a.querySelector("h3").textContent;
                const nameB = b.querySelector("h3").textContent;
                return sort === "az" ? nameA.localeCompare(nameB) : nameB.localeCompare(nameA);
            }).forEach(c => c.parentNode.appendChild(c));
        }

        // event filter
        qInput.addEventListener("input", applyFilters);
        kategoriSelect.addEventListener("change", applyFilters);
        sortSelect.addEventListener("change", applyFilters);

        // switcher
        const tableViewBtn = document.getElementById('tableViewBtn');
        const cardViewBtn = document.getElementById('cardViewBtn');
        const tableView = document.getElementById('tableView');
        const cardView = document.getElementById('cardView');

        function showTableView() {
            tableView.classList.remove('hidden');
            cardView.classList.add('hidden');
            tableViewBtn.classList.add('bg-green-600', 'text-white');
            tableViewBtn.classList.remove('bg-white', 'text-green-600');
            cardViewBtn.classList.add('bg-white', 'text-green-600');
            cardViewBtn.classList.remove('bg-green-600', 'text-white');
        }

        function showCardView() {
            cardView.classList.remove('hidden');
            tableView.classList.add('hidden');
            cardViewBtn.classList.add('bg-green-600', 'text-white');
            cardViewBtn.classList.remove('bg-white', 'text-green-600');
            tableViewBtn.classList.add('bg-white', 'text-green-600');
            tableViewBtn.classList.remove('bg-green-600', 'text-white');
        }

        tableViewBtn.addEventListener('click', showTableView);
        cardViewBtn.addEventListener('click', showCardView);

        // initial render
        applyFilters();
        showTableView();
    </script>
@endsection