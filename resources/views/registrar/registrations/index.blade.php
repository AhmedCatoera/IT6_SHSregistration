@extends('layouts.app')

@section('pageTitle', 'Registrations')

@section('content')
    <x-page-header title="Registrations" subtitle="Filter and open student registrations for review." />

    <div x-data="{ submitFilters() { $refs.filterForm.requestSubmit(); } }">
        <form x-ref="filterForm" method="GET" class="grid gap-4 rounded-2xl border border-slate-200/80 bg-white p-4 shadow-card md:grid-cols-3 lg:grid-cols-6">
            <div class="md:col-span-2 lg:col-span-2">
                <label class="text-xs font-medium text-slate-600">Search</label>
                <input type="search" name="q" value="{{ request('q') }}" placeholder="Name or LRN"
                       class="mt-1 block w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-brand-500 focus:ring-brand-500"
                       @input.debounce.400ms="submitFilters()">
            </div>
            <div>
                <label class="text-xs font-medium text-slate-600">Status</label>
                <select name="status" class="mt-1 block w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-brand-500 focus:ring-brand-500" @change="submitFilters()">
                    <option value="">All statuses</option>
                    @foreach(['pending','for_revision','approved','rejected'] as $s)
                        <option value="{{ $s }}" @selected(request('status') === $s)>{{ str_replace('_',' ', $s) }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="text-xs font-medium text-slate-600">School year</label>
                <select name="school_year_id" class="mt-1 block w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-brand-500 focus:ring-brand-500" @change="submitFilters()">
                    <option value="">All</option>
                    @foreach($schoolYears as $sy)
                        <option value="{{ $sy->school_year_id }}" @selected(request('school_year_id') == $sy->school_year_id)>
                            {{ $sy->year_start }}–{{ $sy->year_end }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="text-xs font-medium text-slate-600">Grade</label>
                <select name="grade_level" class="mt-1 block w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-brand-500 focus:ring-brand-500" @change="submitFilters()">
                    <option value="">All</option>
                    @foreach([11,12] as $g)
                        <option value="{{ $g }}" @selected(request('grade_level') == $g)>Grade {{ $g }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="text-xs font-medium text-slate-600">Strand</label>
                <select name="strand" class="mt-1 block w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-brand-500 focus:ring-brand-500" @change="submitFilters()">
                    <option value="">All</option>
                    @foreach(config('shs.strands') as $st)
                        <option value="{{ $st }}" @selected(request('strand') === $st)>{{ $st }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="text-xs font-medium text-slate-600">Track</label>
                <select name="track" class="mt-1 block w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-brand-500 focus:ring-brand-500" @change="submitFilters()">
                    <option value="">All</option>
                    @foreach(config('shs.tracks') as $t)
                        <option value="{{ $t }}" @selected(request('track') === $t)>{{ $t }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-end gap-2 md:col-span-3 lg:col-span-6">
                <x-button type="submit" variant="primary" size="sm">{{ __('Apply') }}</x-button>
                <x-button href="{{ route('registrar.registrations.index') }}" variant="secondary" size="sm">{{ __('Reset') }}</x-button>
            </div>
        </form>
    </div>

    <x-card class="mt-6 !overflow-hidden !p-0">
        <div class="overflow-x-auto">
            <table class="min-w-full text-left text-sm">
                <thead class="border-b border-slate-200 bg-slate-50 text-xs uppercase text-slate-500">
                    <tr>
                        <th class="px-4 py-3">Student</th>
                        <th class="px-4 py-3">LRN</th>
                        <th class="px-4 py-3">SY</th>
                        <th class="px-4 py-3">Grade</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-right"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($registrations as $r)
                        @php
                            $tone = match ($r->status) {
                                'pending' => 'pending',
                                'for_revision' => 'for_revision',
                                'approved' => 'approved',
                                'rejected' => 'rejected',
                                default => 'neutral',
                            };
                        @endphp
                        <tr class="hover:bg-slate-50/80">
                            <td class="px-4 py-3 font-medium text-slate-900">{{ $r->student_name }}</td>
                            <td class="px-4 py-3 text-slate-600">{{ $r->lrn }}</td>
                            <td class="px-4 py-3 text-slate-600">{{ $r->sy_year_start }}–{{ $r->sy_year_end }}</td>
                            <td class="px-4 py-3">{{ $r->grade_level }}</td>
                            <td class="px-4 py-3"><x-badge :tone="$tone">{{ str_replace('_',' ', $r->status) }}</x-badge></td>
                            <td class="px-4 py-3 text-right">
                                <x-button href="{{ route('registrar.registrations.show', $r->registration_id) }}" variant="link" size="sm" class="!px-0">{{ __('Open') }}</x-button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </x-card>

    <div class="mt-6">{{ $registrations->links() }}</div>
@endsection
