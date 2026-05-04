@props(['title' => 'Nothing here yet', 'description' => ''])

<div {{ $attributes->merge(['class' => 'rounded-2xl border border-dashed border-slate-200 bg-slate-50/50 px-6 py-12 text-center']) }}>
    <p class="text-base font-semibold text-slate-800">{{ $title }}</p>
    @if($description)
        <p class="mt-2 text-sm text-slate-600">{{ $description }}</p>
    @endif
    @if(isset($action))
        <div class="mt-6">{{ $action }}</div>
    @endif
</div>
