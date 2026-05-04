@extends('layouts.guest')

@section('content')
    <div class="flex min-h-screen flex-col lg:flex-row">
        <div class="relative flex flex-1 flex-col justify-center bg-gradient-to-br from-brand-900 via-brand-800 to-slate-900 px-8 py-12 text-white lg:px-16">
            <div class="absolute inset-0 opacity-25" style="background-image: radial-gradient(circle at 30% 30%, rgba(255,255,255,0.15), transparent 45%);"></div>
            <div class="relative max-w-md">
                <p class="text-sm font-semibold uppercase tracking-widest text-brand-200">SHS-SRS</p>
                <h1 class="mt-2 text-3xl font-extrabold tracking-tight sm:text-4xl">Welcome back</h1>
                <p class="mt-4 text-brand-100/90">Students, registrars, and administrators share one secure sign-in. Use the account issued to you by the school.</p>
            </div>
        </div>
        <div class="flex flex-1 items-center justify-center bg-slate-50 px-4 py-12 sm:px-8">
            <div class="w-full max-w-md rounded-2xl border border-slate-200/80 bg-white p-8 shadow-card">
                <h2 class="text-center text-xl font-bold text-slate-900">Sign in</h2>
                <p class="mt-1 text-center text-sm text-slate-600">Enter your username and password</p>

                <form method="POST" action="{{ route('login') }}" class="mt-8 space-y-5">
                    @csrf
                    <div>
                        <label class="block text-sm font-medium text-slate-700" for="username">Username</label>
                        <input id="username" name="username" value="{{ old('username') }}" required autofocus autocomplete="username"
                               class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-brand-500 focus:ring-brand-500 sm:text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700" for="password">Password</label>
                        <input id="password" type="password" name="password" required autocomplete="current-password"
                               class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-brand-500 focus:ring-brand-500 sm:text-sm">
                    </div>
                    <x-button type="submit" variant="primary" class="w-full" size="lg">{{ __('Sign in') }}</x-button>
                </form>

                <p class="mt-8 text-center text-sm text-slate-600">
                    New student applicant?
                    <a href="{{ route('register') }}" class="font-semibold text-brand-600 hover:text-brand-800">Start registration</a>
                </p>
            </div>
        </div>
    </div>
@endsection
