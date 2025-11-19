<x-layout.default title="Dashboard">

    <!-- Statistic Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Total Siswa Card -->
        <div class="bg-gradient-to-br from-indigo-700 to-indigo-800 rounded-2xl shadow-lg p-6 border border-indigo-600/30">
            <div class="flex items-center">
                <div class="bg-indigo-500/20 p-3 rounded-xl mr-4">
                    <i data-lucide="users" class="w-8 h-8 text-indigo-300"></i>
                </div>
                <div>
                    <p class="text-indigo-200 text-sm">Total Siswa</p>
                    <p class="text-3xl font-bold text-white">{{ $totalStudents }}</p>
                </div>
            </div>
            <div class="mt-4">
                <div class="w-full bg-indigo-900/30 rounded-full h-2">
                    <div class="bg-indigo-400 h-2 rounded-full" style="width: 100%"></div>
                </div>
            </div>
        </div>

        <!-- Laki-laki Card -->
        <div class="bg-gradient-to-br from-blue-700 to-blue-800 rounded-2xl shadow-lg p-6 border border-blue-600/30">
            <div class="flex items-center">
                <div class="bg-blue-500/20 p-3 rounded-xl mr-4">
                    <i data-lucide="user-round" class="w-8 h-8 text-blue-300"></i>
                </div>
                <div>
                    <p class="text-blue-200 text-sm">Laki-laki</p>
                    <p class="text-3xl font-bold text-white">{{ $maleStudents }}</p>
                </div>
            </div>
            <div class="mt-4">
                <div class="w-full bg-blue-900/30 rounded-full h-2">
                    <div class="bg-blue-400 h-2 rounded-full" style="width: {{ $totalStudents > 0 ? ($maleStudents / $totalStudents * 100) : 0 }}%"></div>
                </div>
            </div>
        </div>

        <!-- Perempuan Card -->
        <div class="bg-gradient-to-br from-pink-700 to-pink-800 rounded-2xl shadow-lg p-6 border border-pink-600/30">
            <div class="flex items-center">
                <div class="bg-pink-500/20 p-3 rounded-xl mr-4">
                    <i data-lucide="user-round" class="w-8 h-8 text-pink-300"></i>
                </div>
                <div>
                    <p class="text-pink-200 text-sm">Perempuan</p>
                    <p class="text-3xl font-bold text-white">{{ $femaleStudents }}</p>
                </div>
            </div>
            <div class="mt-4">
                <div class="w-full bg-pink-900/30 rounded-full h-2">
                    <div class="bg-pink-400 h-2 rounded-full" style="width: {{ $totalStudents > 0 ? ($femaleStudents / $totalStudents * 100) : 0 }}%"></div>
                </div>
            </div>
        </div>

        <!-- Jurusan Card -->
        <div class="bg-gradient-to-br from-green-700 to-green-800 rounded-2xl shadow-lg p-6 border border-green-600/30">
            <div class="flex items-center">
                <div class="bg-green-500/20 p-3 rounded-xl mr-4">
                    <i data-lucide="book-open" class="w-8 h-8 text-green-300"></i>
                </div>
                <div>
                    <p class="text-green-200 text-sm">Jumlah Jurusan</p>
                    <p class="text-3xl font-bold text-white">{{ $uniqueSchools }}</p>
                </div>
            </div>
            <div class="mt-4">
                <div class="w-full bg-green-900/30 rounded-full h-2">
                    <div class="bg-green-400 h-2 rounded-full" style="width: 100%"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Students and Top Schools -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Recent Students Table -->
        <div class="bg-gradient-to-br from-gray-800 to-gray-900 rounded-2xl shadow-xl p-6 border border-gray-700">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-xl font-bold text-white flex items-center">
                    <i data-lucide="user-plus" class="w-6 h-6 mr-2 text-green-400"></i>
                    Siswa Terbaru
                </h3>
                <a href="{{ route('siswa.index') }}" class="text-indigo-400 hover:text-indigo-300 text-sm font-medium flex items-center">
                    Lihat Semua
                    <i data-lucide="arrow-right" class="w-4 h-4 ml-1"></i>
                </a>
            </div>
            
            <div class="overflow-hidden">
                <table class="min-w-full divide-y divide-gray-700">
                    <thead>
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Nama</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">NISN</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Jurusan</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Jenis Kelamin</th>
                            @if(in_array(Auth::user()->role, ['admin', 'guru']))
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Aksi</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-700">
                        @forelse($recentStudents as $siswa)
                        <tr class="hover:bg-gray-700/50 transition">
                            <td class="px-4 py-3 text-sm font-medium text-white">{{ Str::limit($siswa->nama_lengkap, 20) }}</td>
                            <td class="px-4 py-3 text-sm text-gray-300">{{ $siswa->nisn }}</td>
                            <td class="px-4 py-3 text-sm text-gray-300"><span class="bg-indigo-600/20 text-indigo-300 px-2 py-1 rounded text-xs">{{ Str::limit($siswa->jurusan, 10) }}</span></td>
                            <td class="px-4 py-3 text-sm">
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                    {{ $siswa->jenis_kelamin === 'Laki-laki' ? 'bg-blue-500/20 text-blue-300' : 'bg-pink-500/20 text-pink-300' }}">
                                    {{ $siswa->jenis_kelamin }}
                                </span>
                            </td>
                            @if(in_array(Auth::user()->role, ['admin', 'guru']))
                            <td class="px-4 py-3 text-sm">
                                <a href="{{ route('siswa.show', $siswa->id) }}" class="text-blue-400 hover:text-blue-300 mr-1.5">
                                    <i data-lucide="eye" class="w-3.5 h-3.5"></i>
                                </a>
                                <a href="{{ route('siswa.edit', $siswa->id) }}" class="text-yellow-400 hover:text-yellow-300 mr-1.5">
                                    <i data-lucide="edit" class="w-3.5 h-3.5"></i>
                                </a>
                                <form action="{{ route('siswa.destroy', $siswa->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-400 hover:text-red-300">
                                        <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                    </button>
                                </form>
                            </td>
                            @endif
                        </tr>
                        @empty
                        <tr>
                            <td colspan="{{ in_array(Auth::user()->role, ['admin', 'guru']) ? '5' : '4' }}" class="px-4 py-6 text-center text-gray-400">
                                <div class="flex flex-col items-center justify-center">
                                    <i data-lucide="user-x" class="w-12 h-12 text-gray-600 mb-2"></i>
                                    <p>Tidak ada data siswa terbaru</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Top Schools -->
        <div class="bg-gradient-to-br from-gray-800 to-gray-900 rounded-2xl shadow-xl p-6 border border-gray-700">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-xl font-bold text-white flex items-center">
                    <i data-lucide="trending-up" class="w-6 h-6 mr-2 text-yellow-400"></i>
                    Jurusan Paling Banyak
                </h3>
            </div>
            <div class="space-y-4">
                @forelse($topSchools as $index => $school)
                <div class="flex items-center">
                    <div class="w-8 h-8 flex items-center justify-center rounded-lg bg-indigo-600/20 text-indigo-300 text-sm font-bold mr-3">
                        {{ $index + 1 }}
                    </div>
                    <div class="flex-1">
                        <div class="flex justify-between items-center mb-1">
                            <span class="text-white font-medium">{{ $school->jurusan }}</span>
                            <span class="text-indigo-400 font-bold">{{ $school->jumlah }}</span>
                        </div>
                        <div class="w-full bg-gray-700 rounded-full h-2">
                            <div class="bg-gradient-to-r from-indigo-500 to-purple-500 h-2 rounded-full" 
                                style="width: {{ $totalStudents > 0 ? ($school->jumlah / $totalStudents * 100) : 0 }}%"></div>
                        </div>
                    </div>
                </div>
                @empty
                <div class="text-center py-8 text-gray-400">
                    <i data-lucide="folder-open" class="w-12 h-12 mx-auto mb-2"></i>
                    <p>Tidak ada data jurusan</p>
                </div>
                @endforelse
            </div>
        </div>
    </div>

    <script>
        // Menambahkan ikon lucide
        lucide.createIcons();

        // Animasi counter untuk statistik
        document.addEventListener('DOMContentLoaded', function() {
            const counters = document.querySelectorAll('.text-3xl');
            counters.forEach(counter => {
                const target = +counter.innerText;
                const duration = 1000; // ms
                const step = target / (duration / 16); // 16ms per frame
                let current = 0;
                
                const timer = setInterval(() => {
                    current += step;
                    if (current >= target) {
                        counter.innerText = target;
                        clearInterval(timer);
                    } else {
                        counter.innerText = Math.floor(current);
                    }
                }, 16);
            });
        });
    </script>

</x-layout.default>