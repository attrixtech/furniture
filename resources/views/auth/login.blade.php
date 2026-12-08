<!DOCTYPE html>
<html lang="en" class="h-full bg-slate-100">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - {{ config('branding.name') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>body { font-family: 'Inter', sans-serif; font-size: 13px; }</style>
</head>
<body class="h-full flex items-center justify-center p-4">
    <div class="w-full max-w-md bg-white rounded-lg shadow-sm border border-slate-200 p-6 sm:p-8" x-data="{ email: '', password: '' }">
        <div class="text-center mb-6">
            @if(config('branding.logo'))
                <img src="{{ asset(config('branding.logo')) }}" alt="{{ config('branding.name') }}" class="w-12 h-12 rounded object-contain mx-auto mb-3 shadow-xs">
            @else
                <div class="inline-flex items-center justify-center w-12 h-12 rounded bg-amber-500 text-slate-950 font-black text-xl mb-3 shadow-xs">
                    {{ strtoupper(substr(config('branding.name'), 0, 1)) }}
                </div>
            @endif
            <h2 class="text-lg font-bold text-slate-900">{{ config('branding.name') }}</h2>
            <p class="text-xs text-slate-500 mt-1">{{ config('branding.tagline') }}</p>
        </div>

        @if($errors->any())
            <div class="mb-4 p-3 bg-rose-50 border border-rose-200 text-rose-700 text-xs rounded">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}" class="space-y-4">
            @csrf
            <div>
                <label for="email" class="block text-xs font-medium text-slate-700 mb-1">Email Address</label>
                <input type="email" id="email" name="email" x-model="email" required autofocus
                       class="w-full px-3 py-2 border border-slate-300 rounded text-xs focus:ring-1 focus:ring-amber-500 focus:border-amber-500 outline-none"
                       placeholder="{{ \App\Support\CountryProfile::demoEmail('admin') }}">
            </div>

            <div>
                <div class="flex items-center justify-between mb-1">
                    <label for="password" class="block text-xs font-medium text-slate-700">Password</label>
                </div>
                <input type="password" id="password" name="password" x-model="password" required
                       class="w-full px-3 py-2 border border-slate-300 rounded text-xs focus:ring-1 focus:ring-amber-500 focus:border-amber-500 outline-none"
                       placeholder="••••••••">
            </div>

            <div class="flex items-center justify-between">
                <label class="flex items-center gap-2 text-xs text-slate-600 cursor-pointer">
                    <input type="checkbox" name="remember" class="rounded border-slate-300 text-amber-600 focus:ring-amber-500">
                    <span>Remember me</span>
                </label>
            </div>

            <button type="submit" 
                    class="w-full py-2 px-4 bg-slate-900 hover:bg-slate-800 text-white rounded font-medium text-xs shadow-sm transition">
                Sign In to Dashboard
            </button>
        </form>

        <!-- Quick Demo Credentials Selector -->
        <div class="mt-6 pt-5 border-t border-slate-200">
            <div class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider mb-2 text-center">Quick Demo Accounts</div>
            <div class="grid grid-cols-2 gap-2">
                <button type="button" 
                        onclick="document.getElementById('email').value = '{{ \App\Support\CountryProfile::demoEmail('admin') }}'; document.getElementById('password').value = 'password';"
                        class="px-2.5 py-1.5 bg-slate-100 hover:bg-slate-200 border border-slate-200 rounded text-xs text-slate-700 text-center font-medium">
                    ⚡ Admin Demo
                </button>
                <button type="button" 
                        onclick="document.getElementById('email').value = '{{ \App\Support\CountryProfile::demoEmail('staff') }}'; document.getElementById('password').value = 'password';"
                        class="px-2.5 py-1.5 bg-slate-100 hover:bg-slate-200 border border-slate-200 rounded text-xs text-slate-700 text-center font-medium">
                    ⚡ Staff Demo
                </button>
            </div>
            <p class="text-[11px] text-slate-400 text-center mt-2">Password: <code class="text-slate-600">password</code></p>
        </div>

        @php
            $footerCopyright = config('branding.footer.copyright') ?: ('© ' . date('Y') . ' ' . config('branding.name'));
            $showCredits = config('branding.footer.show_credits');
            $creditText = trim((string) config('branding.footer.credit_text'));
            $creditUrl = trim((string) config('branding.footer.credit_url'));
            $secondaryCreditText = trim((string) config('branding.footer.secondary_credit_text'));
            $secondaryCreditUrl = trim((string) config('branding.footer.secondary_credit_url'));
        @endphp
        <div class="mt-5 pt-4 border-t border-slate-100 text-center text-[11px] text-slate-400 space-y-1">
            <div>{{ $footerCopyright }}</div>
            @if($showCredits && ($creditText !== '' || $secondaryCreditText !== ''))
                <div>
                    @if($creditText !== '')
                        @if($creditUrl !== '')
                            <a href="{{ $creditUrl }}" target="_blank" rel="noopener noreferrer" class="text-slate-600 hover:text-amber-600 font-medium underline underline-offset-2">{{ $creditText }}</a>
                        @else
                            <span class="text-slate-600 font-medium">{{ $creditText }}</span>
                        @endif
                    @endif
                    @if($creditText !== '' && $secondaryCreditText !== '')
                        &bull;
                    @endif
                    @if($secondaryCreditText !== '')
                        @if($secondaryCreditUrl !== '')
                            <a href="{{ $secondaryCreditUrl }}" target="_blank" rel="noopener noreferrer" class="text-slate-600 hover:text-amber-600 font-medium underline underline-offset-2">{{ $secondaryCreditText }}</a>
                        @else
                            <span class="text-slate-600 font-medium">{{ $secondaryCreditText }}</span>
                        @endif
                    @endif
                </div>
            @endif
        </div>
    </div>
    @livewireScripts
</body>
</html>
