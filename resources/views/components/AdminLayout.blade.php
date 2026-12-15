<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'mEPROC ADMIN') | CGSO Cagayan de Oro</title>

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
    $nav = [
        'Main' => [
            ['Dashboard', 'admin.dashboard', 'M3 12l9-9 9 9M5 10v10h5v-6h4v6h5V10'],
        ],
        'Planning' => [
            ['Annual Procurement Plan', 'admin.app.index', 'M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v14a1 1 0 01-1 1H5a1 1 0 01-1-1V6a1 1 0 011-1z'],
            ['PPMP', 'admin.ppmp.index', 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 012-2h2a2 2 0 012 2M9 5a2 2 0 002 2h2a2 2 0 002-2m-6 7h6m-6 4h6'],
        ],
        'Procurement' => [
            ['Purchase Requests', 'admin.pr.index', 'M9 12h6m-6 4h6M7 4h10a2 2 0 012 2v14l-3-2-2 2-2-2-2 2-2-2-3 2V6a2 2 0 012-2z'],
            ['RFQ / Bidding', 'admin.rfq.index', 'M12 8c-1.7 0-3 .9-3 2s1.3 2 3 2 3 .9 3 2-1.3 2-3 2m0-8V6m0 12v-2'],
            ['Purchase Orders', 'admin.po.index', 'M20 7l-8-4-8 4m16 0v10l-8 4-8-4V7m16 0l-8 4m0 10V11M4 7l8 4'],
            ['Suppliers', 'admin.suppliers.index', 'M17 20h5v-2a4 4 0 00-5-3.9M9 20H4v-2a4 4 0 015-3.9m6-6a3 3 0 11-6 0 3 3 0 016 0z'],
        ],
        'Operations' => [
            ['Inventory / Supply', 'admin.inventory.index', 'M4 6h16M4 12h16M4 18h16'],
            ['Property & Assets', 'admin.assets.index', 'M3 21h18M5 21V7l7-4 7 4v14M9 9h1m4 0h1M9 13h1m4 0h1'],
            ['Motorpool', 'admin.motorpool.index', 'M5 17h14M6 17l1-6h10l1 6M7 11l1.5-4h7L17 11M7.5 17v2m9-2v2'],
        ],
        'System' => [
            ['Reports', 'admin.reports.index', 'M9 17v-6m3 6V7m3 10v-4M5 21h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v14a2 2 0 002 2z'],
            ['Users & Roles', 'admin.users.index', 'M16 7a4 4 0 11-8 0 4 4 0 018 0zM4 21a8 8 0 0116 0'],
            ['Settings', 'admin.settings', 'M10.3 3.3l.7 2a7 7 0 012 0l.7-2 2.3.9-.4 2.1a7 7 0 011.4 1.4l2.1-.4.9 2.3-2 .7a7 7 0 010 2l2 .7-.9 2.3-2.1-.4a7 7 0 01-1.4 1.4l.4 2.1-2.3.9-.7-2a7 7 0 01-2 0l-.7 2-2.3-.9.4-2.1a7 7 0 01-1.4-1.4l-2.1.4-.9-2.3 2-.7a7 7 0 010-2l-2-.7.9-2.3 2.1.4a7 7 0 011.4-1.4l-.4-2.1 2.3-.9zM12 15a3 3 0 100-6 3 3 0 000 6z'],
        ],
    ];
@endphp

<div class="drawer lg:drawer-open">
    <input id="admin-drawer" type="checkbox" class="drawer-toggle" />

    {{-- Page column --}}
    <div class="drawer-content flex flex-col min-h-screen">

        {{-- Top bar --}}
        <header class="navbar bg-base-100 border-b border-base-300 sticky top-0 z-20 px-4">
            <div class="flex-none lg:hidden">
                <label for="admin-drawer" class="btn btn-square btn-ghost" aria-label="Open menu">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </label>
            </div>

            <div class="flex-1 px-2">
                <label class="input input-sm input-bordered hidden md:flex items-center gap-2 w-full max-w-sm">
                    <svg class="w-4 h-4 opacity-60" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path stroke-linecap="round" d="M21 21l-4.3-4.3"/></svg>
                    <input type="search" class="grow" placeholder="Search PR no., PO no., supplier…" />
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
                        <li><a>PR-2026-1184 awaiting your approval</a></li>
                        <li><a>Bid opening for ITB-2026-097 is tomorrow</a></li>
                        <li><a>12 items below reorder level</a></li>
                    </ul>
                </div>

                <div class="dropdown dropdown-end">
                    <div tabindex="0" role="button" class="btn btn-ghost gap-2 px-2">
                        <div class="avatar avatar-placeholder">
                            <div class="bg-primary text-primary-content w-8 rounded-full"><span class="text-xs">AD</span></div>
                        </div>
                        <span class="hidden sm:block text-sm font-medium">Administrator</span>
                    </div>
                    <ul tabindex="0" class="dropdown-content menu bg-base-100 rounded-box shadow-lg border border-base-300 w-52 mt-2 z-30">
                        <li><a>My Profile</a></li>
                        <li><a>Change Password</a></li>
                        <li>
                            <form method="POST" action="{{ \Illuminate\Support\Facades\Route::has('logout') ? route('logout') : '#' }}">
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

    {{-- Sidebar --}}
    <div class="drawer-side z-30">
        <label for="admin-drawer" aria-label="close sidebar" class="drawer-overlay"></label>

        <aside class="bg-base-100 border-r border-base-300 w-72 min-h-full flex flex-col">
            <div class="px-5 py-5 border-b border-base-300">
                <div class="flex items-center gap-3">
                    <div class="bg-primary text-primary-content rounded-lg w-10 h-10 grid place-items-center font-bold">CG</div>
                    <div class="leading-tight">
                        <p class="font-bold">mEPROC Admin</p>
                        <p class="text-xs text-base-content/60">CGSO &middot; Cagayan de Oro</p>
                    </div>
                </div>
            </div>

            <nav class="flex-1 overflow-y-auto p-3">
                <ul class="menu w-full gap-0.5">
                    @foreach ($nav as $group => $items)
                        <li class="menu-title mt-3 first:mt-0">{{ $group }}</li>
                        @foreach ($items as [$label, $routeName, $icon])
                            @php
                                $href = \Illuminate\Support\Facades\Route::has($routeName) ? route($routeName) : '#';
                                $active = request()->routeIs($routeName);
                            @endphp
                            <li>
                                <a href="{{ $href }}" @class(['menu-active' => $active])>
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