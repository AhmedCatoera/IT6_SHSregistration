@props(['items' => []])

@if(count($items))
    <nav class="mb-4 text-sm text-slate-500" aria-label="Breadcrumb">
        <ol class="flex flex-wrap items-center gap-1">
            @foreach($items as $i => $item)
                <li class="flex items-center gap-1">
                    @if($i > 0)
                        <span class="text-slate-300">/</span>
                    @endif
                    @if(! empty($item['url']) && $i < count($items) - 1)
                        <a href="{{ $item['url'] }}" class="hover:text-brand-600">{{ $item['label'] }}</a>
                    @else
                        <span class="font-medium text-slate-700">{{ $item['label'] }}</span>
                    @endif
                </li>
            @endforeach
        </ol>
    </nav>
@endif
