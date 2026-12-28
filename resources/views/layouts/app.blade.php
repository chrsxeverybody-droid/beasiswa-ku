
<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'BEASISWA-KU | Telkom University Surabaya')</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        heading: ['Plus Jakarta Sans', 'sans-serif'],
                    },
                    colors: {
                        crimson: {
                            DEFAULT: '#A61C3C',
                            light: '#D9264E',
                            dark: '#7A142D',
                            soft: '#FFF1F4',
                        },
                        navy: {
                            DEFAULT: '#0F172A',
                            slate: '#1E293B',
                            muted: '#334155',
                        }
                    },
                    boxShadow: {
                        crimson: '0 12px 30px -8px rgba(166, 28, 60, 0.42)',
                        soft: '0 14px 40px -12px rgba(15, 23, 42, 0.10)',
                        glow: '0 0 28px rgba(217, 38, 78, 0.25)',
                    }
                }
            }
        }
    </script>

    <link rel="stylesheet" href="{{ asset('css/app.css') }}">

    @stack('styles')
</head>

<body class="antialiased selection:bg-crimson selection:text-white flex flex-col min-h-screen">

    <!-- Scroll Progress -->
    <div id="scroll-progress"></div>

    <!-- Navbar -->
    <header class="fixed top-0 left-0 right-0 z-50 navbar-glass">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-20 gap-4">

                <!-- Logo -->
                <a href="{{ route('home') }}" class="flex items-center shrink-0">
                    <svg class="h-10 sm:h-11 w-auto"
                         viewBox="0 0 240 68"
                         fill="none"
                         xmlns="http://www.w3.org/2000/svg">

                        <path d="M8 10C18 10 26 12.5 32 18C38 12.5 46 10 56 10V23C46 23 38 25.5 32 31C26 25.5 18 23 8 23V10Z"
                              fill="#ED1C24"/>

                        <path d="M12 28H24V46C24 50.4 27.6 54 32 54C36.4 54 40 50.4 40 46V28H52V46C52 57.04 43.04 66 32 66C20.96 66 12 57.04 12 46V28Z"
                              fill="#6B7280"/>

                        <text x="68" y="34"
                              font-family="Plus Jakarta Sans, sans-serif"
                              font-weight="800"
                              font-size="29"
                              fill="#0F172A">
                            Telkom
                        </text>

                        <text x="69" y="57"
                              font-family="Plus Jakarta Sans, sans-serif"
                              font-weight="600"
                              font-size="22"
                              fill="#475569">
                            University
                        </text>
                    </svg>
                </a>

                <!-- Menu Desktop -->
                <nav class="hidden md:flex items-center gap-2">
                    <a href="{{ route('home') }}"
                       class="px-4 py-2 rounded-xl text-sm font-bold text-crimson hover:bg-crimson-soft">
                        Beranda
                    </a>

                    <a href="{{ route('beasiswa.index') }}"
                       class="px-4 py-2 rounded-xl text-sm font-bold text-slate-600 hover:text-crimson hover:bg-crimson-soft">
                        Daftar Beasiswa
                    </a>
                </nav>

                <!-- Login -->
                <div class="flex items-center gap-3">
                    <a href="{{ route('login') }}"
                       class="px-6 py-2.5 rounded-full bg-gradient-to-r from-crimson-dark via-crimson to-crimson-light text-white text-sm font-extrabold shadow-crimson hover:opacity-95 transition">
                        Login
                    </a>
                </div>

            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="flex-1 pt-20">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-navy text-slate-300 mt-14 border-t border-white/10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">

                <div>
                    <h3 class="text-white font-extrabold text-lg">
                        BEASISWA-KU
                    </h3>
                    <p class="text-sm text-slate-400 mt-3 leading-relaxed">
                        Platform informasi dan pengajuan beasiswa
                        Telkom University Surabaya.
                    </p>
                </div>

                <div>
                    <h3 class="text-white font-bold mb-3">
                        Navigasi
                    </h3>
                    <ul class="space-y-2 text-sm">
                        <li>
                            <a href="{{ route('home') }}" class="hover:text-white">
                                Beranda
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('beasiswa.index') }}" class="hover:text-white">
                                Daftar Beasiswa
                            </a>
                        </li>
                    </ul>
                </div>

                <div>
                    <h3 class="text-white font-bold mb-3">
                        Informasi Kampus
                    </h3>
                    <p class="text-sm text-slate-400">
                        Telkom University Surabaya
                    </p>
                </div>

            </div>

            <div class="border-t border-white/10 mt-8 pt-5 text-center text-xs text-slate-400">
                &copy; {{ date('Y') }} BEASISWA-KU.
                Telkom University Surabaya.
            </div>
        </div>
    </footer>

    <script src="{{ asset('js/app.js') }}"></script>
    @stack('scripts')

</body>
</html>
