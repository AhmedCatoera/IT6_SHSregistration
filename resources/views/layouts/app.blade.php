<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@isset($title){{ $title }} — @endisset{{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 font-sans antialiased text-slate-900">
@auth
    <div class="min-h-screen" x-data="{ sidebarOpen: false }" @keydown.window.escape="sidebarOpen = false">
        {{-- Mobile sidebar overlay --}}
        <div x-show="sidebarOpen"
             x-transition.opacity
             class="fixed inset-0 z-40 bg-slate-900/50 lg:hidden"
             style="display: none;"
             x-cloak
             @click="sidebarOpen = false"></div>

        <div class="flex min-h-screen">
            <div class="fixed inset-y-0 left-0 z-50 w-64 transform transition-transform lg:static lg:translate-x-0"
                 :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'">
                @include('layouts.portal')
            </div>

            <div class="flex min-w-0 flex-1 flex-col">
                @include('layouts.partials.topbar')
                <main class="flex-1 px-4 py-6 sm:px-6 lg:px-8">
                    @include('layouts.partials.flash')
                    @yield('content')
                </main>
            </div>
        </div>
    </div>
@else
    <header class="border-b border-slate-200/80 bg-white/90 backdrop-blur">
        <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-4 py-3 sm:px-6 lg:px-8">
            <a href="{{ url('/') }}" class="text-lg font-bold tracking-tight text-brand-700">{{ config('app.name') }}</a>
            <div class="flex items-center gap-3 text-sm font-medium">
                <a href="{{ route('login') }}" class="text-slate-600 hover:text-brand-600">{{ __('Sign in') }}</a>
                <a href="{{ route('register') }}" class="rounded-lg bg-brand-600 px-4 py-2 text-white shadow-sm hover:bg-brand-700">{{ __('Register') }}</a>
            </div>
        </div>
    </header>
    <main class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
        @include('layouts.partials.flash')
        @yield('content')
    </main>
@endauth
@stack('scripts')
</body>
</html>
