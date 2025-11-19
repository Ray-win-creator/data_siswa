@use('Illuminate\Support\Facades\Storage')
<x-layout.default title="Edit Data Siswa">

    <div class="max-w-3xl mx-auto bg-gray-800 rounded-lg shadow-md p-6">
        <h2 class="text-2xl font-semibold text-white mb-6">✏️ Edit Data Siswa</h2>

        <form action="{{ route('siswa.update', $siswa->id) }}" method="POST" class="space-y-4" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                {{-- Nama & NISN --}}
                <div>
                    <label class="text-gray-300 text-sm">Nama Lengkap</label>
                    <input type="text" name="nama_lengkap" value="{{ $siswa->nama_lengkap }}" class="form-input w-full mt-1 rounded-md bg-gray-700 text-white" required>
                </div>
                <div>
                    <label class="text-gray-300 text-sm">NISN</label>
                    <input type="text" name="nisn" value="{{ $siswa->nisn }}" class="form-input w-full mt-1 rounded-md bg-gray-700 text-white" required>
                </div>

                {{-- Tempat & Tanggal Lahir --}}
                <div>
                    <label class="text-gray-300 text-sm">Tempat Lahir</label>
                    <input type="text" name="tempat_lahir" value="{{ $siswa->tempat_lahir }}" class="form-input w-full mt-1 rounded-md bg-gray-700 text-white" required>
                </div>
                <div>
                    <label class="text-gray-300 text-sm">Tanggal Lahir</label>
                    <input type="date" name="tanggal_lahir" value="{{ $siswa->tanggal_lahir }}" class="form-input w-full mt-1 rounded-md bg-gray-700 text-white" required>
                </div>

                {{-- Jenis Kelamin & Agama --}}
                <div>
                    <label class="text-gray-300 text-sm">Jenis Kelamin</label>
                    <select name="jenis_kelamin" class="form-select w-full mt-1 rounded-md bg-gray-700 text-white" required>
                        <option value="Laki-laki" {{ $siswa->jenis_kelamin == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                        <option value="Perempuan" {{ $siswa->jenis_kelamin == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                    </select>
                </div>
                <div>
                    <label class="text-gray-300 text-sm">Agama</label>
                    <input type="text" name="agama" value="{{ $siswa->agama }}" class="form-input w-full mt-1 rounded-md bg-gray-700 text-white" required>
                </div>

                {{-- Alamat & Jurusan --}}
                <div class="md:col-span-2">
                    <label class="text-gray-300 text-sm">Alamat</label>
                    <textarea name="alamat" class="form-input w-full mt-1 rounded-md bg-gray-700 text-white" rows="2" required>{{ $siswa->alamat }}</textarea>
                </div>
                <div>
                    <label class="text-gray-300 text-sm">Jurusan</label>
                    <input type="text" name="jurusan" value="{{ $siswa->jurusan }}" class="form-input w-full mt-1 rounded-md bg-gray-700 text-white" required>
                </div>

                {{-- Nama Orang Tua --}}
                <div>
                    <label class="text-gray-300 text-sm">Nama Ayah</label>
                    <input type="text" name="nama_ayah" value="{{ $siswa->nama_ayah }}" class="form-input w-full mt-1 rounded-md bg-gray-700 text-white">
                </div>
                <div>
                    <label class="text-gray-300 text-sm">Nama Ibu</label>
                    <input type="text" name="nama_ibu" value="{{ $siswa->nama_ibu }}" class="form-input w-full mt-1 rounded-md bg-gray-700 text-white">
                </div>

                {{-- Pekerjaan Orang Tua --}}
                <div>
                    <label class="text-gray-300 text-sm">Pekerjaan Ayah</label>
                    <input type="text" name="pekerjaan_ayah" value="{{ $siswa->pekerjaan_ayah }}" class="form-input w-full mt-1 rounded-md bg-gray-700 text-white">
                </div>
                <div>
                    <label class="text-gray-300 text-sm">Pekerjaan Ibu</label>
                    <input type="text" name="pekerjaan_ibu" value="{{ $siswa->pekerjaan_ibu }}" class="form-input w-full mt-1 rounded-md bg-gray-700 text-white">
                </div>

                {{-- No Telepon & Foto --}}
                <div>
                    <label class="text-gray-300 text-sm">No Telepon</label>
                    <input type="text" name="no_telepon" value="{{ $siswa->no_telepon }}" class="form-input w-full mt-1 rounded-md bg-gray-700 text-white">
                </div>
                <div>
                    <label class="text-gray-300 text-sm">Foto</label>
                    <input type="file" name="image" id="imageInput" class="form-input w-full mt-1 rounded-md bg-gray-700 text-white" accept=".jpeg,.jpg,.png,.gif,.webp,.svg">
                    <p class="text-gray-400 text-xs mt-1">Format yang didukung: JPEG, JPG, PNG, GIF, WEBP, SVG. Maksimal 2MB.</p>
                    <p id="imageError" class="text-red-500 text-xs mt-1 hidden">Format gambar tidak didukung. Gunakan JPEG, JPG, PNG, GIF, WEBP, atau SVG.</p>
                    @if($siswa->image)
                        <p class="text-gray-400 text-sm mt-1">Gambar saat ini: <a href="{{ Storage::url('images/' . $siswa->image) }}" target="_blank" class="text-indigo-400">Lihat Gambar</a></p>
                    @endif
                </div>
            </div>

            <div class="flex justify-end space-x-3 mt-6">
                <a href="{{ route('siswa.index') }}" class="px-4 py-2 bg-gray-600 hover:bg-gray-500 text-white rounded-md">Kembali</a>
                <button type="submit" id="submitBtn" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-500 text-white rounded-md">Update</button>
            </div>
        </form>
    </div>

    <script>
        document.getElementById('imageInput').addEventListener('change', function(e) {
            const file = e.target.files[0];
            const errorElement = document.getElementById('imageError');
            const submitBtn = document.getElementById('submitBtn');
            
            if (file) {
                // Reset errors
                errorElement.classList.add('hidden');
                submitBtn.disabled = false;
                
                // Check file type
                const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
                const fileName = file.name.toLowerCase();
                
                // For SVG, we need special handling
                if (fileName.endsWith('.svg')) {
                    // SVG files might be blocked for security reasons, warn user
                    console.log('SVG file selected. Make sure it is properly validated on the server.');
                } else if (!allowedTypes.includes(file.type)) {
                    // Check if it's a valid image file type
                    const validImagePattern = /\.(jpeg|jpg|png|gif|webp)$/i;
                    if (!validImagePattern.test(fileName)) {
                        errorElement.classList.remove('hidden');
                        submitBtn.disabled = true;
                        e.target.value = ''; // Clear the input
                        return;
                    }
                }
                
                // Check file size (2MB = 2 * 1024 * 1024 bytes)
                if (file.size > 2 * 1024 * 1024) {
                    errorElement.textContent = 'Ukuran file terlalu besar. Maksimal 2MB.';
                    errorElement.classList.remove('hidden');
                    submitBtn.disabled = true;
                    e.target.value = '';
                }
            }
        });
    </script>

</x-layout.default>
