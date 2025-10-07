<aside class="w-64 bg-gray-800 text-white flex flex-col" x-data="{ openMenu: '' }">
    <div class="p-4 border-b border-gray-700 flex items-center justify-left gap-3">
        <img src="{{ asset('images/logopertanian.png') }}" alt="logo" class="h-12 w-auto object-contain">
        <p class="text-lg font-bold">Admin Panel</p>
    </div>


    <nav class="flex-1 p-4 space-y-2">
        <a href="{{ route('admin.dashboard') }}" class="block px-3 py-2 rounded 
                  {{ request()->routeIs('admin.dashboard') ? 'bg-gray-700 font-bold' : 'hover:bg-gray-700' }}">
            Dashboard
        </a>

        <a href="{{ route('admin.sampulAdmin') }}" class="block px-3 py-2 rounded 
                  {{ request()->routeIs('admin.sampulAdmin') ? 'bg-gray-700 font-bold' : 'hover:bg-gray-700' }}">
            Sampul
        </a>

        <!-- Profil -->
        <div class="relative">
            <button @click="openMenu = (openMenu === 'profil' ? '' : 'profil')"
                class="w-full text-left px-3 py-2 rounded hover:bg-gray-700 flex justify-between items-center">
                <span>Profil</span>
                <span x-show="openMenu !== 'profil'">&#9662;</span>
                <span x-show="openMenu === 'profil'">&#9652;</span>
            </button>

            <div x-show="openMenu === 'profil'" x-transition class="mt-2 ml-4 flex flex-col space-y-1">
                <a href="{{ route('admin.sambutanAdmin') }}"
                    class="block px-3 py-2 rounded {{ request()->routeIs('admin.sambutanAdmin') ? 'bg-gray-700 font-bold' : 'hover:bg-gray-700' }}">
                    Sambutan Kepala Badan
                </a>
                <a href="{{ route('admin.profil-badanAdmin') }}"
                    class="block px-3 py-2 rounded {{ request()->routeIs('admin.profil-badanAdmin') ? 'bg-gray-700 font-bold' : 'hover:bg-gray-700' }}">
                    Profil Badan
                </a>
                <a href="{{ route('admin.tupoksiAdmin') }}"
                    class="block px-3 py-2 rounded {{ request()->routeIs('admin.tupoksiAdmin') ? 'bg-gray-700 font-bold' : 'hover:bg-gray-700' }}">
                    Tugas Pokok & Fungsi
                </a>
                <a href="{{ route('admin.strukturOrganisasiAdmin') }}"
                    class="block px-3 py-2 rounded {{ request()->routeIs('admin.strukturOrganisasiAdmin') ? 'bg-gray-700 font-bold' : 'hover:bg-gray-700' }}">
                    Struktur Organisasi
                </a>
            </div>
        </div>

        <!-- Unit Kerja -->
        <div class="relative">
            <button @click="openMenu = (openMenu === 'unit' ? '' : 'unit')"
                class="w-full text-left px-3 py-2 rounded hover:bg-gray-700 flex justify-between items-center">
                <span>Unit Kerja</span>
                <span x-show="openMenu !== 'unit'">&#9662;</span>
                <span x-show="openMenu === 'unit'">&#9652;</span>
            </button>

            <div x-show="openMenu === 'unit'" x-transition class="mt-2 ml-4 flex flex-col space-y-1">
                <a href="{{ route('admin.sekretariatAdmin') }}"
                    class="block px-3 py-2 rounded {{ request()->routeIs('admin.sekretariatAdmin') ? 'bg-gray-700 font-bold' : 'hover:bg-gray-700' }}">
                    Sekretariat
                </a>
                <a href="{{ route('admin.bidangPolitikAdmin') }}"
                    class="block px-3 py-2 rounded {{ request()->routeIs('admin.bidangPolitikAdmin') ? 'bg-gray-700 font-bold' : 'hover:bg-gray-700' }}">
                    Bidang Politik
                </a>
                <a href="{{ route('admin.bidangKesatuanAdmin') }}"
                    class="block px-3 py-2 rounded {{ request()->routeIs('admin.bidangKesatuanAdmin') ? 'bg-gray-700 font-bold' : 'hover:bg-gray-700' }}">
                    Bidang Kesatuan Bangsa
                </a>
            </div>
        </div>

        <!-- Berita -->
        <a href="{{ route('admin.beritaAdmin') }}" class="block px-3 py-2 rounded 
                  {{ request()->routeIs('admin.berita*') ? 'bg-gray-700 font-bold' : 'hover:bg-gray-700' }}">
            Berita
        </a>

        <!-- Dokumen -->
        <div class="relative">
            <button @click="openMenu = (openMenu === 'dokumen' ? '' : 'dokumen')"
                class="w-full text-left px-3 py-2 rounded hover:bg-gray-700 flex justify-between items-center">
                <span>Dokumen</span>
                <span x-show="openMenu !== 'dokumen'">&#9662;</span>
                <span x-show="openMenu === 'dokumen'">&#9652;</span>
            </button>

            <div x-show="openMenu === 'dokumen'" x-transition class="mt-2 ml-4 flex flex-col space-y-1">
                <a href="{{ route('admin.programKegiatan-AdminOPD') }}"
                    class="block px-3 py-2 rounded {{ request()->routeIs('admin.programKegiatan-AdminOPD') ? 'bg-gray-700 font-bold' : 'hover:bg-gray-700' }}">
                    Program Kegiatan
                </a>
                <a href="{{ route('admin.produkHukum-AdminOPD') }}"
                    class="block px-3 py-2 rounded {{ request()->routeIs('admin.produkHukum-AdminOPD') ? 'bg-gray-700 font-bold' : 'hover:bg-gray-700' }}">
                    Produk Hukum
                </a>
            </div>
        </div>

        <!-- Galeri -->
        <div class="relative">
            <button @click="openMenu = (openMenu === 'galeri' ? '' : 'galeri')"
                class="w-full text-left px-3 py-2 rounded hover:bg-gray-700 flex justify-between items-center">
                <span>Galeri</span>
                <span x-show="openMenu !== 'galeri'">&#9662;</span>
                <span x-show="openMenu === 'galeri'">&#9652;</span>
            </button>

            <div x-show="openMenu === 'galeri'" x-transition class="mt-2 ml-4 flex flex-col space-y-1">
                <a href="{{ route('admin.galeri-VideoAdmin') }}"
                    class="block px-3 py-2 rounded {{ request()->routeIs('admin.galeri-VideoAdmin') ? 'bg-gray-700 font-bold' : 'hover:bg-gray-700' }}">
                    Video
                </a>
                <a href="{{ route('admin.galeri-FotoAdmin') }}"
                    class="block px-3 py-2 rounded {{ request()->routeIs('admin.galeri-FotoAdmin') ? 'bg-gray-700 font-bold' : 'hover:bg-gray-700' }}">
                    Foto
                </a>
            </div>
        </div>

        <!-- Kontak -->
        <a href="{{ route('admin.kontakOPD-Admin') }}" class="block px-3 py-2 rounded 
                  {{ request()->routeIs('admin.kontakOPD-Admin*') ? 'bg-gray-700 font-bold' : 'hover:bg-gray-700' }}">
            Kontak
        </a>
    </nav>

    <div class="p-4 border-t border-gray-700">
        <form action="{{ route('admin.logout') }}" method="POST">
            @csrf
            <button type="submit" class="w-full text-left px-3 py-2 bg-red-600 hover:bg-red-700 rounded">
                Logout
            </button>
        </form>
    </div>
</aside>

<script src="//unpkg.com/alpinejs" defer></script>