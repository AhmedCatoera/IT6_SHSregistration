@extends('layouts.app')

@section('pageTitle', __('Notifications'))

@section('content')
    <x-page-header title="{{ __('Notifications') }}" subtitle="{{ __('Student document activity and progression updates.') }}">
        <x-slot:actions>
            <form method="POST" action="{{ route('registrar.notifications.readAll') }}">
                @csrf
                <x-button type="submit" variant="secondary" size="sm">{{ __('Mark all read') }}</x-button>
            </form>
        </x-slot:actions>
    </x-page-header>

    @if($notifications->isEmpty())
        <x-empty-state title="{{ __('No notifications') }}" description="{{ __('You will see alerts here when students resubmit documents or progress.') }}" />
    @else
        @php
            $grouped = $notifications->getCollection()->groupBy(fn ($n) => $n->created_at?->format('Y-m-d') ?? '—');
        @endphp

        <div class="space-y-10">
            @foreach($grouped as $date => $items)
                <div>
                    <h2 class="sticky top-14 z-10 -mx-4 mb-4 border-b border-slate-200 bg-slate-50/95 px-4 py-2 text-xs font-bold uppercase tracking-wider text-slate-500 backdrop-blur sm:static sm:mx-0 sm:bg-transparent sm:px-0">
                        @php
                            $heading = $date;
                            if ($date !== '—' && preg_match('/^\d{4}-\d{2}-\d{2}$/', (string) $date)) {
                                try {
                                    $heading = \Illuminate\Support\Carbon::parse($date)->format('F j, Y');
                                } catch (\Throwable) {
                                    $heading = $date;
                                }
                            }
                        @endphp
                        {{ $heading }}
                    </h2>
                    <ul class="space-y-3">
                        @foreach($items as $n)
                            @php
                                $typeTone = match ($n->type ?? '') {
                                    'document_resubmit' => 'resubmit',
                                    'progression_confirmed' => 'approved',
                                    default => 'info',
                                };
                                $typeLabel = match ($n->type ?? '') {
                                    'document_resubmit' => __('Document'),
                                    'progression_confirmed' => __('Progression'),
                                    default => __('Notice'),
                                };
                            @endphp
                            <li class="relative rounded-2xl border border-slate-200/80 bg-white p-4 pl-6 shadow-card {{ $n->is_read ? '' : 'border-brand-200 ring-1 ring-brand-100' }}">
                                <span class="absolute left-0 top-4 h-8 w-1 rounded-full {{ $n->is_read ? 'bg-slate-200' : 'bg-brand-500' }}" aria-hidden="true"></span>
                                <div class="flex flex-wrap items-start justify-between gap-3">
                                    <div class="min-w-0">
                                        <div class="flex flex-wrap items-center gap-2">
                                            <x-badge :tone="$typeTone">{{ $typeLabel }}</x-badge>
                                            @if(! $n->is_read)
                                                <x-badge tone="pending">{{ __('Unread') }}</x-badge>
                                            @endif
                                        </div>
                                        <p class="mt-2 text-sm text-slate-800">{{ $n->message }}</p>
                                        <p class="mt-1 text-xs text-slate-500">{{ $n->created_at?->diffForHumans() }}</p>
                                    </div>
                                    @if(! $n->is_read)
                                        <form method="POST" action="{{ route('registrar.notifications.read', $n) }}">
                                            @csrf
                                            <x-button type="submit" variant="ghost" size="sm">{{ __('Mark read') }}</x-button>
                                        </form>
                                    @endif
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endforeach
        </div>
    @endif

    <div class="mt-8">{{ $notifications->links() }}</div>
@endsection
