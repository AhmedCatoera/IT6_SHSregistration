@props([
    'title' => __('Confirm'),
    'message' => '',
    'action',
    'method' => 'POST',
    'confirmVariant' => 'danger',
    'enctype' => null,
])

@php
    $upper = strtoupper($method);
    $confirmClass = match ($confirmVariant) {
        'success' => 'rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-700',
        'primary' => 'rounded-lg bg-brand-600 px-4 py-2 text-sm font-semibold text-white hover:bg-brand-700',
        default => 'rounded-lg bg-red-600 px-4 py-2 text-sm font-semibold text-white hover:bg-red-700',
    };
@endphp

<div {{ $attributes->merge(['class' => 'inline']) }} x-data="{ open: false }">
    <div class="inline" @click="open = true">
        {{ $slot }}
    </div>

    <div x-show="open"
         x-transition.opacity
         class="fixed inset-0 z-[100] flex items-center justify-center bg-black/40 p-4"
         style="display: none;"
         x-cloak
         @keydown.escape.window="open = false">
        <div class="max-w-md rounded-2xl bg-white p-6 shadow-xl" @click.outside="open = false">
            @isset($fields)
                <form method="POST"
                      action="{{ $action }}"
                      class="space-y-4"
                      @if($enctype) enctype="{{ $enctype }}" @endif>
                    @csrf
                    @if($upper !== 'POST')
                        @method($method)
                    @endif
                    <p class="text-lg font-semibold text-slate-900">{{ $title }}</p>
                    @if($message !== '')
                        <p class="text-sm text-slate-600">{{ $message }}</p>
                    @endif
                    {{ $fields }}
                    <div class="mt-6 flex justify-end gap-2">
                        <button type="button" @click="open = false" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">
                            {{ __('Cancel') }}
                        </button>
                        <button type="submit" class="{{ $confirmClass }}">
                            {{ __('Confirm') }}
                        </button>
                    </div>
                </form>
            @else
                <p class="text-lg font-semibold text-slate-900">{{ $title }}</p>
                @if($message !== '')
                    <p class="mt-2 text-sm text-slate-600">{{ $message }}</p>
                @endif
                <div class="mt-6 flex justify-end gap-2">
                    <button type="button" @click="open = false" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">
                        {{ __('Cancel') }}
                    </button>
                    <form method="POST" action="{{ $action }}" class="inline">
                        @csrf
                        @if($upper !== 'POST')
                            @method($method)
                        @endif
                        <button type="submit" class="{{ $confirmClass }}">
                            {{ __('Confirm') }}
                        </button>
                    </form>
                </div>
            @endisset
        </div>
    </div>
</div>
