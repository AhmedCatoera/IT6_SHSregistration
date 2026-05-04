@props(['href' => null, 'label' => '', 'value' => ''])

@if($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => 'group block rounded-2xl border border-slate-200/80 bg-white p-6 shadow-card transition hover:border-brand-300 hover:shadow-card-hover']) }}>
        <p class="text-sm font-medium text-slate-500">{{ $label }}</p>
        <p class="mt-2 text-3xl font-bold tracking-tight text-slate-900 group-hover:text-brand-700">{{ $value }}</p>
        @if(isset($footer))
            <div class="mt-3 text-xs text-slate-500">{{ $footer }}</div>
        @endif
    </a>
@else
    <div {{ $attributes->merge(['class' => 'rounded-2xl border border-slate-200/80 bg-white p-6 shadow-card']) }}>
        <p class="text-sm font-medium text-slate-500">{{ $label }}</p>
        <p class="mt-2 text-3xl font-bold tracking-tight text-slate-900">{{ $value }}</p>
        @if(isset($footer))
            <div class="mt-3 text-xs text-slate-500">{{ $footer }}</div>
        @endif
    </div>
@endif
