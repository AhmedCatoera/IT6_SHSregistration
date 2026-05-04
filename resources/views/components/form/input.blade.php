@props(['name', 'type' => 'text', 'value' => null])

<input
    type="{{ $type }}"
    name="{{ $name }}"
    id="{{ $attributes->get('id') ?? $name }}"
    value="{{ old($name, $value) }}"
    {{ $attributes->merge(['class' => 'mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-brand-500 focus:ring-brand-500 sm:text-sm']) }}
/>
