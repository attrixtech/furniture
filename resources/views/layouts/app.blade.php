<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-slate-50">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? config('branding.name') }}</title>
    
    <!-- Fonts & Icons -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <!-- Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
    <style>
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            font-size: 13px;
        }
        @media print {
            .no-print { display: none !important; }
            .print-only { display: block !important; }
            body { background: #fff !important; }
        }
    </style>
</head>
<body class="h-full antialiased text-slate-800">
    <div x-data="{ sidebarOpen: false }" class="min-h-full flex flex-col md:flex-row">
        <!-- Mobile Sidebar Backdrop -->
        <div x-show="sidebarOpen" 
             x-cloak
             @click="sidebarOpen = false" 
             class="fixed inset-0 z-40 bg-slate-900/50 md:hidden transition-opacity"></div>

        <!-- Sidebar -->
        <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full md:translate-x-0'"
               class="fixed md:sticky top-0 z-50 h-screen w-64 bg-slate-900 text-slate-300 flex flex-col transition-transform duration-200 ease-in-out border-r border-slate-800 flex-shrink-0 no-print">
            
            <!-- Brand / Logo -->
            <div class="h-14 px-4 flex items-center justify-between border-b border-slate-800 bg-slate-950">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-2 font-semibold text-white tracking-tight">
                    @if(config('branding.logo'))
                        <img src="{{ asset(config('branding.logo')) }}" alt="{{ config('branding.name') }}" class="w-7 h-7 rounded object-contain bg-white p-0.5 shadow-sm">
                    @else
                        <span class="w-7 h-7 rounded bg-amber-500 text-slate-950 font-black text-sm flex items-center justify-center shadow-sm">{{ strtoupper(substr(config('branding.name'), 0, 1)) }}</span>
                    @endif
                    <div class="leading-tight">
                        <div class="text-xs font-bold text-slate-100 tracking-wide truncate max-w-[150px]">{{ config('branding.name') }}</div>
                        <div class="text-[10px] text-amber-400 font-medium truncate max-w-[150px]">{{ \App\Models\Setting::get('shop_name', config('branding.name')) }}</div>
                    </div>
                </a>
                <button @click="sidebarOpen = false" class="md:hidden text-slate-400 hover:text-white">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <!-- Quick Action POS -->
            <div class="p-3 border-b border-slate-800 bg-slate-900/50">
                <a href="{{ route('sales.pos') }}" class="w-full flex items-center justify-center gap-2 px-3 py-2 bg-amber-500 hover:bg-amber-400 text-slate-950 rounded font-semibold text-xs shadow-sm transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    <span>Point of Sale (POS)</span>
                </a>
            </div>

            <!-- Navigation Links (Section 19: 18 items) -->
            <nav class="flex-1 overflow-y-auto px-2 py-3 space-y-0.5 text-xs">
                @php
                    $navItems = [
                        ['route' => 'dashboard', 'label' => 'Dashboard', 'icon' => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6'],
                        ['route' => 'products.index', 'label' => 'Products', 'icon' => 'M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4'],
                        ['route' => 'categories.index', 'label' => 'Categories', 'icon' => 'M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z'],
                        ['route' => 'inventory.index', 'label' => 'Inventory', 'icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01'],
                        ['route' => 'customers.index', 'label' => 'Customers', 'icon' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z'],
                        ['route' => 'suppliers.index', 'label' => 'Suppliers', 'icon' => 'M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4'],
                        ['route' => 'purchases.index', 'label' => 'Purchases', 'icon' => 'M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z'],
                        ['route' => 'sales.index', 'label' => 'Sales & Invoices', 'icon' => 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z'],
                        ['route' => 'quotations.index', 'label' => 'Quotations', 'icon' => 'M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z'],
                        ['route' => 'orders.index', 'label' => 'Customer Orders', 'icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2'],
                        ['route' => 'custom-orders.index', 'label' => 'Custom Orders', 'icon' => 'M11 4a2 2 0 114 0v1a1 1 0 001 1h3a1 1 0 011 1v3a1 1 0 01-1 1h-1a2 2 0 100 4h1a1 1 0 011 1v3a1 1 0 01-1 1h-3a1 1 0 01-1-1v-1a2 2 0 10-4 0v1a1 1 0 01-1 1H7a1 1 0 01-1-1v-3a1 1 0 00-1-1H4a2 2 0 110-4h1a1 1 0 001-1V7a1 1 0 011-1h3a1 1 0 001-1V4z'],
                        ['route' => 'deliveries.index', 'label' => 'Deliveries', 'icon' => 'M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0'],
                        ['route' => 'installations.index', 'label' => 'Installations', 'icon' => 'M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z M15 12a3 3 0 11-6 0 3 3 0 016 0z'],
                        ['route' => 'payments.index', 'label' => 'Payments', 'icon' => 'M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z'],
                        ['route' => 'expenses.index', 'label' => 'Expenses', 'icon' => 'M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z'],
                        ['route' => 'reports.index', 'label' => 'Reports', 'icon' => 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z'],
                        ['route' => 'users.index', 'label' => 'Users', 'icon' => 'M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z'],
                        ['route' => 'settings.index', 'label' => 'Settings', 'icon' => 'M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z'],
                    ];
                @endphp

                @foreach($navItems as $item)
                    @php
                        $isActive = request()->routeIs($item['route'].'*');
                    @endphp
                    <a href="{{ route($item['route']) }}" 
                       class="flex items-center gap-2.5 px-3 py-1.5 rounded text-xs font-medium transition {{ $isActive ? 'bg-amber-500/10 text-amber-400 font-semibold' : 'text-slate-400 hover:text-slate-200 hover:bg-slate-800/60' }}">
                        <svg class="w-4 h-4 flex-shrink-0 {{ $isActive ? 'text-amber-400' : 'text-slate-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="{{ $item['icon'] }}"/>
                        </svg>
                        <span>{{ $item['label'] }}</span>
                    </a>
                @endforeach
            </nav>

            <!-- User Footer in Sidebar -->
            <div class="p-3 border-t border-slate-800 bg-slate-950 flex items-center justify-between text-xs">
                <div class="flex items-center gap-2 truncate">
                    <div class="w-7 h-7 rounded-full bg-slate-700 text-amber-300 font-semibold flex items-center justify-center text-xs flex-shrink-0">
                        {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}
                    </div>
                    <div class="truncate">
                        <div class="text-white font-medium truncate">{{ auth()->user()->name ?? 'User' }}</div>
                        <div class="text-[10px] text-slate-400 uppercase tracking-wider">{{ auth()->user()->role ?? 'Staff' }}</div>
                    </div>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" title="Logout" class="text-slate-400 hover:text-rose-400 p-1">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content Area -->
        <div class="flex-1 flex flex-col min-w-0 bg-slate-50">
            <!-- Top Header -->
            <header class="h-14 bg-white border-b border-slate-200 flex items-center justify-between px-4 sm:px-6 sticky top-0 z-30 shadow-xs no-print">
                <div class="flex items-center gap-3">
                    <button @click="sidebarOpen = true" class="md:hidden text-slate-500 hover:text-slate-700 p-1">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    </button>
                    <h1 class="text-sm font-semibold text-slate-800 tracking-tight">{{ $pageHeader ?? config('branding.name') }}</h1>
                </div>

                <div class="flex items-center gap-3">
                    <!-- Low Stock Alert Badge -->
                    @php
                        $lowStockCount = \App\Models\Product::where('status', 'active')->whereColumn('stock', '<=', 'alert_quantity')->count();
                    @endphp
                    @if($lowStockCount > 0)
                        <a href="{{ route('inventory.index', ['filter' => 'low_stock']) }}" 
                           class="flex items-center gap-1.5 px-2.5 py-1 bg-amber-50 border border-amber-200 text-amber-800 rounded text-xs font-medium hover:bg-amber-100 transition"
                           title="{{ $lowStockCount }} items low in stock">
                            <span class="w-2 h-2 rounded-full bg-amber-500 animate-pulse"></span>
                            <span>{{ $lowStockCount }} Low Stock</span>
                        </a>
                    @endif

                    <!-- Currency indicator -->
                    <span class="hidden sm:inline-flex items-center px-2 py-0.5 rounded bg-slate-100 text-slate-600 text-xs font-mono font-medium border border-slate-200">
                        {{ \App\Models\Setting::get('currency_symbol', \App\Support\CountryProfile::currencySymbol()) }} {{ \App\Models\Setting::get('currency_code', \App\Support\CountryProfile::currencyCode()) }}
                    </span>

                    <!-- Quick POS Button -->
                    <a href="{{ route('sales.pos') }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded text-xs font-medium shadow-xs transition">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        <span>POS Bill</span>
                    </a>

                    <!-- User Menu Dropdown -->
                    <div x-data="{ userMenu: false }" class="relative">
                        <button @click="userMenu = !userMenu" class="flex items-center gap-2 text-xs font-medium text-slate-700 hover:text-slate-900 focus:outline-none">
                            <span class="w-7 h-7 rounded-full bg-slate-200 text-slate-700 font-semibold flex items-center justify-center text-xs border border-slate-300">
                                {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}
                            </span>
                            <span class="hidden sm:inline">{{ auth()->user()->name ?? 'User' }}</span>
                            <svg class="w-3 h-3 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </button>
                        <div x-show="userMenu" 
                             @click.away="userMenu = false" 
                             x-cloak
                             class="absolute right-0 mt-2 w-48 bg-white rounded border border-slate-200 shadow-lg py-1 z-50 text-xs">
                            <div class="px-3 py-2 border-b border-slate-100 text-slate-500">
                                <div class="font-medium text-slate-800">{{ auth()->user()->name }}</div>
                                <div class="text-[11px] truncate">{{ auth()->user()->email }}</div>
                            </div>
                            <a href="{{ route('settings.profile') }}" class="block px-3 py-1.5 text-slate-700 hover:bg-slate-100">My Profile</a>
                            <a href="{{ route('settings.index') }}" class="block px-3 py-1.5 text-slate-700 hover:bg-slate-100">Business Settings</a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="w-full text-left px-3 py-1.5 text-rose-600 hover:bg-rose-50 border-t border-slate-100">
                                    Sign Out
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Flash Notifications -->
            <div class="px-4 sm:px-6 pt-3 no-print">
                @if(session('success'))
                    <div class="mb-3 px-3 py-2 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded text-xs flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-emerald-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            <span>{{ session('success') }}</span>
                        </div>
                        <button type="button" @click="$el.parentElement.remove()" class="text-emerald-600 hover:text-emerald-900">&times;</button>
                    </div>
                @endif
                @if(session('error'))
                    <div class="mb-3 px-3 py-2 bg-rose-50 border border-rose-200 text-rose-800 rounded text-xs flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-rose-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <span>{{ session('error') }}</span>
                        </div>
                        <button type="button" @click="$el.parentElement.remove()" class="text-rose-600 hover:text-rose-900">&times;</button>
                    </div>
                @endif
                @if($errors->any())
                    <div class="mb-3 px-3 py-2 bg-rose-50 border border-rose-200 text-rose-800 rounded text-xs">
                        <div class="font-semibold mb-1">Please fix the following errors:</div>
                        <ul class="list-disc list-inside space-y-0.5 text-rose-700">
                            @foreach($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>

            <!-- Page Body -->
            <main class="flex-1 p-4 sm:p-6">
                {{ $slot ?? '' }}
                @yield('content')
            </main>

            <!-- Minimal Footer -->
            @php
                $footerCopyright = config('branding.footer.copyright') ?: ('© ' . date('Y') . ' ' . config('branding.name'));
                $showCredits = config('branding.footer.show_credits');
                $creditText = trim((string) config('branding.footer.credit_text'));
                $creditUrl = trim((string) config('branding.footer.credit_url'));
                $secondaryCreditText = trim((string) config('branding.footer.secondary_credit_text'));
                $secondaryCreditUrl = trim((string) config('branding.footer.secondary_credit_url'));
            @endphp
            <footer class="min-h-10 py-2 border-t border-slate-200 bg-white px-6 flex flex-wrap items-center justify-between gap-2 text-[11px] text-slate-500 no-print">
                <div>{{ $footerCopyright }}</div>
                @if($showCredits && ($creditText !== '' || $secondaryCreditText !== ''))
                    <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
                        @if($creditText !== '')
                            <span>
                                @if($creditUrl !== '')
                                    <a href="{{ $creditUrl }}" target="_blank" rel="noopener noreferrer" class="font-medium text-slate-700 hover:text-amber-600 underline underline-offset-2">{{ $creditText }}</a>
                                @else
                                    <span class="font-medium text-slate-700">{{ $creditText }}</span>
                                @endif
                            </span>
                        @endif
                        @if($creditText !== '' && $secondaryCreditText !== '')
                            <span>&bull;</span>
                        @endif
                        @if($secondaryCreditText !== '')
                            <span>
                                @if($secondaryCreditUrl !== '')
                                    <a href="{{ $secondaryCreditUrl }}" target="_blank" rel="noopener noreferrer" class="font-medium text-slate-700 hover:text-amber-600 underline underline-offset-2">{{ $secondaryCreditText }}</a>
                                @else
                                    <span class="font-medium text-slate-700">{{ $secondaryCreditText }}</span>
                                @endif
                            </span>
                        @endif
                    </div>
                @endif
            </footer>
        </div>
    </div>

    @livewireScripts
</body>
</html>
