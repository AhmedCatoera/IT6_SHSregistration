@props(['label' => null, 'for' => null, 'hint' => null, 'error' => null])

<div class="space-y-1">
    @if($label)
        <label @if($for) for="{{ $for }}" @endif class="block text-sm font-medium text-slate-700">{{ $label }}</label>
    @endif
    {{ $slot }}
    @if($hint)
        <p class="text-xs text-slate-500">{{ $hint }}</p>
    @endif
    @if($error)
        <p class="text-xs font-medium text-red-600">{{ $error }}</p>
    @endif
</div>
