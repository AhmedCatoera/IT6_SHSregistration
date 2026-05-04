@props(['default' => 'overview'])

<div x-data="{ tab: @js($default) }" {{ $attributes->merge(['class' => '']) }}>
    <div class="flex flex-wrap gap-1 border-b border-slate-200" role="tablist">
        {{ $tabs }}
    </div>
    <div class="mt-6">
        {{ $panels }}
    </div>
</div>
