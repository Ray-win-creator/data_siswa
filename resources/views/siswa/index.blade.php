@use('Illuminate\Support\Facades\Storage')
<x-layout.default title="Data Siswa">

    {{-- Header --}}
    <div class="flex flex-col md:flex-row items-start md:items-center justify-between mb-8 gap-4">
        <div>
            <h2 class="text-3xl font-bold text-white mb-2">📋 Data Siswa</h2>
            <p class="text-gray-400">Daftar lengkap siswa yang terdaftar di sistem</p>
        </div>
        <div class="flex flex-col sm:flex-row gap-3">
            @if(in_array(Auth::user()->role, ['admin', 'guru']))
            <div class="relative group">
                <button class="bg-gradient-to-r from-green-600 to-green-700 hover:from-green-500 hover:to-green-600 text-white font-semibold px-6 py-3 rounded-lg transition-all shadow-lg shadow-green-500/20 flex items-center">
                    <i data-lucide="download" class="w-5 h-5 mr-2"></i>
                    Export
                </button>
                <div class="absolute right-0 mt-2 w-48 bg-gray-800 rounded-lg shadow-lg py-2 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 z-10 border border-gray-700">
                    <a href="{{ route('siswa.export.excel') }}" class="block px-4 py-2 text-sm text-white hover:bg-gray-700 flex items-center">
                        <i data-lucide="file-spreadsheet" class="w-4 h-4 mr-2"></i> Excel
                    </a>
                    <a href="{{ route('siswa.export.pdf') }}" class="block px-4 py-2 text-sm text-white hover:bg-gray-700 flex items-center">
                        <i data-lucide="file-pdf" class="w-4 h-4 mr-2"></i> PDF
                    </a>
                    <a href="{{ route('siswa.export.word') }}" class="block px-4 py-2 text-sm text-white hover:bg-gray-700 flex items-center">
                        <i data-lucide="file-text" class="w-4 h-4 mr-2"></i> Word
                    </a>
                </div>
            </div>
            <a href="{{ route('siswa.create') }}"
                class="bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-500 hover:to-purple-500 text-white font-semibold px-6 py-3 rounded-lg transition-all shadow-lg shadow-indigo-500/20 flex items-center">
                <i data-lucide="plus" class="w-5 h-5 mr-2"></i>
                Tambah Siswa Baru
            </a>
            @endif
        </div>
    </div>

    {{-- Search & Filter --}}
    <div class="bg-gray-800 rounded-xl shadow-lg p-5 mb-6 border border-gray-700">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="block text-gray-300 text-sm font-medium mb-1">Cari Siswa</label>
                <div class="relative">
                    <input type="text" id="searchInput" placeholder="Cari nama, NISN, jurusan..." 
                        class="w-full bg-gray-700 text-white rounded-lg py-2 px-4 pl-10 border border-gray-600 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/30 transition">
                    <i data-lucide="search" class="w-5 h-5 text-gray-400 absolute left-3 top-2.5"></i>
                </div>
            </div>
            <div>
                <label class="block text-gray-300 text-sm font-medium mb-1">Filter Jurusan</label>
                <select id="jurusanFilter" class="w-full bg-gray-700 text-white rounded-lg py-2 px-4 border border-gray-600 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/30 transition">
                    <option value="">Semua Jurusan</option>
                    <!-- Jurusan akan diisi secara dinamis -->
                </select>
            </div>
            <div>
                <label class="block text-gray-300 text-sm font-medium mb-1">Filter Jenis Kelamin</label>
                <select id="jkFilter" class="w-full bg-gray-700 text-white rounded-lg py-2 px-4 border border-gray-600 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/30 transition">
                    <option value="">Semua Jenis Kelamin</option>
                    <option value="Laki-laki">Laki-laki</option>
                    <option value="Perempuan">Perempuan</option>
                </select>
            </div>
        </div>
    </div>

    {{-- Table Container --}}
    <div class="bg-gray-800 rounded-2xl shadow-xl overflow-hidden border border-gray-700">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left border-collapse">
                <thead class="bg-gradient-to-r from-gray-700 to-gray-800 text-gray-300 uppercase text-xs border-b border-gray-700">
                    <tr>
                        <th class="py-4 px-6">No</th>
                        <th class="py-4 px-6">Foto</th>
                        <th class="py-4 px-6">Nama Lengkap</th>
                        <th class="py-4 px-6">NISN</th>
                        <th class="py-4 px-6">Tempat, Tanggal Lahir</th>
                        <th class="py-4 px-6">Jenis Kelamin</th>
                        <th class="py-4 px-6">Jurusan</th>
                        @if(in_array(Auth::user()->role, ['admin', 'guru']))
                        <th class="py-4 px-6 text-center">Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody id="dataTable">
                    @forelse ($siswas as $index => $siswa)
                        <tr class="border-b border-gray-700 hover:bg-gray-700/40 transition-all group">
                            <td class="py-4 px-6 text-gray-300">{{ $index + $siswas->firstItem() }}</td>
                            <td class="py-4 px-6">
                                @if($siswa->image)
                                    <div class="relative">
                                        <img src="{{ Storage::url('images/' . $siswa->image) }}" 
                                            alt="Foto {{ $siswa->nama_lengkap }}" 
                                            class="w-12 h-12 rounded-lg object-cover border-2 border-transparent group-hover:border-indigo-400 transition"
                                            onerror="this.onerror=null; this.parentElement.innerHTML='<div class=\'bg-gradient-to-br from-gray-600 to-gray-700 border-2 border-dashed rounded-lg w-12 h-12 flex items-center justify-center text-gray-400\'><i data-lucide=\'user\' class=\'w-6 h-6\'></i></div>';">
                                    </div>
                                @else
                                    <div class="bg-gradient-to-br from-gray-600 to-gray-700 border-2 border-dashed rounded-lg w-12 h-12 flex items-center justify-center text-gray-400">
                                        <i data-lucide="user" class="w-6 h-6"></i>
                                    </div>
                                @endif
                            </td>
                            <td class="py-4 px-6 font-semibold">
                                <div class="flex items-center">
                                    <span class="text-white">{{ $siswa->nama_lengkap }}</span>
                                    @if($siswa->jenis_kelamin === 'Laki-laki')
                                        <span class="ml-2 bg-blue-500/20 text-blue-300 text-xs px-2 py-1 rounded-full">L</span>
                                    @else
                                        <span class="ml-2 bg-pink-500/20 text-pink-300 text-xs px-2 py-1 rounded-full">P</span>
                                    @endif
                                </div>
                            </td>
                            <td class="py-4 px-6 text-indigo-300 font-medium">{{ $siswa->nisn }}</td>
                            <td class="py-4 px-6 text-gray-300">{{ $siswa->tempat_lahir }}, {{ \Carbon\Carbon::parse($siswa->tanggal_lahir)->format('d M Y') }}</td>
                            <td class="py-4 px-6">
                                <span class="{{ $siswa->jenis_kelamin === 'Laki-laki' ? 'bg-blue-600/20 text-blue-300' : 'bg-pink-600/20 text-pink-300' }} px-3 py-1 rounded-full text-sm">
                                    {{ $siswa->jenis_kelamin }}
                                </span>
                            </td>
                            <td class="py-4 px-6">
                                <span class="bg-indigo-600/20 text-indigo-300 px-3 py-1 rounded-full text-sm">
                                    {{ $siswa->jurusan }}
                                </span>
                            </td>
                            @if(in_array(Auth::user()->role, ['admin', 'guru']))
                            <td class="py-4 px-6 text-center">
                                <div class="flex items-center justify-center space-x-1">
                                    <a href="{{ route('siswa.show', $siswa->id) }}"
                                        class="bg-blue-600 hover:bg-blue-500 text-white px-2.5 py-1.5 rounded text-xs transition-all shadow shadow-blue-500/20 flex items-center">
                                        <i data-lucide="eye" class="w-3.5 h-3.5 mr-1"></i>
                                        <span class="hidden md:inline">Detail</span>
                                    </a>
                                    <a href="{{ route('siswa.edit', $siswa->id) }}"
                                        class="bg-yellow-600 hover:bg-yellow-500 text-white px-2.5 py-1.5 rounded text-xs transition-all shadow shadow-yellow-500/20 flex items-center ml-1">
                                        <i data-lucide="edit" class="w-3.5 h-3.5 mr-1"></i>
                                        <span class="hidden md:inline">Edit</span>
                                    </a>
                                    <form action="{{ route('siswa.destroy', $siswa->id) }}" method="POST"
                                        onsubmit="return confirm('⚠️ Yakin ingin menghapus data siswa {{ $siswa->nama_lengkap }}?\n\nData yang dihapus tidak dapat dipulihkan.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="bg-red-600 hover:bg-red-500 text-white px-2.5 py-1.5 rounded text-xs transition-all shadow shadow-red-500/20 flex items-center">
                                            <i data-lucide="trash-2" class="w-3.5 h-3.5 mr-1"></i>
                                            <span class="hidden md:inline">Hapus</span>
                                        </button>
                                    </form>
                                </div>
                            </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ in_array(Auth::user()->role, ['admin', 'guru']) ? '8' : '7' }}" class="py-12 text-center">
                                <div class="flex flex-col items-center justify-center">
                                    <i data-lucide="users" class="w-16 h-16 text-gray-500 mb-4"></i>
                                    <h3 class="text-xl font-semibold text-gray-300 mb-2">Belum ada data siswa</h3>
                                    <p class="text-gray-500 mb-4">Tambahkan siswa baru untuk memulai</p>
                                    @if(in_array(Auth::user()->role, ['admin', 'guru']))
                                    <a href="{{ route('siswa.create') }}"
                                        class="bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-500 hover:to-purple-500 text-white font-semibold px-6 py-3 rounded-lg transition-all">
                                        Tambah Siswa Sekarang
                                    </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        <div class="bg-gray-800 border-t border-gray-700 p-4">
            <div class="flex flex-col md:flex-row items-center justify-between gap-4">
                <div class="text-gray-400 text-sm">
                    @if ($siswas->total() > 0)
                        Menampilkan {{ $siswas->firstItem() }} sampai {{ $siswas->lastItem() }} dari {{ $siswas->total() }} data
                    @else
                        Tidak ada data ditemukan
                    @endif
                </div>
                <div class="w-full md:w-auto">
                    {{ $siswas->links('pagination::tailwind') }}
                </div>
            </div>
        </div>
    </div>

    <script>
        // Menambahkan ikon lucide
        lucide.createIcons();
        
        // Fungsi untuk mendapatkan daftar jurusan secara dinamis
        document.addEventListener('DOMContentLoaded', function() {
            const jurusanSelect = document.getElementById('jurusanFilter');
            const rows = document.querySelectorAll('#dataTable tr');
            
            // Kumpulkan semua jurusan unik
            const jurusanSet = new Set();
            rows.forEach(row => {
                const jurusanCell = row.querySelector('td:nth-child(7)');
                if (jurusanCell) {
                    const jurusan = jurusanCell.textContent.trim();
                    if (jurusan && !jurusan.includes('Tambahkan siswa')) {
                        jurusanSet.add(jurusan);
                    }
                }
            });
            
            // Tambahkan ke select jurusan
            Array.from(jurusanSet).sort().forEach(jurusan => {
                const option = document.createElement('option');
                option.value = jurusan;
                option.textContent = jurusan;
                jurusanSelect.appendChild(option);
            });
            
            // Fungsi pencarian
            const searchInput = document.getElementById('searchInput');
            searchInput.addEventListener('keyup', function() {
                filterTable();
            });
            
            // Fungsi filter
            document.querySelectorAll('#jurusanFilter, #jkFilter').forEach(filter => {
                filter.addEventListener('change', function() {
                    filterTable();
                });
            });
            
            // Fungsi utama untuk filter
            function filterTable() {
                const searchTerm = searchInput.value.toLowerCase();
                const jurusanFilterValue = jurusanSelect.value.toLowerCase();
                const jkFilterValue = document.getElementById('jkFilter').value.toLowerCase();
                
                rows.forEach(row => {
                    const cells = row.querySelectorAll('td');
                    if (cells.length > 0) { // Pastikan ini adalah baris data, bukan pesan kosong
                        const nama = cells[2].textContent.toLowerCase();
                        const nisn = cells[3].textContent.toLowerCase();
                        const jurusan = cells[6].textContent.toLowerCase();
                        const jk = row.querySelector('td:nth-child(6) span') ? 
                                  row.querySelector('td:nth-child(6) span').textContent.toLowerCase() : 
                                  cells[5].textContent.toLowerCase();
                        
                        const matchesSearch = nama.includes(searchTerm) || 
                                             nisn.includes(searchTerm) || 
                                             jurusan.includes(searchTerm);
                        
                        const matchesJurusan = !jurusanFilterValue || jurusan.includes(jurusanFilterValue);
                        const matchesJk = !jkFilterValue || jk.includes(jkFilterValue);
                        
                        if (matchesSearch && matchesJurusan && matchesJk) {
                            row.style.display = '';
                        } else {
                            row.style.display = 'none';
                        }
                    }
                });
            }
        });
    </script>

</x-layout.default>