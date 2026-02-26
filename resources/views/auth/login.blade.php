<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - TahfidzQ</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        navyBrand: '#1A2647',      // Warna Utama (Navy)
                        bgSoft: '#F7F8FA',         // Warna Background Lembut
                        accentGold: '#D4B996',     // Warna Aksen Gold
                        accentGoldHover: '#C2A785',
                    },
                    fontFamily: {
                        sans: ['Poppins', 'sans-serif'],
                    }
                }
            }
        }
    </script>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Inter:wght@400;500&display=swap" rel="stylesheet">

    <style>
        body { font-family: 'Poppins', sans-serif; }
        .font-inter { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-navyBrand min-h-screen flex items-center justify-center relative overflow-hidden">

    <div class="absolute top-0 left-0 w-full h-full opacity-10 pointer-events-none">
        <div class="absolute -top-24 -left-24 w-96 h-96 bg-accentGold rounded-full blur-3xl"></div>
        <div class="absolute -bottom-24 -right-24 w-96 h-96 bg-accentGold rounded-full blur-3xl"></div>
    </div>

    <div class="w-full max-w-md px-6 relative z-10">

        <div class="text-center mb-10">
    <div class="mx-auto flex items-center justify-center mb-6">
        <img src="{{ asset('assets/images/LOGO-BARU.png') }}" 
             alt="TahfidzQ Logo" 
             class="w-32 h-32 object-contain drop-shadow-[0_0_15px_rgba(255,255,255,0.5)]">
    </div>
    
    <h2 class="text-3xl font-bold text-white tracking-tight">TahfidzQ Admin</h2>
    <p class="text-blue-200/70 font-inter mt-2">Masuk untuk mengelola data ekosistem Quran.</p>
</div>

        <div class="bg-white rounded-[2.5rem] shadow-2xl p-10 border border-white/20">
            <form action="{{ route('login-post') }}" method="POST">
                @csrf

                <div class="mb-6">
                    <label class="block text-navyBrand text-sm font-semibold mb-2 ml-1">Email Address</label>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-gray-400 group-focus-within:text-navyBrand transition-colors" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.206" />
                            </svg>
                        </div>
                        <input type="email" name="email" required
                            class="w-full pl-12 pr-4 py-4 rounded-2xl bg-bgSoft border border-transparent text-navyBrand placeholder-gray-400 font-inter focus:outline-none focus:bg-white focus:border-accentGold focus:ring-4 focus:ring-accentGold/10 transition duration-300"
                            placeholder="name@example.com">
                    </div>
                </div>

                <div class="mb-8">
                    <label class="block text-navyBrand text-sm font-semibold mb-2 ml-1">Password</label>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-gray-400 group-focus-within:text-navyBrand transition-colors" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                            </svg>
                        </div>
                        <input type="password" name="password" required
                            class="w-full pl-12 pr-4 py-4 rounded-2xl bg-bgSoft border border-transparent text-navyBrand placeholder-gray-400 font-inter focus:outline-none focus:bg-white focus:border-accentGold focus:ring-4 focus:ring-accentGold/10 transition duration-300"
                            placeholder="********">
                    </div>
                </div>

                @if($errors->any())
                    <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4 mb-8 rounded-xl font-inter text-sm animate-pulse" role="alert">
                        <p>{{ $errors->first() }}</p>
                    </div>
                @endif

                <button type="submit"
                    class="w-full bg-navyBrand hover:bg-black text-white font-bold py-4 rounded-2xl shadow-xl shadow-navyBrand/30 transition duration-300 transform hover:-translate-y-1 active:scale-95">
                    Masuk Dashboard Admin
                </button>

            </form>
        </div>

        <p class="text-center text-blue-200/40 font-inter text-xs mt-10 tracking-widest uppercase">
            &copy; {{ date('Y') }} TahfidzQ Platform • Enterprise Edition
        </p>
    </div>

</body>
</html>
