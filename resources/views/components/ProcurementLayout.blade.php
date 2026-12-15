<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'mEPROC') | Procurement | CGSO Cagayan de Oro</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/daisyui@5" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/daisyui@5/theme.css" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body { font-family: 'Instrument Sans', ui-sans-serif, system-ui, sans-serif; }
    </style>
</head>

<body class="bg-base-200">

@php
    use Illuminate\Support\Facades\Route;

    // [label, route name, svg path]
    $nav = [
        'Main' => [
            ['Dashboard', 'procurement.dashboard', 'M3 12l9-9 9 9M5 10v10h5v-6h4v6h5V10'],
        ],
        'Requests' => [
            ['Incoming PRs', 'procurement.pr.index', 'M9 12h6m-6 4h6M7 4h10a2 2 0 012 2v14l-3-2-2 2-2-2-2 2-2-2-3 2V6a2 2 0 012-2z'],
            ['PPMP / APP Review', 'procurement.ppmp.index', 'M9 17v-6m3 6V7m3 10v-4M5 21h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v14a2 2 0 002 2z'],
        ],
        'Sourcing' => [
            ['RFQ / Canvass', 'procurement.rfq.index', 'M12 8c-1.7 0-3 .9-3 2s1.3 2 3 2 3 .9 3 2-1.3 2-3 2m0-8V6m0 12v-2'],
            ['Public Bidding', 'procurement.bidding.index', 'M3 21h18M5 21V7l7-4 7 4v14M9 9h1m4 0h1M9 13h1m4 0h1'],
            ['Abstract of Quotations', 'procurement.aoq.index', 'M4 6h16M4 12h16M4 18h10'],
            ['Awards / NOA', 'procurement.awards.index', 'M12 15l-3 6 3-1.5 3 1.5-3-6zm0 0a6 6 0 100-12 6 6 0 000 12z'],
        ],
        'Contracts' => [
            ['Purchase Orders', 'procurement.po.index', 'M20 7l-8-4-8 4m16 0v10l-8 4-8-4V7m16 0l-8 4m0 10V11M4 7l8 4'],
            ['Suppliers', 'procurement.suppliers.index', 'M17 20h5v-2a4 4 0 00-5-3.9M9 20H4v-2a4 4 0 015-3.9m6-6a3 3 0 11-6 0 3 3 0 016 0z'],
            ['Reports', 'procurement.reports.index', 'M7 4h10a2 2 0 012 2v14H5V6a2 2 0 012-2zm2 5h6m-6 4h6'],
        ],
    ];
@endphp

