@props(['tone' => 'neutral'])

@php
    $map = [
        'pending' => 'bg-amber-100 text-amber-900 ring-amber-200',
        'for_revision' => 'bg-orange-100 text-orange-900 ring-orange-200',
        'approved' => 'bg-emerald-100 text-emerald-900 ring-emerald-200',
        'rejected' => 'bg-red-100 text-red-900 ring-red-200',
        'resubmit' => 'bg-violet-100 text-violet-900 ring-violet-200',
        'active' => 'bg-emerald-100 text-emerald-900 ring-emerald-200',
        'disabled' => 'bg-slate-200 text-slate-700 ring-slate-300',
        'neutral' => 'bg-slate-100 text-slate-800 ring-slate-200',
        'info' => 'bg-sky-100 text-sky-900 ring-sky-200',
    ];
    $classes = $map[$tone] ?? $map['neutral'];
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium ring-1 ring-inset '.$classes]) }}>
    {{ $slot }}
</span>
