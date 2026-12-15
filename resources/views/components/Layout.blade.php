<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'mEPROC')</title>
    <link ref="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/daisyui@5" rel="stylesheet" type="text/css" />
    <link href="https://cdn.jsdelivr.net/npm/daisyui@5/theme.css" rel="stylesheet" type="text/css" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col bg-base-200 font-sans">

    <header class="sticky top-0 z-40 border-b border-slate-200 bg-white/90 backdrop-blur">
        <div class="mx-auto flex max-w-6xl items-center justify-between px-4 py-3">
            <a href="/" class="flex items-center gap-3">
                <img src="{{ asset('storage/images/cgsologo.png') }}" alt="CGSO Connect Logo" class="h-8 sm:h-10 w-auto object-contain">                
                <span class="leading-tight">
                    <span class="block text-sm font-bold text-slate-900">mEPS</span>
                    <span class="block text-xs text-slate-500">Modernized Electronic Procurement System</span>
                </span>
            </a>

            <nav class="hidden items-center gap-6 text-sm font-medium text-slate-600 md:flex">
                <a href="/#how-it-works" class="hover:text-blue-800">How It Works</a>
                <a href="/#opportunities" class="hover:text-blue-800">Opportunities</a>
                <a href="/#suppliers" class="hover:text-blue-800">For Suppliers</a>
                <a href="/#contact" class="hover:text-blue-800">Contact</a>
            </nav>

            <div class="hidden lg:flex items-center gap-2">
                <a href="/login" class="rounded-lg px-3 py-2 text-sm font-semibold text-blue-800 hover:bg-blue-50">Log in</a>
                <a href="/register" class="rounded-lg bg-blue-800 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blue-900">Register</a>
            </div>

            <!-- Mobile Dropdown -->
            <div class="dropdown dropdown-end lg:hidden">
                <label tabindex="0" role="button" 
                    class="btn btn-ghost btn-square"
                    aria-label="Open navigation menu">

                    <svg xmlns="http://www.w3.org/2000/svg"
                        class="h-6 w-6"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </label>

                <ul tabindex="0"
                    class="menu menu-sm dropdown-content bg-base-100 rounded-box z-50 mt-3 w-56 p-3 shadow-lg gap-1">

                    <li><a href="/login" class="rounded-lg px-3 py-2 text-sm font-semibold text-blue-800 hover:bg-blue-50">Log in</a></li>
                    <li><a href="/register" class="rounded-lg bg-blue-800 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blue-900">Register</a></li>


                </ul>
            </div>            

            
        </div>
    </header>

    <main class="flex-1 container mx-auto px-4 py-8">
        @yield('content')
    </main>

    <footer class="footer footer-center bg-base-300 text-base-content p-6">
        <aside>
            <img
                src="{{ asset('storage/images/cgsologo.png') }}"
                alt="CGSO Logo"
                class="h-12 w-auto object-contain">

            <p class="font-bold">
                CGSO Connect
            </p>

            <p class="text-sm">
                City General Services Office
                <br>
                Cagayan de Oro City
            </p>

            <p class="text-xs opacity-60">
                © {{ date('Y') }} CGSO Connect. All rights reserved.
            </p>
        </aside>
    </footer>

    
</body>
</html>