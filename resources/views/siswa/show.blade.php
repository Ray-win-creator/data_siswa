@use('Illuminate\Support\Facades\Storage')
<x-layout.default title="Detail Siswa">
    <div class="max-w-6xl mx-auto">
        <div class="bg-gray-800 rounded-2xl shadow-2xl overflow-hidden">
            <!-- Header dengan gambar profil dan info utama -->
            <div class="bg-gradient-to-r from-indigo-800 via-purple-800 to-pink-800 p-6 md:p-8">
                <div class="flex flex-col md:flex-row items-center">
                    <div class="relative">
                        @if($siswa->image)
                            <img 
                                src="{{ Storage::url('images/' . $siswa->image) }}?{{ time() }}" 
                                alt="Foto {{ $siswa->nama_lengkap }}" 
                                class="w-32 h-32 rounded-full object-cover border-4 border-white shadow-lg"
                                onerror="this.onerror=null; this.parentElement.innerHTML='<div class=\'bg-gray-200 border-2 border-dashed rounded-full w-32 h-32 flex items-center justify-center text-gray-500\'><i data-lucide=\'user\' class=\'w-16 h-16\'></i></div>';"
                            >
                        @else
                            <div class="bg-gradient-to-br from-indigo-500 to-purple-600 border-4 border-white rounded-full w-32 h-32 flex items-center justify-center text-white shadow-lg">
                                <i data-lucide="user" class="w-16 h-16"></i>
                            </div>
                        @endif
                        <div class="absolute -bottom-2 -right-2 bg-white rounded-full p-2 shadow-lg">
                            @if($siswa->jenis_kelamin === 'Laki-laki')
                                <i data-lucide="user-round" class="w-6 h-6 text-blue-500"></i>
                            @else
                                <i data-lucide="user-round" class="w-6 h-6 text-pink-500"></i>
                            @endif
                        </div>
                    </div>
                    <div class="md:ml-8 mt-6 md:mt-0 text-center md:text-left">
                        <h1 class="text-3xl md:text-4xl font-bold text-white">{{ $siswa->nama_lengkap }}</h1>
                        <div class="mt-4 flex flex-wrap justify-center md:justify-start gap-3">
                            <div class="bg-indigo-600 bg-opacity-80 px-4 py-2 rounded-full flex items-center">
                                <i data-lucide="id-card" class="w-5 h-5 mr-2"></i>
                                <span class="font-semibold">NISN: {{ $siswa->nisn }}</span>
                            </div>
                            <div class="px-4 py-2 {{ $siswa->jenis_kelamin === 'Laki-laki' ? 'bg-blue-600' : 'bg-pink-600' }} bg-opacity-80 rounded-full flex items-center">
                                <i data-lucide="venetian-mask" class="w-5 h-5 mr-2"></i>
                                <span class="font-semibold">{{ $siswa->jenis_kelamin }}</span>
                            </div>
                        </div>
                        <div class="mt-3 flex flex-wrap justify-center md:justify-start gap-3">
                            <div class="bg-indigo-700 bg-opacity-70 px-4 py-2 rounded-full flex items-center">
                                <i data-lucide="graduation-cap" class="w-5 h-5 mr-2"></i>
                                <span>{{ $siswa->jurusan }}</span>
                            </div>
                            <div class="bg-purple-700 bg-opacity-70 px-4 py-2 rounded-full flex items-center">
                                <i data-lucide="map-pin" class="w-5 h-5 mr-2"></i>
                                <span>{{ $siswa->tempat_lahir }}, {{ \Carbon\Carbon::parse($siswa->tanggal_lahir)->format('d F Y') }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Body konten -->
            <div class="p-6 md:p-8">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                    <!-- Informasi Pribadi -->
                    <div class="bg-gradient-to-br from-gray-700 to-gray-800 rounded-xl p-6 shadow-lg border border-gray-600">
                        <div class="flex items-center mb-5">
                            <div class="bg-indigo-600 p-3 rounded-lg mr-4">
                                <i data-lucide="user" class="w-6 h-6 text-white"></i>
                            </div>
                            <h2 class="text-2xl font-bold text-indigo-300">Informasi Pribadi</h2>
                        </div>
                        <div class="space-y-4">
                            <div class="flex flex-wrap items-center pb-3 border-b border-gray-600">
                                <div class="w-40 text-gray-400 font-medium">Nama Lengkap</div>
                                <div class="text-white text-lg">: {{ $siswa->nama_lengkap }}</div>
                            </div>
                            <div class="flex flex-wrap items-center pb-3 border-b border-gray-600">
                                <div class="w-40 text-gray-400 font-medium">NISN</div>
                                <div class="text-white text-lg">: {{ $siswa->nisn }}</div>
                            </div>
                            <div class="flex flex-wrap items-center pb-3 border-b border-gray-600">
                                <div class="w-40 text-gray-400 font-medium">Tempat, Tanggal Lahir</div>
                                <div class="text-white text-lg">: {{ $siswa->tempat_lahir }}, {{ \Carbon\Carbon::parse($siswa->tanggal_lahir)->format('d F Y') }}</div>
                            </div>
                            <div class="flex flex-wrap items-center pb-3 border-b border-gray-600">
                                <div class="w-40 text-gray-400 font-medium">Jenis Kelamin</div>
                                <div class="text-white text-lg flex items-center">
                                    : {{ $siswa->jenis_kelamin }}
                                    @if($siswa->jenis_kelamin === 'Laki-laki')
                                        <i data-lucide="mars" class="w-5 h-5 ml-2 text-blue-400"></i>
                                    @else
                                        <i data-lucide="venus" class="w-5 h-5 ml-2 text-pink-400"></i>
                                    @endif
                                </div>
                            </div>
                            <div class="flex flex-wrap items-center pb-3 border-b border-gray-600">
                                <div class="w-40 text-gray-400 font-medium">Agama</div>
                                <div class="text-white text-lg">: {{ $siswa->agama }}</div>
                            </div>
                            <div class="flex flex-wrap">
                                <div class="w-40 text-gray-400 font-medium">Alamat</div>
                                <div class="text-white text-lg">: {{ $siswa->alamat }}</div>
                            </div>
                        </div>
                    </div>

                    <!-- Informasi Pendidikan & Kontak -->
                    <div class="space-y-8">
                        <!-- Informasi Pendidikan -->
                        <div class="bg-gradient-to-br from-gray-700 to-gray-800 rounded-xl p-6 shadow-lg border border-gray-600">
                            <div class="flex items-center mb-5">
                                <div class="bg-purple-600 p-3 rounded-lg mr-4">
                                    <i data-lucide="graduation-cap" class="w-6 h-6 text-white"></i>
                                </div>
                                <h2 class="text-2xl font-bold text-purple-300">Informasi Pendidikan</h2>
                            </div>
                            <div class="space-y-4">
                                <div class="flex flex-wrap items-center pb-3 border-b border-gray-600">
                                    <div class="w-40 text-gray-400 font-medium">Jurusan</div>
                                    <div class="text-white text-lg flex items-center">
                                        : {{ $siswa->jurusan }}
                                        <span class="ml-2 bg-indigo-600 text-xs px-2 py-1 rounded">{{ strtoupper(substr($siswa->jurusan, 0, 3)) }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Informasi Kontak -->
                        <div class="bg-gradient-to-br from-gray-700 to-gray-800 rounded-xl p-6 shadow-lg border border-gray-600">
                            <div class="flex items-center mb-5">
                                <div class="bg-green-600 p-3 rounded-lg mr-4">
                                    <i data-lucide="phone" class="w-6 h-6 text-white"></i>
                                </div>
                                <h2 class="text-2xl font-bold text-green-300">Informasi Kontak</h2>
                            </div>
                            <div class="space-y-4">
                                <div class="flex flex-wrap items-center pb-3 border-b border-gray-600">
                                    <div class="w-40 text-gray-400 font-medium">No. Telepon</div>
                                    <div class="text-white text-lg">: {{ $siswa->no_telepon ?: '-' }}</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Informasi Orang Tua -->
                    <div class="bg-gradient-to-br from-gray-700 to-gray-800 rounded-xl p-6 shadow-lg border border-gray-600 lg:col-span-2">
                        <div class="flex items-center mb-6">
                            <div class="bg-yellow-600 p-3 rounded-lg mr-4">
                                <i data-lucide="users" class="w-6 h-6 text-white"></i>
                            </div>
                            <h2 class="text-2xl font-bold text-yellow-300">Informasi Orang Tua</h2>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="bg-gradient-to-br from-blue-800 to-blue-900 bg-opacity-40 p-5 rounded-xl border border-blue-700">
                                <div class="flex items-center mb-4">
                                    <div class="bg-blue-600 p-2 rounded-full mr-3">
                                        <i data-lucide="user-round" class="w-5 h-5 text-white"></i>
                                    </div>
                                    <h3 class="font-bold text-xl text-blue-300">Ayah</h3>
                                </div>
                                <div class="space-y-3">
                                    <div class="flex flex-wrap">
                                        <div class="w-32 text-gray-300">Nama</div>
                                        <div class="text-white">: {{ $siswa->nama_ayah ?: '-' }}</div>
                                    </div>
                                    <div class="flex flex-wrap">
                                        <div class="w-32 text-gray-300">Pekerjaan</div>
                                        <div class="text-white">: {{ $siswa->pekerjaan_ayah ?: '-' }}</div>
                                    </div>
                                </div>
                            </div>
                            <div class="bg-gradient-to-br from-pink-800 to-pink-900 bg-opacity-40 p-5 rounded-xl border border-pink-700">
                                <div class="flex items-center mb-4">
                                    <div class="bg-pink-600 p-2 rounded-full mr-3">
                                        <i data-lucide="user-round" class="w-5 h-5 text-white"></i>
                                    </div>
                                    <h3 class="font-bold text-xl text-pink-300">Ibu</h3>
                                </div>
                                <div class="space-y-3">
                                    <div class="flex flex-wrap">
                                        <div class="w-32 text-gray-300">Nama</div>
                                        <div class="text-white">: {{ $siswa->nama_ibu ?: '-' }}</div>
                                    </div>
                                    <div class="flex flex-wrap">
                                        <div class="w-32 text-gray-300">Pekerjaan</div>
                                        <div class="text-white">: {{ $siswa->pekerjaan_ibu ?: '-' }}</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Gambar Siswa -->
                    <div class="bg-gradient-to-br from-gray-700 to-gray-800 rounded-xl p-6 shadow-lg border border-gray-600 lg:col-span-2">
                        <div class="flex items-center mb-5">
                            <div class="bg-red-600 p-3 rounded-lg mr-4">
                                <i data-lucide="image" class="w-6 h-6 text-white"></i>
                            </div>
                            <h2 class="text-2xl font-bold text-red-300">Foto Siswa</h2>
                        </div>
                        <div class="flex justify-center">
                            @if($siswa->image)
                                <div class="relative group">
                                    <img 
                                        src="{{ Storage::url('images/' . $siswa->image) }}?{{ time() }}" 
                                        alt="Foto {{ $siswa->nama_lengkap }}" 
                                        class="w-64 h-64 rounded-xl object-cover border-4 border-indigo-500 shadow-xl max-h-[300px]"
                                        onerror="this.onerror=null; this.style.display='none'; this.parentElement.querySelector('.no-image').style.display='block';"
                                    >
                                    <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-30 rounded-xl transition-all duration-300 flex items-center justify-center opacity-0 group-hover:opacity-100">
                                        <div class="bg-white bg-opacity-90 p-3 rounded-full shadow-lg">
                                            <i data-lucide="zoom-in" class="w-6 h-6 text-indigo-600"></i>
                                        </div>
                                    </div>
                                    <div class="no-image absolute inset-0 flex items-center justify-center bg-gray-600 border-2 border-dashed rounded-xl text-gray-400" style="display: none;">
                                        <div class="text-center">
                                            <i data-lucide="user" class="w-16 h-16 mx-auto"></i>
                                            <p class="mt-2 text-lg">Foto Tidak Ditemukan</p>
                                        </div>
                                    </div>
                                </div>
                            @else
                                <div class="bg-gradient-to-br from-gray-600 to-gray-700 border-2 border-dashed border-gray-500 rounded-xl w-64 h-64 flex items-center justify-center text-gray-400">
                                    <div class="text-center">
                                        <i data-lucide="user" class="w-16 h-16 mx-auto"></i>
                                        <p class="mt-2 text-lg">Belum ada foto</p>
                                        <p class="text-sm mt-1">Foto akan ditampilkan disini</p>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Footer dengan tombol aksi -->
            <div class="bg-gradient-to-r from-gray-700 to-gray-800 px-6 py-5 flex flex-col sm:flex-row justify-between items-center gap-4 border-t border-gray-600">
                <a href="{{ route('siswa.index') }}" class="w-full sm:w-auto bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-500 hover:to-purple-500 text-white font-bold px-8 py-3 rounded-lg transition-all text-center flex items-center justify-center">
                    <i data-lucide="arrow-left" class="w-5 h-5 mr-2"></i>
                    Kembali ke Daftar Siswa
                </a>
                <div class="flex flex-col sm:flex-row gap-3 w-full sm:w-auto">
                    <a href="{{ route('siswa.edit', $siswa->id) }}" class="w-full sm:w-auto bg-gradient-to-r from-yellow-600 to-orange-600 hover:from-yellow-500 hover:to-orange-500 text-white font-bold px-8 py-3 rounded-lg transition-all text-center flex items-center justify-center">
                        <i data-lucide="edit" class="w-5 h-5 mr-2"></i>
                        Edit Data
                    </a>
                    <form action="{{ route('siswa.destroy', $siswa->id) }}" method="POST" class="w-full sm:w-auto">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="w-full sm:w-auto bg-gradient-to-r from-red-600 to-pink-600 hover:from-red-500 hover:to-pink-500 text-white font-bold px-8 py-3 rounded-lg transition-all text-center flex items-center justify-center confirm-delete">
                            <i data-lucide="trash-2" class="w-5 h-5 mr-2"></i>
                            Hapus Data
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Menambahkan ikon lucide
        lucide.createIcons();
        
        // Fungsi konfirmasi penghapusan
        document.querySelectorAll('.confirm-delete').forEach(button => {
            button.addEventListener('click', function(e) {
                if (!confirm('⚠️ Apakah Anda yakin ingin menghapus data siswa ini?\n\nData yang dihapus tidak dapat dipulihkan.')) {
                    e.preventDefault();
                }
            });
        });
        
        // Handle image load error
        document.addEventListener('DOMContentLoaded', function() {
            const images = document.querySelectorAll('img');
            images.forEach(img => {
                img.addEventListener('error', function() {
                    // Fallback jika gambar tidak bisa dimuat
                    this.style.display = 'none';
                    const parent = this.parentElement;
                    if (parent) {
                        const noImageDiv = parent.querySelector('.no-image');
                        if (noImageDiv) {
                            noImageDiv.style.display = 'flex';
                        }
                    }
                });
            });
        });
    </script>
</x-layout.default>