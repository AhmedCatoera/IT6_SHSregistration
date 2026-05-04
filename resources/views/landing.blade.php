@extends('layouts.app')

@section('content')
    <div class="overflow-hidden rounded-3xl bg-gradient-to-br from-brand-900 via-brand-800 to-slate-900 text-white shadow-2xl">
        <div class="relative px-6 py-16 sm:px-10 sm:py-24 lg:px-16 lg:py-28">
            <div class="absolute inset-0 opacity-30" style="background-image: radial-gradient(circle at 20% 20%, rgba(255,255,255,0.12), transparent 40%), radial-gradient(circle at 80% 0%, rgba(56,189,248,0.2), transparent 35%);"></div>
            <div class="relative mx-auto max-w-4xl text-center">
                <p class="text-sm font-semibold uppercase tracking-widest text-brand-200">Senior High School</p>
                <h1 class="mt-3 text-4xl font-extrabold tracking-tight sm:text-5xl lg:text-6xl">Student Registration System</h1>
                <p class="mx-auto mt-6 max-w-2xl text-lg text-brand-100/90">
                    Apply online, submit requirements, and track enrollment from registration through registrar validation and year-on-year progression — all in one secure portal.
                </p>
                <div class="mt-10 flex flex-wrap items-center justify-center gap-4">
                    <a href="{{ route('register') }}" class="inline-flex items-center justify-center rounded-xl bg-white px-8 py-3.5 text-base font-semibold text-brand-800 shadow-lg transition hover:bg-brand-50">
                        Start registration
                    </a>
                    <a href="{{ route('login') }}" class="inline-flex items-center justify-center rounded-xl border-2 border-white/40 bg-white/5 px-8 py-3.5 text-base font-semibold text-white backdrop-blur transition hover:bg-white/10">
                        Sign in
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-12 grid gap-6 md:grid-cols-3">
        <x-card class="p-6">
            <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-brand-100 text-brand-700">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            </div>
            <h2 class="mt-4 text-lg font-bold text-slate-900">Register online</h2>
            <p class="mt-2 text-sm text-slate-600">Complete the guided 5-step wizard: personal, academic, guardians, documents, and your account.</p>
        </x-card>
        <x-card class="p-6">
            <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-emerald-100 text-emerald-700">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <h2 class="mt-4 text-lg font-bold text-slate-900">Track status</h2>
            <p class="mt-2 text-sm text-slate-600">See registration status, document feedback, and resubmit requirements when the registrar requests revisions.</p>
        </x-card>
        <x-card class="p-6">
            <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-sky-100 text-sky-700">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
            </div>
            <h2 class="mt-4 text-lg font-bold text-slate-900">Staff validation</h2>
            <p class="mt-2 text-sm text-slate-600">Registrars review each document, approve or request changes, and confirm progression to the next school year.</p>
        </x-card>
    </div>

    <div class="mt-16">
        <h2 class="text-center text-2xl font-bold text-slate-900">How it works</h2>
        <ol class="mx-auto mt-10 grid max-w-4xl gap-8 sm:grid-cols-2 lg:grid-cols-4">
            @foreach (['Complete the wizard', 'Registrar reviews', 'Fix documents if needed', 'Progress to next SY'] as $i => $label)
                <li class="relative flex flex-col items-center text-center">
                    <span class="flex h-12 w-12 items-center justify-center rounded-full bg-brand-600 text-lg font-bold text-white shadow-md">{{ $i + 1 }}</span>
                    <p class="mt-3 text-sm font-semibold text-slate-800">{{ $label }}</p>
                </li>
            @endforeach
        </ol>
    </div>

    <footer class="mt-20 border-t border-slate-200 pt-8 text-center text-sm text-slate-500">
        <p>{{ config('app.name') }} — In-app notifications only. No email/SMS.</p>
    </footer>
@endsection
