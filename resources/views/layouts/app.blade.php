<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'HAA EduStore — Perangkat Pembelajaran')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="icon" href="{{ asset('images/logo.png') }}" type="image/png">
</head>
<body class="bg-slate-50 text-slate-800 antialiased flex flex-col min-h-screen">

    <!-- Navbar -->
    <header class="bg-white border-b border-slate-200 sticky top-0 z-30">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 h-20 flex items-center justify-between">
            <a href="{{ route('store.index') }}" class="flex items-center">
                <img src="{{ asset('images/logo.png') }}"
                     alt="HAA Edu"
                     class="h-14 sm:h-16 w-auto object-contain">
            </a>

            <nav class="flex items-center gap-4 sm:gap-5 text-sm font-medium">
                <a href="{{ route('store.index') }}" class="text-slate-600 hover:text-blue-700">Katalog</a>
                <a href="{{ route('course.login') }}" class="text-slate-600 hover:text-blue-700">Ruang Belajar</a>
                <a href="{{ route('store.track') }}" class="text-slate-600 hover:text-blue-700">Cek Pesanan</a>
                @auth
                <a href="{{ route('admin.login') }}" class="text-xs bg-slate-100 hover:bg-slate-200 text-slate-700 px-3 py-1.5 rounded-lg">Admin</a>
                @endauth
            </nav>
        </div>
    </header>

    <!-- Konten Utama -->
    <main class="flex-1">
        @if(session('success'))
            <div class="max-w-6xl mx-auto px-4 mt-4">
                <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-lg text-sm">
                    {{ session('success') }}
                </div>
            </div>
        @endif

        @if(session('error'))
            <div class="max-w-6xl mx-auto px-4 mt-4">
                <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg text-sm">
                    {{ session('error') }}
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t border-slate-200 mt-16 py-6 text-center text-sm text-slate-500">
        &copy; {{ date('Y') }} HAA EduStore — Perangkat Pembelajaran, Bank Soal.
    </footer>

</body>
</html>
