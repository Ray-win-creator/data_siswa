<?php

namespace App\Http\Controllers;

use App\Models\DataSiswa;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

class Siswacontroller extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;

    public function __construct()
    {
        $this->middleware('auth');
    }
    
    // Fungsi untuk memeriksa role
    private function checkRole($allowedRoles)
    {
        $user = Auth::user();
        if (!$user || !in_array($user->role, $allowedRoles)) {
            abort(403, 'Anda tidak memiliki akses ke halaman ini.');
        }
    }
    public function dashboard()
    {
        $totalStudents = DataSiswa::count();
        $maleStudents = DataSiswa::where('jenis_kelamin', 'Laki-laki')->count();
        $femaleStudents = DataSiswa::where('jenis_kelamin', 'Perempuan')->count();
        $uniqueSchools = DataSiswa::distinct('jurusan')->count('jurusan');
        
        $recentStudents = DataSiswa::latest()->limit(5)->get();
        
        $topSchools = DataSiswa::selectRaw('jurusan, COUNT(*) as jumlah')
            ->groupBy('jurusan')
            ->orderBy('jumlah', 'desc')
            ->limit(5)
            ->get();

        return view('dashboard', compact(
            'totalStudents', 
            'maleStudents', 
            'femaleStudents', 
            'uniqueSchools',
            'recentStudents',
            'topSchools'
        ));
    }

    public function index()
    {
        $this->checkRole(['admin', 'guru', 'siswa']); // Semua role bisa lihat
        $siswas = DataSiswa::latest()->paginate(10);
        return view('siswa.index', compact('siswas'));
    }

    public function create()
    {
        $this->checkRole(['admin', 'guru']); // Hanya admin dan guru
        return view('siswa.create');
    }

    public function store(Request $request)
    {
        $this->checkRole(['admin', 'guru']); // Hanya admin dan guru
        $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'nisn' => 'required|unique:data_siswa',
            'tempat_lahir' => 'required|string|max:255',
            'tanggal_lahir' => 'required|date',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'agama' => 'required|string|max:255',
            'alamat' => 'required|string',
            'jurusan' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp,svg|max:2048',
            'nama_ayah' => 'required|string|max:255',
            'nama_ibu' => 'required|string|max:255',
            'pekerjaan_ayah' => 'required|string|max:255',
            'pekerjaan_ibu' => 'required|string|max:255',
            'no_telepon' => 'nullable|string|max:15',
        ], [
            'nama_lengkap.required' => 'Nama lengkap wajib diisi.',
            'nisn.required' => 'NISN wajib diisi.',
            'nisn.unique' => 'NISN sudah terdaftar sebelumnya.',
            'tempat_lahir.required' => 'Tempat lahir wajib diisi.',
            'tanggal_lahir.required' => 'Tanggal lahir wajib diisi.',
            'jenis_kelamin.required' => 'Jenis kelamin wajib dipilih.',
            'agama.required' => 'Agama wajib diisi.',
            'alamat.required' => 'Alamat wajib diisi.',
            'jurusan.required' => 'Jurusan wajib dipilih.',
            'image.image' => 'File yang diunggah harus berupa gambar.',
            'image.mimes' => 'Format gambar tidak didukung. Gunakan jpeg, png, jpg, gif, webp, atau svg.',
            'image.max' => 'Ukuran gambar terlalu besar. Maksimal 2MB.',
            'image.file' => 'File yang diunggah harus berupa file yang valid.',
            'image.dimensions' => 'Gambar harus memiliki dimensi yang valid.',
            'nama_ayah.required' => 'Nama ayah wajib diisi.',
            'nama_ibu.required' => 'Nama ibu wajib diisi.',
        ]);

        $data = $request->except('image');
        
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            
            // Validasi tambahan untuk memastikan file adalah gambar yang valid
            $allowedMimes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp', 'image/svg+xml'];
            $mimeType = $image->getMimeType();
            
            if (!in_array($mimeType, $allowedMimes)) {
                return redirect()->back()->withInput()->withErrors(['image' => 'Format gambar tidak didukung. Silakan gunakan format: JPEG, JPG, PNG, GIF, WEBP, atau SVG.']);
            }
            
            // Generate nama file yang unik
            $extension = $image->getClientOriginalExtension();
            
            // Pastikan ekstensi yang diunggah cocok dengan format yang diizinkan
            $allowedExtensions = ['jpeg', 'jpg', 'png', 'gif', 'webp', 'svg'];
            if (!in_array(strtolower($extension), $allowedExtensions)) {
                return redirect()->back()->withInput()->withErrors(['image' => 'Ekstensi file tidak didukung. Silakan gunakan format: JPEG, JPG, PNG, GIF, WEBP, atau SVG.']);
            }
            
            $imageName = time() . '_' . uniqid() . '.' . $extension;
            
            try {
                $path = $image->storeAs('images', $imageName, 'public');
                $data['image'] = $imageName;
            } catch (\Exception $e) {
                Log::error('File upload error: ' . $e->getMessage());
                return redirect()->back()->withInput()->withErrors(['image' => 'Gagal mengupload gambar: ' . $e->getMessage() . '. Silakan coba lagi.']);
            }
        }
        
        DataSiswa::create($data);

        return redirect()->route('siswa.index')->with('success', '✅ Siswa baru berhasil ditambahkan ke database!');
    }

    public function edit(DataSiswa $siswa)
    {
        $this->checkRole(['admin', 'guru']); // Hanya admin dan guru
        return view('siswa.edit', compact('siswa'));
    }

    public function update(Request $request, DataSiswa $siswa)
    {
        $this->checkRole(['admin', 'guru']); // Hanya admin dan guru
        $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'nisn' => 'required|unique:data_siswa,nisn,' . $siswa->id,
            'tempat_lahir' => 'required|string|max:255',
            'tanggal_lahir' => 'required|date',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'agama' => 'required|string|max:255',
            'alamat' => 'required|string',
            'jurusan' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp,svg|max:2048',
            'nama_ayah' => 'required|string|max:255',
            'nama_ibu' => 'required|string|max:255',
            'pekerjaan_ayah' => 'required|string|max:255',
            'pekerjaan_ibu' => 'required|string|max:255',
            'no_telepon' => 'nullable|string|max:15',
        ], [
            'nama_lengkap.required' => 'Nama lengkap wajib diisi.',
            'nisn.required' => 'NISN wajib diisi.',
            'nisn.unique' => 'NISN sudah terdaftar sebelumnya.',
            'tempat_lahir.required' => 'Tempat lahir wajib diisi.',
            'tanggal_lahir.required' => 'Tanggal lahir wajib diisi.',
            'jenis_kelamin.required' => 'Jenis kelamin wajib dipilih.',
            'agama.required' => 'Agama wajib diisi.',
            'alamat.required' => 'Alamat wajib diisi.',
            'jurusan.required' => 'Jurusan wajib dipilih.',
            'image.image' => 'File yang diunggah harus berupa gambar.',
            'image.mimes' => 'Format gambar tidak didukung. Gunakan jpeg, png, jpg, gif, webp, atau svg.',
            'image.max' => 'Ukuran gambar terlalu besar. Maksimal 2MB.',
            'image.file' => 'File yang diunggah harus berupa file yang valid.',
            'image.dimensions' => 'Gambar harus memiliki dimensi yang valid.',
            'nama_ayah.required' => 'Nama ayah wajib diisi.',
            'nama_ibu.required' => 'Nama ibu wajib diisi.',
        ]);

        $data = $request->except('image');
        
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            
            // Validasi tambahan untuk memastikan file adalah gambar yang valid
            $allowedMimes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp', 'image/svg+xml'];
            $mimeType = $image->getMimeType();
            
            if (!in_array($mimeType, $allowedMimes)) {
                return redirect()->back()->withInput()->withErrors(['image' => 'Format gambar tidak didukung. Silakan gunakan format: JPEG, JPG, PNG, GIF, WEBP, atau SVG.']);
            }
            
            // Generate nama file yang unik
            $extension = $image->getClientOriginalExtension();
            
            // Pastikan ekstensi yang diunggah cocok dengan format yang diizinkan
            $allowedExtensions = ['jpeg', 'jpg', 'png', 'gif', 'webp', 'svg'];
            if (!in_array(strtolower($extension), $allowedExtensions)) {
                return redirect()->back()->withInput()->withErrors(['image' => 'Ekstensi file tidak didukung. Silakan gunakan format: JPEG, JPG, PNG, GIF, WEBP, atau SVG.']);
            }
            
            // Hapus gambar lama jika ada
            if ($siswa->image) {
                try {
                    Storage::delete('images/' . $siswa->image);
                } catch (\Exception $e) {
                    Log::warning('Failed to delete old image: ' . $e->getMessage());
                }
            }
            
            $imageName = time() . '_' . uniqid() . '.' . $extension;
            
            try {
                $path = $image->storeAs('images', $imageName, 'public');
                $data['image'] = $imageName;
            } catch (\Exception $e) {
                Log::error('File upload error: ' . $e->getMessage());
                return redirect()->back()->withInput()->withErrors(['image' => 'Gagal mengupload gambar: ' . $e->getMessage() . '. Silakan coba lagi.']);
            }
        }
        
        $siswa->update($data);

        return redirect()->route('siswa.index')->with('success', '✏️ Data siswa berhasil diperbarui!');
    }

    public function destroy(DataSiswa $siswa)
    {
        $this->checkRole(['admin', 'guru']); // Hanya admin dan guru
        // Hapus gambar jika ada
        if ($siswa->image) {
            try {
                Storage::delete('images/' . $siswa->image);
            } catch (\Exception $e) {
                Log::warning('Failed to delete image: ' . $e->getMessage());
            }
        }
        
        $siswa->delete();
        return redirect()->route('siswa.index')->with('success', '🗑️ Data siswa berhasil dihapus dari database!');
    }

    public function show(DataSiswa $siswa)
    {
        $this->checkRole(['admin', 'guru', 'siswa']); // Semua role bisa lihat detail
        return view('siswa.show', compact('siswa'));
    }
}