<div class="drawer lg:drawer-open">
    <input id="proc-drawer" type="checkbox" class="drawer-toggle" />

    <div class="drawer-content flex flex-col min-h-screen">

        <header class="navbar bg-base-100 border-b border-base-300 sticky top-0 z-20 px-4">
            <div class="flex-none lg:hidden">
                <label for="proc-drawer" class="btn btn-square btn-ghost" aria-label="Open menu">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </label>
            </div>

            <div class="flex-1 px-2">
                <label class="input input-sm input-bordered hidden md:flex items-center gap-2 w-full max-w-sm">
                    <svg class="w-4 h-4 opacity-60" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path stroke-linecap="round" d="M21 21l-4.3-4.3"/></svg>
                    <input type="search" class="grow" placeholder="Search PR, RFQ, PO, supplier…" />
                </label>
            </div>

            <div class="flex-none flex items-center gap-1">
                <label class="swap swap-rotate btn btn-ghost btn-circle" aria-label="Toggle theme">
                    <input type="checkbox" class="theme-controller" value="dark" />
                    <svg class="swap-off w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="4"/><path stroke-linecap="round" d="M12 2v2m0 16v2M4.9 4.9l1.4 1.4m11.4 11.4l1.4 1.4M2 12h2m16 0h2M4.9 19.1l1.4-1.4m11.4-11.4l1.4-1.4"/></svg>
                    <svg class="swap-on w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 12.8A9 9 0 1111.2 3a7 7 0 009.8 9.8z"/></svg>
                </label>

                <div class="dropdown dropdown-end">
                    <button tabindex="0" class="btn btn-ghost btn-circle indicator" aria-label="Notifications">
                        <span class="indicator-item badge badge-error badge-xs"></span>
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.4-1.4A2 2 0 0118 14.2V11a6 6 0 10-12 0v3.2a2 2 0 01-.6 1.4L4 17h5m6 0a3 3 0 11-6 0"/></svg>
                    </button>
                    <ul tabindex="0" class="dropdown-content menu bg-base-100 rounded-box shadow-lg border border-base-300 w-72 mt-2 z-30">
                        <li class="menu-title">Notifications</li>
                        <li><a>5 new PRs submitted today</a></li>
                        <li><a>Bid opening ITB-2026-097 is tomorrow</a></li>
                        <li><a>RFQ-2026-311 closes in 2 days</a></li>
                    </ul>
                </div>

                <div class="dropdown dropdown-end">
                    <div tabindex="0" role="button" class="btn btn-ghost gap-2 px-2">
                        <div class="avatar avatar-placeholder">
                            <div class="bg-accent text-accent-content w-8 rounded-full">
                                <span class="text-xs">{{ strtoupper(substr(auth()->user()->name ?? 'PO', 0, 2)) }}</span>
                            </div>
                        </div>
                        <div class="hidden sm:block text-left leading-tight">
                            <p class="text-sm font-medium">{{ auth()->user()->name ?? 'Procurement Officer' }}</p>
                            <p class="text-[11px] text-base-content/60">Procurement Officer</p>
                        </div>
                    </div>
                    <ul tabindex="0" class="dropdown-content menu bg-base-100 rounded-box shadow-lg border border-base-300 w-52 mt-2 z-30">
                        <li><a>My Profile</a></li>
                        <li><a>Change Password</a></li>
                        <li>
                            <form method="POST" action="{{ Route::has('logout') ? route('logout') : '#' }}">
                                @csrf
                                <button type="submit" class="w-full text-left">Sign out</button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </header>

        <main class="flex-1 p-4 md:p-6 lg:p-8">
            @yield('content')
        </main>

        <footer class="footer footer-center p-4 text-xs text-base-content/60 border-t border-base-300 bg-base-100">
            <p>&copy; {{ date('Y') }} City General Services Office &middot; Cagayan de Oro City &middot; mEPROC</p>
        </footer>
    </div>

    <div class="drawer-side z-30">
        <label for="proc-drawer" aria-label="close sidebar" class="drawer-overlay"></label>

        <aside class="bg-base-100 border-r border-base-300 w-72 min-h-full flex flex-col">
            <div class="px-5 py-5 border-b border-base-300">
                <div class="flex items-center gap-3">
                    <div class="bg-accent text-accent-content rounded-lg w-10 h-10 grid place-items-center font-bold">CG</div>
                    <div class="leading-tight">
                        <p class="font-bold">mEPROC</p>
                        <p class="text-xs text-base-content/60">Procurement Office</p>
                    </div>
                </div>
            </div>

            <nav class="flex-1 overflow-y-auto p-3">
                <ul class="menu w-full gap-0.5">
                    @foreach ($nav as $group => $items)
                        <li class="menu-title mt-3 first:mt-0">{{ $group }}</li>
                        @foreach ($items as [$label, $routeName, $icon])
                            <li>
                                <a href="{{ Route::has($routeName) ? route($routeName) : '#' }}" @class(['menu-active' => request()->routeIs($routeName)])>
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $icon }}"/></svg>
                                    {{ $label }}
                                </a>
                            </li>
                        @endforeach
                    @endforeach
                </ul>
            </nav>

            <div class="p-4 border-t border-base-300 text-xs text-base-content/60">
                Fiscal Year {{ date('Y') }}
            </div>
        </aside>
    </div>
</div>

</body>
</html>
