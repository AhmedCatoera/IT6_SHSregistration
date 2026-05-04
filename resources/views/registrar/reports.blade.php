@extends('layouts.app')

@section('pageTitle', __('Reports'))

@section('content')
    <x-page-header title="{{ __('Reports') }}" subtitle="{{ __('Aggregated registration counts with filters and export.') }}">
        <x-slot:actions>
            <x-button href="{{ route('registrar.reports.export', request()->query()) }}" variant="primary" size="sm">{{ __('Export PDF') }}</x-button>
        </x-slot:actions>
    </x-page-header>

    <form method="GET"
          class="mb-8 grid gap-4 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:grid-cols-2 lg:grid-cols-6"
          x-data
          @change="$event.currentTarget.requestSubmit()">
        <div>
            <label class="block text-xs font-semibold uppercase tracking-wide text-slate-500">{{ __('School year') }}</label>
            <select name="school_year_id" class="mt-1 w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-brand-500 focus:ring-brand-500">
                <option value="">{{ __('All') }}</option>
                @foreach($schoolYears as $sy)
                    <option value="{{ $sy->school_year_id }}" @selected((string) request('school_year_id') === (string) $sy->school_year_id)>
                        {{ $sy->year_start }}–{{ $sy->year_end }}
                    </option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs font-semibold uppercase tracking-wide text-slate-500">{{ __('Grade') }}</label>
            <select name="grade_level" class="mt-1 w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-brand-500 focus:ring-brand-500">
                <option value="">{{ __('All') }}</option>
                <option value="11" @selected(request('grade_level') == '11')>11</option>
                <option value="12" @selected(request('grade_level') == '12')>12</option>
            </select>
        </div>
        <div>
            <label class="block text-xs font-semibold uppercase tracking-wide text-slate-500">{{ __('Track') }}</label>
            <select name="track" class="mt-1 w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-brand-500 focus:ring-brand-500">
                <option value="">{{ __('All') }}</option>
                @foreach($tracks as $t)
                    <option value="{{ $t }}" @selected(request('track') === $t)>{{ $t }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs font-semibold uppercase tracking-wide text-slate-500">{{ __('Strand') }}</label>
            <select name="strand" class="mt-1 w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-brand-500 focus:ring-brand-500">
                <option value="">{{ __('All') }}</option>
                @foreach($strands as $s)
                    <option value="{{ $s }}" @selected(request('strand') === $s)>{{ $s }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs font-semibold uppercase tracking-wide text-slate-500">{{ __('Status') }}</label>
            <select name="status" class="mt-1 w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-brand-500 focus:ring-brand-500">
                <option value="">{{ __('All') }}</option>
                @foreach(['pending', 'for_revision', 'approved', 'rejected'] as $st)
                    <option value="{{ $st }}" @selected(request('status') === $st)>{{ str_replace('_', ' ', $st) }}</option>
                @endforeach
            </select>
        </div>
        <div class="flex items-end">
            <x-button href="{{ route('registrar.reports') }}" variant="ghost" size="sm" class="w-full justify-center">{{ __('Clear filters') }}</x-button>
        </div>
    </form>

    <div class="mb-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-5">
        <x-stat-card label="{{ __('Total (filtered)') }}" :value="number_format($totalAll)" />
        <x-stat-card label="{{ __('Pending') }}" :value="number_format($kpiPending)" />
        <x-stat-card label="{{ __('For revision') }}" :value="number_format($kpiRevision)" />
        <x-stat-card label="{{ __('Approved') }}" :value="number_format($kpiApproved)" />
        <x-stat-card label="{{ __('Rejected') }}" :value="number_format($kpiRejected)" />
    </div>

    <div class="grid gap-6 lg:grid-cols-2">
        <x-card class="!p-5">
            <h2 class="text-sm font-semibold text-slate-900">{{ __('By strand') }}</h2>
            <div class="mt-4 h-64">
                <canvas id="chartPie"></canvas>
            </div>
        </x-card>
        <x-card class="!p-5">
            <h2 class="text-sm font-semibold text-slate-900">{{ __('By grade') }}</h2>
            <div class="mt-4 h-64">
                <canvas id="chartBar"></canvas>
            </div>
        </x-card>
        <x-card class="!p-5 lg:col-span-2">
            <h2 class="text-sm font-semibold text-slate-900">{{ __('By strand & status') }}</h2>
            <div class="mt-4 h-72">
                <canvas id="chartStacked"></canvas>
            </div>
        </x-card>
        <x-card class="!p-5 lg:col-span-2">
            <h2 class="text-sm font-semibold text-slate-900">{{ __('New registrations (12 months)') }}</h2>
            <p class="mt-1 text-xs text-slate-500">{{ __('Counts respect the same filters as the table below.') }}</p>
            <div class="mt-4 h-64">
                <canvas id="chartLine"></canvas>
            </div>
        </x-card>
    </div>

    <x-card class="mt-8 !overflow-hidden !p-0">
        <div class="border-b border-slate-100 px-5 py-4">
            <h2 class="text-sm font-semibold text-slate-900">{{ __('Detail table') }}</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                    <tr>
                        <th class="px-4 py-2">{{ __('SY') }}</th>
                        <th class="px-4 py-2">{{ __('Grade') }}</th>
                        <th class="px-4 py-2">{{ __('Track') }}</th>
                        <th class="px-4 py-2">{{ __('Strand') }}</th>
                        <th class="px-4 py-2">{{ __('Status') }}</th>
                        <th class="px-4 py-2">{{ __('Total') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($rows as $r)
                        <tr>
                            <td class="px-4 py-2">{{ $r->year_start }}–{{ $r->year_end }}</td>
                            <td class="px-4 py-2">{{ $r->grade_level }}</td>
                            <td class="px-4 py-2">{{ $r->track }}</td>
                            <td class="px-4 py-2">{{ $r->strand }}</td>
                            <td class="px-4 py-2 capitalize">{{ str_replace('_', ' ', $r->status) }}</td>
                            <td class="px-4 py-2 font-medium">{{ $r->total }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-10 text-center text-slate-500">{{ __('No rows for the selected filters.') }}</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-card>

    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <script>
        const pieLabels = @json($pieLabels->values());
        const pieData = @json($pieData->values());
        const barLabels = @json($barLabels->values());
        const barData = @json($barData->values());
        const stackLabels = @json($stackLabels->values());
        const stackedDatasets = @json($stackedDatasets);
        const trendLabels = @json($trendLabels);
        const trendData = @json($trendData);

        const brand = '#4f46e5';
        const palette = ['#4f46e5', '#6366f1', '#818cf8', '#22c55e', '#f59e0b', '#ef4444', '#0ea5e9'];

        new Chart(document.getElementById('chartPie'), {
            type: 'pie',
            data: {
                labels: pieLabels.length ? pieLabels : ['{{ __('No data') }}'],
                datasets: [{
                    data: pieLabels.length ? pieData : [1],
                    backgroundColor: pieLabels.length
                        ? pieLabels.map((_, i) => palette[i % palette.length])
                        : ['#e2e8f0'],
                }],
            },
            options: { plugins: { legend: { position: 'bottom' } } },
        });
        new Chart(document.getElementById('chartBar'), {
            type: 'bar',
            data: {
                labels: barLabels.length ? barLabels : ['—'],
                datasets: [{ label: '{{ __('Registrations') }}', data: barLabels.length ? barData : [0], backgroundColor: brand }],
            },
            options: { scales: { y: { beginAtZero: true } }, plugins: { legend: { display: false } } },
        });
        new Chart(document.getElementById('chartStacked'), {
            type: 'bar',
            data: {
                labels: stackLabels.length ? stackLabels : ['—'],
                datasets: stackedDatasets.length && stackLabels.length
                    ? stackedDatasets
                    : [{ label: '{{ __('No data') }}', data: [0], backgroundColor: '#e2e8f0' }],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    x: { stacked: true },
                    y: { stacked: true, beginAtZero: true },
                },
            },
        });
        new Chart(document.getElementById('chartLine'), {
            type: 'line',
            data: {
                labels: trendLabels,
                datasets: [{
                    label: '{{ __('Registrations') }}',
                    data: trendData,
                    borderColor: brand,
                    backgroundColor: 'rgba(79, 70, 229, 0.12)',
                    fill: true,
                    tension: 0.25,
                }],
            },
            options: {
                maintainAspectRatio: false,
                scales: { y: { beginAtZero: true } },
                plugins: { legend: { display: false } },
            },
        });
    </script>
@endsection
