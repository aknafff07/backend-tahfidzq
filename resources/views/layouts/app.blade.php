<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin TahfidzQ</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        cream: '#F3EFE9',       // Background Utama
                        gold: '#D4B996',        // Aksen Emas
                        goldHover: '#C2A785',   // Hover Emas
                        darkSidebar: '#1F1F1F', // Sidebar Gelap
                        textDark: '#2D2D2D',    // Teks Utama
                        navyFirst: '#1A2647',
                    },
                    fontFamily: {
                        sans: ['Poppins', 'sans-serif'],
                    }
                }
            }
        }
    </script>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-white font-sans antialiased text-darkText">

    @auth
    <div class="flex h-screen overflow-hidden">

        <aside class="w-64 bg-navyFirst text-white flex flex-col shadow-2xl hidden md:flex z-20">
            <div class="h-20 flex items-center justify-center border-b border-gray-700">
                <div class="flex items-center gap-2">
                    <div class="mx-auto flex items-center justify-center">
        <img src="{{ asset('assets/images/LOGO-BARU.png') }}" 
             alt="TahfidzQ Logo" 
             class="w-16 h-16 object-contain drop-shadow-[0_0_15px_rgba(255,255,255,0.5)]">
    </div>
                    <span class="text-xl font-bold tracking-wide">TahfidzQ</span>
                </div>
            </div>

            <nav class="flex-1 px-4 py-6 space-y-2 overflow-y-auto">

                <a href="{{ route('dashboard') }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 {{ request()->is('dashboard') ? 'bg-white text-navyFirst font-semibold shadow-lg shadow-gold/20' : 'text-gray-400 hover:bg-gray-800 hover:text-white' }}">
                    <i class="fas fa-home w-5 text-center"></i>
                    <span>Dashboard</span>
                </a>

                <div class="mt-6 mb-2 px-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">Master Data</div>

                <a href="{{ route('users.index') }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 {{ request()->is('users*') ? 'bg-white text-navyFirst font-semibold shadow-lg shadow-gold/20' : 'text-gray-400 hover:bg-gray-800 hover:text-white' }}">
                    <i class="fas fa-users w-5 text-center"></i>
                    <span>Santri & Ustadz</span>
                </a>

                <a href="{{ route('halaqohs.index') }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 {{ request()->is('halaqohs*') ? 'bg-white text-navyFirst font-semibold shadow-lg shadow-gold/20' : 'text-gray-400 hover:bg-gray-800 hover:text-white' }}">
                    <i class="fas fa-mosque w-5 text-center"></i>
                    <span>Data Halaqoh</span>
                </a>

                <div class="mt-6 mb-2 px-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">Laporan</div>

                <a href="{{ route('reports.index') }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 {{ request()->is('reports*') ? 'bg-white text-navyFirst font-semibold shadow-lg shadow-gold/20' : 'text-gray-400 hover:bg-gray-800 hover:text-white' }}">
                    <i class="fas fa-file-alt w-5 text-center"></i>
                    <span>Rekap Hafalan</span>
                </a>
                <a href="{{ route('settings.index') }}"
                        class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 group
                        {{ request()->routeIs('settings.*') ? 'bg-white text-navyFirst font-semibold shadow-md shadow-gold/20' : 'text-gray-400 hover:bg-gray-800 hover:text-white' }}">

                            <i class="fas fa-cogs w-6 text-center transition-transform duration-300 group-hover:rotate-90"></i>

                            <span class="font-semibold text-sm">Pengaturan Sistem</span>
                        </a>

            </nav>

            <div class="p-4 border-t border-gray-700">
                <form action="{{ route('logout-web') }}" method="POST">
                    @csrf
                    <button type="submit" class="flex items-center gap-3 w-full px-4 py-3 text-red-400 hover:bg-red-500/10 hover:text-red-300 rounded-xl transition-all duration-200 group">
                        <i class="fas fa-sign-out-alt w-5 text-center group-hover:animate-pulse"></i>
                        <span>Logout</span>
                    </button>
                </form>
            </div>
        </aside>

        <div class="flex-1 flex flex-col h-screen overflow-hidden relative">

            <header class="bg-white/80 backdrop-blur-md h-16 flex items-center justify-between px-8 shadow-sm z-10 sticky top-0">
                <div class="font-bold text-lg text-darkSidebar md:hidden">TahfidzQ Admin</div>

                <div class="hidden md:block"></div>

                <div class="flex items-center gap-3">
                    <div class="text-right hidden sm:block">
                        <p class="text-sm font-bold text-darkText">{{ Auth::user()->name }}</p>
                        <p class="text-xs text-gray-500">Administrator</p>
                    </div>
                    <div class="h-10 w-10 bg-navyFirst rounded-full flex items-center justify-center text-white font-bold shadow-md">
                        {{ substr(Auth::user()->name, 0, 1) }}
                    </div>
                </div>
            </header>

            <main class="flex-1 overflow-y-auto p-6 md:p-8">

                @if(session('success'))
                    <div class="mb-6 bg-green-50 border-l-4 border-green-500 p-4 rounded-r shadow-sm flex items-center justify-between">
                        <div class="flex items-center">
                            <i class="fas fa-check-circle text-green-500 mr-3"></i>
                            <p class="text-sm text-green-700">{{ session('success') }}</p>
                        </div>
                        <button onclick="this.parentElement.style.display='none'" class="text-green-500 hover:text-green-700">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                @endif

                @yield('content')

            </main>
        </div>
    </div>

    @else
    <div class="min-h-screen flex items-center justify-center">
        @yield('content')
    </div>
    @endauth

</body>
</html>
