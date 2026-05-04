@extends('layouts.app')

@section('pageTitle', __('School years'))

@section('content')
    <x-page-header title="{{ __('School years') }}" subtitle="{{ __('Registration windows and which year is active for new registrations.') }}">
        <x-slot:actions>
            <x-button href="{{ route('admin.school-years.create') }}" variant="primary" size="sm">{{ __('Add school year') }}</x-button>
        </x-slot:actions>
    </x-page-header>

    <div class="relative space-y-0 pl-6 sm:pl-8">
        <div class="absolute left-2 top-2 bottom-2 w-0.5 bg-slate-200 sm:left-3" aria-hidden="true"></div>

        @foreach($schoolYears as $sy)
            @php
                $now = now();
                $pill = __('Not set');
                $pillTone = 'neutral';
                if ($sy->registration_start && $sy->registration_end) {
                    if ($now->lt($sy->registration_start)) {
                        $days = max(0, (int) $now->diffInDays($sy->registration_start));
                        $pill = $days > 0 ? __('Opens in :days days', ['days' => $days]) : __('Opening soon');
                        $pillTone = 'pending';
                    } elseif ($now->between($sy->registration_start, $sy->registration_end)) {
                        $pill = __('Open');
                        $pillTone = 'approved';
                    } else {
                        $pill = __('Closed');
                        $pillTone = 'disabled';
                    }
                }
            @endphp
            <article class="relative pb-10 pl-6 sm:pl-8">
                <span class="absolute left-0 top-2 flex h-4 w-4 items-center justify-center rounded-full border-2 border-white {{ $sy->is_active ? 'bg-brand-600 ring-4 ring-brand-100' : 'bg-slate-300' }} shadow sm:-left-1" aria-hidden="true"></span>

                <x-card class="!p-5">
                    <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                        <div>
                            <div class="flex flex-wrap items-center gap-2">
                                <h2 class="text-lg font-bold text-slate-900">{{ $sy->year_start }}–{{ $sy->year_end }}</h2>
                                @if($sy->is_active)
                                    <x-badge tone="active">{{ __('Active SY') }}</x-badge>
                                @endif
                                <x-badge :tone="$pillTone === 'approved' ? 'approved' : ($pillTone === 'pending' ? 'pending' : ($pillTone === 'disabled' ? 'disabled' : 'neutral'))">{{ $pill }}</x-badge>
                            </div>
                            <p class="mt-2 text-sm text-slate-600">
                                {{ __('Registration window') }}:
                                <span class="font-medium text-slate-800">{{ $sy->registration_start?->format('M j, Y') ?? '—' }}</span>
                                —
                                <span class="font-medium text-slate-800">{{ $sy->registration_end?->format('M j, Y') ?? '—' }}</span>
                            </p>
                        </div>
                        <div class="flex flex-wrap gap-2">
                            @if(! $sy->is_active)
                                <x-confirm-modal title="{{ __('Set as active school year?') }}" message="{{ __('Other years will be marked inactive.') }}" :action="route('admin.school-years.activate', $sy)" confirmVariant="primary">
                                    <x-button type="button" variant="secondary" size="sm">{{ __('Set active') }}</x-button>
                                </x-confirm-modal>
                            @endif
                            <x-button href="{{ route('admin.school-years.edit', $sy) }}" variant="ghost" size="sm">{{ __('Edit') }}</x-button>
                            <x-confirm-modal title="{{ __('Delete school year?') }}" message="{{ __('Only delete if no registrations depend on it.') }}" :action="route('admin.school-years.destroy', $sy)" method="DELETE">
                                <x-button type="button" variant="link" size="sm" class="!text-red-600">{{ __('Delete') }}</x-button>
                            </x-confirm-modal>
                        </div>
                    </div>
                </x-card>
            </article>
        @endforeach
    </div>

    <div class="mt-8">{{ $schoolYears->links() }}</div>
@endsection
