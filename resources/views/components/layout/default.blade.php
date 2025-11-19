<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Aplikasi Data Siswa' }}</title>

    {{-- Tailwind CSS --}}
    <script src="https://cdn.tailwindcss.com"></script>

    {{-- Google Fonts --}}
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">

    {{-- Lucide Icons --}}
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
        /* animasi halus untuk hover dan transisi */
        .transition-base {
            @apply transition duration-200 ease-in-out;
        }
    </style>
</head>

<body class="bg-gray-950 text-gray-100 flex min-h-screen">
    {{-- SIDEBAR --}}
    <aside class="w-64 bg-gray-900 border-r border-gray-800 flex flex-col shadow-lg">
        <div class="px-6 py-5 flex items-center justify-between border-b border-gray-800">
            <h1 class="text-2xl font-bold text-indigo-400 flex items-center gap-2">
                <i data-lucide="book-open" class="w-6 h-6"></i> 
                Data Siswa
            </h1>
        </div>

        <nav class="flex-1 px-4 py-6 space-y-1">
            <a href="{{ url('/') }}"
                class="flex items-center px-4 py-2 rounded-lg transition-base 
                       {{ request()->is('/') ? 'bg-indigo-600 text-white shadow' : 'hover:bg-gray-800 text-gray-300' }}">
                <i data-lucide="home" class="w-5 h-5 mr-3"></i>
                Dashboard
            </a>

            @if(in_array(Auth::user()->role, ['admin', 'guru']))
            <a href="{{ route('siswa.index') }}"
                class="flex items-center px-4 py-2 rounded-lg transition-base 
                       {{ request()->is('data-siswa*') ? 'bg-indigo-600 text-white shadow' : 'hover:bg-gray-800 text-gray-300' }}">
                <i data-lucide="users" class="w-5 h-5 mr-3"></i>
                Data Siswa
            </a>

            {{-- <a href="{{ route('siswa.create') }}"
                class="flex items-center px-4 py-2 rounded-lg transition-base 
                       {{ request()->is('data-siswa/create') ? 'bg-indigo-600 text-white shadow' : 'hover:bg-gray-800 text-gray-300' }}">
                <i data-lucide="user-plus" class="w-5 h-5 mr-3"></i>
                Tambah Siswa
            </a> --}}
            @elseif(Auth::user()->role === 'siswa')
            <a href="{{ route('siswa.index') }}"
                class="flex items-center px-4 py-2 rounded-lg transition-base 
                       {{ request()->is('data-siswa*') ? 'bg-indigo-600 text-white shadow' : 'hover:bg-gray-800 text-gray-300' }}">
                <i data-lucide="users" class="w-5 h-5 mr-3"></i>
                Data Siswa
            </a>
            @endif
        </nav>

        <div class="p-4 border-t border-gray-800">
            @auth
            <div class="flex items-center space-x-3 mb-4 px-3 py-2 rounded-lg bg-gray-800">
                <div class="w-10 h-10 bg-indigo-600 rounded-full flex items-center justify-center font-semibold">
                    {{ substr(Auth::user()->name, 0, 1) }}
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-medium text-white truncate">{{ Auth::user()->name }}</p>
                    <p class="text-xs text-gray-400 truncate">{{ Auth::user()->email }}</p>
                </div>
            </div>
            @endauth
            <p class="text-xs text-gray-500 text-center">
                &copy; {{ date('Y') }} <span class="text-indigo-400 font-semibold">Laravel App</span>
            </p>
        </div>
    </aside>

    {{-- KONTEN UTAMA --}}
    <div class="flex-1 flex flex-col">
        {{-- NAVBAR --}}
        <header class="bg-gray-900 border-b border-gray-800 px-6 py-4 flex items-center justify-between sticky top-0 z-40 shadow-md">
            <h1 class="text-xl font-semibold text-gray-100">{{ $title ?? 'Dashboard' }}</h1>
            <div class="flex items-center space-x-4">
                <button class="p-2 rounded-lg bg-gray-800 hover:bg-gray-700 transition-base">
                    <i data-lucide="bell" class="w-5 h-5 text-gray-300"></i>
                </button>
                <div class="flex items-center space-x-2 bg-gray-800 px-3 py-2 rounded-lg">
                    <div class="w-8 h-8 bg-indigo-500 rounded-full flex items-center justify-center font-semibold">
                        {{ Auth::check() ? substr(Auth::user()->name, 0, 1) : 'A' }}
                    </div>
                    <span class="text-gray-200 font-medium">{{ Auth::check() ? Auth::user()->name : 'Admin' }}</span>
                    @if(Auth::check())
                    <a href="{{ route('logout') }}" 
                       onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                       class="ml-4 text-red-500 hover:text-red-400">
                        <i data-lucide="log-out" class="w-5 h-5"></i>
                    </a>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
                        @csrf
                    </form>
                    @endif
                </div>
            </div>
        </header>

        {{-- ISI HALAMAN --}}
        <main class="flex-1 p-8 overflow-y-auto bg-gray-950">
            {{ $slot }}
        </main>

        {{-- Notifikasi --}}
        <div id="notification-container" class="fixed bottom-4 right-4 z-50 space-y-2"></div>
    </div>

    <script>
        lucide.createIcons();
        
        // Fungsi untuk menampilkan notifikasi
        function showNotification(message, type = 'info') {
            const container = document.getElementById('notification-container');
            const notificationId = Date.now();
            
            // Menentukan warna berdasarkan tipe notifikasi
            let bgColor, icon;
            switch(type) {
                case 'success':
                    bgColor = 'bg-green-600';
                    icon = 'check-circle';
                    break;
                case 'error':
                    bgColor = 'bg-red-600';
                    icon = 'alert-circle';
                    break;
                case 'warning':
                    bgColor = 'bg-yellow-600';
                    icon = 'alert-triangle';
                    break;
                default:
                    bgColor = 'bg-blue-600';
                    icon = 'info';
            }
            
            const notification = document.createElement('div');
            notification.id = `notification-${notificationId}`;
            notification.className = `notification-item ${bgColor} text-white px-6 py-4 rounded-lg shadow-lg flex items-center transform transition-all duration-300 opacity-0 translate-y-4`;
            notification.innerHTML = `
                <i data-lucide="${icon}" class="w-5 h-5 mr-3"></i>
                <span class="flex-1">${message}</span>
                <button onclick="closeNotification(${notificationId})" class="ml-4 text-white hover:text-gray-200 focus:outline-none">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            `;
            
            container.appendChild(notification);
            lucide.createIcons(); // Inisialisasi ikon di notifikasi baru
            
            // Animasi muncul
            setTimeout(() => {
                notification.classList.remove('opacity-0', 'translate-y-4');
                notification.classList.add('opacity-100', 'translate-y-0');
            }, 10);
            
            // Otomatis sembunyikan setelah beberapa detik
            setTimeout(() => {
                closeNotification(notificationId);
            }, 5000);
        }
        
        // Fungsi untuk menutup notifikasi
        function closeNotification(id) {
            const notification = document.getElementById(`notification-${id}`);
            if (notification) {
                notification.classList.add('opacity-0', 'translate-y-4');
                setTimeout(() => {
                    notification.remove();
                }, 300);
            }
        }
        
        // Menampilkan notifikasi dari session
        @if(session('success'))
            showNotification('{{ session('success') }}', 'success');
        @endif
        
        @if(session('error'))
            showNotification('{{ session('error') }}', 'error');
        @endif
        
        @if($errors->any())
            @foreach($errors->all() as $error)
                showNotification('{{ $error }}', 'error');
            @endforeach
        @endif
    </script>
</body>
</html>
    </div>

    <script>
        lucide.createIcons();
    </script>
</body>
</html>