@extends('layouts.guest')

@section('content')
    <div class="flex min-h-screen items-center justify-center bg-gradient-to-b from-slate-50 to-brand-50/40 px-4 py-12">
        <div class="w-full max-w-lg rounded-2xl border border-slate-200/80 bg-white p-10 text-center shadow-card">
            <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-emerald-100 text-emerald-700">
                <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            </div>
            <h1 class="mt-6 text-2xl font-bold text-slate-900">Registration submitted</h1>
            <p class="mt-3 text-slate-600">{{ session('status') ?? 'Your application has been received. You can sign in with the account you created to track status and documents.' }}</p>
            <div class="mt-8 flex flex-col gap-3 sm:flex-row sm:justify-center">
                <x-button href="{{ route('login') }}" variant="primary" size="lg">{{ __('Go to sign in') }}</x-button>
                <x-button href="{{ url('/') }}" variant="secondary" size="lg">{{ __('Back to home') }}</x-button>
            </div>
        </div>
    </div>
@endsection
